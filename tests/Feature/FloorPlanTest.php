<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FloorPlanTest extends TestCase
{
    use RefreshDatabase;

    public function test_coordinator_can_upload_a_plan_and_pin_a_seat_for_members_to_view(): void
    {
        Storage::fake('local');
        $coordinator = User::factory()->create(['role' => 'koordinator', 'is_active' => true]);
        $member = User::factory()->create(['role' => 'anggota', 'is_active' => true]);
        $event = Event::create(['title' => 'Rapat Penataan Kursi']);

        $this->actingAs($coordinator)->get(route('floor-plans.index'))
            ->assertOk()->assertSee('Unggah gambar denah');
        $this->put(route('floor-plans.update', $event), [
            'floor_plan' => UploadedFile::fake()->image('denah.png', 320, 200),
        ])->assertRedirectToRoute('floor-plans.index', ['event_id' => $event->id]);
        $event->refresh();
        Storage::disk('local')->assertExists($event->floor_plan_path);

        $this->get(route('guests.create', ['event_id' => $event->id]))
            ->assertOk()->assertSee('Tandai posisi pada denah');
        $this->post(route('guests.store'), [
            'event_id' => $event->id,
            'name' => 'Tamu Kehormatan',
            'seat_number' => '2',
            'seat_plan_version' => $event->floorPlanVersion(),
            'seat_pin_x' => 0,
            'seat_pin_y' => 64.25,
        ])->assertRedirectToRoute('guests.index', ['event_id' => $event->id]);

        $guest = $event->guests()->firstOrFail();
        $this->assertSame(['x' => 0, 'y' => 64.25, 'version' => $event->floorPlanVersion()], $guest->seat_pin);
        $this->actingAs($member)->get(route('guests.index', ['event_id' => $event->id]))
            ->assertOk()->assertSee(route('guests.seat', $guest));
        $this->get(route('guests.seat', $guest))
            ->assertOk()->assertSee('Pin kursi 2')->assertSee('left: 0%; top: 64.25%');
        $this->get(route('floor-plans.image', ['event' => $event, 'version' => $event->floorPlanVersion()]))
            ->assertOk()->assertHeader('Content-Type', 'image/png');
    }

    public function test_member_cannot_upload_plans_or_write_pins_and_changing_the_seat_clears_it(): void
    {
        $member = User::factory()->create(['role' => 'anggota', 'is_active' => true]);
        $event = Event::create(['title' => 'Kegiatan Anggota']);
        $event->forceFill(['floor_plan_path' => 'floor-plans/ruangan.png'])->save();
        $guest = $event->guests()->create([
            'guest_code' => 'TMU-PIN-01',
            'name' => 'Tamu Lama',
            'seat_number' => '2',
            'seat_pin' => ['x' => 25, 'y' => 50, 'version' => $event->floorPlanVersion()],
        ]);
        $guestData = ['event_id' => $event->id, 'name' => $guest->name, 'attendance_status' => 'hadir'];

        $this->actingAs($member)->get(route('floor-plans.index'))->assertForbidden();
        $this->put(route('floor-plans.update', $event))->assertForbidden();
        $this->put(route('guests.update', $guest), $guestData + [
            'seat_number' => '2',
            'seat_plan_version' => $event->floorPlanVersion(),
            'seat_pin_x' => 75,
            'seat_pin_y' => 80,
        ])->assertForbidden();
        $this->assertSame(25, $guest->refresh()->seat_pin['x']);

        $this->put(route('guests.update', $guest), $guestData + ['seat_number' => '2'])
            ->assertRedirect();
        $this->assertSame(25, $guest->refresh()->seat_pin['x']);

        $this->put(route('guests.update', $guest), $guestData + ['seat_number' => '3'])
            ->assertRedirect();
        $this->assertNull($guest->refresh()->seat_pin);
    }

    public function test_replacing_the_plan_hides_old_pins_and_rejects_old_coordinates(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'superadmin', 'is_active' => true]);
        $event = Event::create(['title' => 'Kegiatan Denah Baru']);
        Storage::disk('local')->put('floor-plans/old.png', 'old');
        $event->forceFill(['floor_plan_path' => 'floor-plans/old.png', 'floor_plan_rotation' => 270])->save();
        $oldVersion = $event->floorPlanVersion();
        $guest = $event->guests()->create([
            'guest_code' => 'TMU-PIN-02',
            'name' => 'Tamu Denah Baru',
            'seat_number' => '2',
            'seat_pin' => ['x' => 25, 'y' => 50, 'version' => $oldVersion],
        ]);

        $this->actingAs($admin)->put(route('floor-plans.update', $event), [
            'floor_plan' => UploadedFile::fake()->image('baru.png'),
        ])->assertRedirectToRoute('floor-plans.index', ['event_id' => $event->id]);
        $version = $event->refresh()->floorPlanVersion();
        $this->assertSame(0, $event->floor_plan_rotation);
        Storage::disk('local')->assertMissing('floor-plans/old.png');
        $this->get(route('floor-plans.image', ['event' => $event, 'version' => $oldVersion]))->assertNotFound();
        $this->get(route('guests.seat', $guest))
            ->assertOk()->assertSee('belum ditandai')->assertDontSee('Pin kursi 2');
        $guestData = ['event_id' => $event->id, 'name' => $guest->name, 'seat_number' => '2', 'attendance_status' => 'hadir'];

        $this->put(route('guests.update', $guest), $guestData + [
            'seat_plan_version' => $oldVersion, 'seat_pin_x' => 30, 'seat_pin_y' => 40,
        ])->assertSessionHasErrors('seat_plan_version');
        $this->put(route('guests.update', $guest), $guestData + [
            'seat_plan_version' => $version, 'seat_pin_x' => 101, 'seat_pin_y' => 40,
        ])->assertSessionHasErrors('seat_pin_x');
        $this->put(route('guests.update', $guest), $guestData + [
            'seat_plan_version' => $version, 'seat_pin_x' => 30, 'seat_pin_y' => 40,
        ])->assertRedirect();
        $this->get(route('guests.seat', $guest))
            ->assertOk()->assertSee('left: 30%; top: 40%');
    }

    public function test_upload_rejects_non_images_and_anonymous_users_cannot_fetch_plans(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'superadmin', 'is_active' => true]);
        $event = Event::create(['title' => 'Kegiatan Validasi']);
        $event->forceFill(['floor_plan_path' => 'floor-plans/ruangan.png'])->save();

        $this->get(route('floor-plans.image', ['event' => $event, 'version' => $event->floorPlanVersion()]))
            ->assertRedirectToRoute('login');
        $this->actingAs($admin)->put(route('floor-plans.update', $event), [
            'floor_plan' => UploadedFile::fake()->createWithContent('denah.png', 'Bukan gambar'),
        ])->assertSessionHasErrors('floor_plan');

        $this->assertSame('floor-plans/ruangan.png', $event->refresh()->floor_plan_path);
    }

    public function test_coordinator_can_rotate_the_plan_without_changing_the_existing_pin(): void
    {
        $coordinator = User::factory()->create(['role' => 'koordinator', 'is_active' => true]);
        $member = User::factory()->create(['role' => 'anggota', 'is_active' => true]);
        $event = Event::create(['title' => 'Kegiatan Denah Putar']);
        $event->forceFill(['floor_plan_path' => 'floor-plans/ruangan.png'])->save();
        $version = $event->floorPlanVersion();
        $pin = ['x' => 20, 'y' => 30, 'version' => $version];
        $guest = $event->guests()->create([
            'guest_code' => 'TMU-ROTATE-01', 'name' => 'Tamu Denah Putar', 'seat_number' => '2', 'seat_pin' => $pin,
        ]);

        $this->actingAs($coordinator)->patch(route('floor-plans.rotate', $event), [
            'plan_version' => $version, 'rotation' => 90,
        ])->assertRedirectToRoute('floor-plans.index', ['event_id' => $event->id]);

        $this->assertSame(90, $event->refresh()->floor_plan_rotation);
        $this->assertSame($version, $event->floorPlanVersion());
        $this->assertSame($pin, $guest->refresh()->seat_pin);
        $this->actingAs($member)->get(route('guests.seat', $guest))
            ->assertOk()->assertSee('floorPlanCanvas(90)')->assertSee('Pin kursi 2');
        $this->patch(route('floor-plans.rotate', $event), ['plan_version' => $version, 'rotation' => 180])
            ->assertForbidden();
    }

    public function test_rotation_rejects_unsupported_angles_and_stale_images(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin', 'is_active' => true]);
        $event = Event::create(['title' => 'Kegiatan Validasi Orientasi']);
        $event->forceFill(['floor_plan_path' => 'floor-plans/terbaru.png'])->save();

        $this->actingAs($admin)->patch(route('floor-plans.rotate', $event), [
            'plan_version' => $event->floorPlanVersion(), 'rotation' => 45,
        ])->assertSessionHasErrors('rotation');
        $this->patch(route('floor-plans.rotate', $event), [
            'plan_version' => hash('sha256', 'floor-plans/lama.png'), 'rotation' => 90,
        ])->assertSessionHasErrors('rotation');

        $this->assertSame(0, $event->refresh()->floor_plan_rotation);
    }
}
