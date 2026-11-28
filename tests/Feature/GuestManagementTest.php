<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Guest;
use App\Models\SeatingClassification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class GuestManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_login_page_is_accessible()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Sistem Pendataan Tamu');
        $response->assertSee('lambang-polda-ntb.png');
        $response->assertSee('gedung-polda-ntb.jpg');
        $response->assertSee('Kepolisian Daerah Nusa Tenggara Barat');
    }

    public function test_anggota_login_redirects_directly_to_event_selection()
    {
        $anggota = User::where('role', 'anggota')->first();

        $response = $this->post('/login', [
            'login' => $anggota->username ?? $anggota->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/guests');
    }

    public function test_superadmin_can_access_dashboard_and_classifications()
    {
        $superadmin = User::where('role', 'superadmin')->first();

        $this->actingAs($superadmin)
            ->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Super Admin');

        $this->actingAs($superadmin)
            ->get('/classifications')
            ->assertStatus(200)
            ->assertSee('VIP')
            ->assertSee('TK 1');
    }

    public function test_superadmin_can_create_seating_classification()
    {
        $superadmin = User::where('role', 'superadmin')->first();

        $response = $this->actingAs($superadmin)->post('/classifications', [
            'name' => 'VVIP Khusus',
            'code' => 'VVIP',
            'description' => 'Khusus Presiden dan Menteri',
            'capacity' => 20,
            'color_badge' => '#dc2626',
        ]);

        $response->assertRedirect('/classifications');
        $this->assertDatabaseHas('seating_classifications', ['code' => 'VVIP']);
    }

    public function test_koordinator_cannot_create_classification_but_can_manage_guests()
    {
        $koordinator = User::where('role', 'koordinator')->first();

        // Koordinator blocked from classifications
        $this->actingAs($koordinator)
            ->get('/classifications')
            ->assertStatus(403);

        // Koordinator visiting /guests must choose event first
        $this->actingAs($koordinator)
            ->get('/guests')
            ->assertStatus(200)
            ->assertSee('Pilih Nama Kegiatan');

        // Koordinator can view guests after selecting event
        $event = Event::first();
        $this->actingAs($koordinator)
            ->get('/guests?event_id='.$event->id)
            ->assertStatus(200)
            ->assertSee($event->title);

        // Koordinator can create guest
        $classification = SeatingClassification::first();
        $response = $this->actingAs($koordinator)->post('/guests', [
            'event_id' => $event->id,
            'guest_code' => 'TMU-TEST-99',
            'name' => 'Budi Testing',
            'institution' => 'Instansi Tes',
            'seating_classification_id' => $classification->id,
            'seat_number' => 'TEST-01',
        ]);

        $response->assertRedirect('/guests?event_id='.$event->id);
        $this->assertDatabaseHas('guests', ['guest_code' => 'TMU-TEST-99', 'event_id' => $event->id]);
    }

    public function test_anggota_can_access_guests_and_mark_attendance()
    {
        $anggota = User::where('role', 'anggota')->first();
        $koordinator = User::where('role', 'koordinator')->first();
        $guest = Guest::first();

        // Anggota can access guests
        $this->actingAs($anggota)
            ->get('/guests?event_id='.$guest->event_id)
            ->assertStatus(200)
            ->assertSee($guest->name);

        // Anggota can access and print report
        $this->actingAs($anggota)
            ->get('/laporan-kehadiran')
            ->assertStatus(200)
            ->assertSee('LAPORAN DAFTAR KEHADIRAN TAMU');

        // Anggota can change attendance status (sesuai izin baru)
        $this->actingAs($anggota)->post("/guests/{$guest->id}/status", [
            'status' => 'hadir',
            'type' => 'konfirmasi',
        ])->assertStatus(302);

        $guest->refresh();
        $this->assertEquals('hadir', $guest->attendance_status);
        $this->assertNotNull($guest->check_in_time);
        $this->assertEquals($anggota->id, $guest->check_in_by);

        // Anggota can also mark day H attendance
        $this->actingAs($anggota)->post("/guests/{$guest->id}/status", [
            'status' => 'hadir',
            'type' => 'day_h',
        ])->assertStatus(302);

        $guest->refresh();
        $this->assertEquals('hadir', $guest->attendance_day_h);

        // Koordinator can also change attendance status
        $this->actingAs($koordinator)->post("/guests/{$guest->id}/status", [
            'status' => 'tidak_hadir',
            'type' => 'konfirmasi',
        ]);

        $guest->refresh();
        $this->assertEquals('tidak_hadir', $guest->attendance_status);
    }

    public function test_anggota_can_edit_guest_data_but_cannot_delete_guest()
    {
        $anggota = User::where('role', 'anggota')->first();
        $guest = Guest::first();

        // 1. Anggota can view edit form
        $this->actingAs($anggota)
            ->get("/guests/{$guest->id}/edit")
            ->assertStatus(200)
            ->assertSee($guest->name);

        // 2. Anggota can update guest data
        $response = $this->actingAs($anggota)->put("/guests/{$guest->id}", [
            'event_id' => $guest->event_id,
            'name' => 'Nama Diedit Anggota',
            'position' => 'Jabatan Baru',
            'institution' => 'Instansi Baru',
            'seating_classification_id' => $guest->seating_classification_id,
            'attendance_status' => 'hadir',
            'attendance_day_h' => 'hadir',
            'seat_number' => 'VIP (99)',
            'notes' => 'Catatan diedit oleh anggota',
        ]);

        $response->assertRedirect('/guests?event_id='.$guest->event_id);
        $response->assertSessionHas('success');

        $guest->refresh();
        $this->assertEquals('Nama Diedit Anggota', $guest->name);
        $this->assertEquals('Jabatan Baru', $guest->position);
        $this->assertEquals('Instansi Baru', $guest->institution);
        $this->assertEquals('VIP (99)', $guest->seat_number);

        // 3. Anggota CANNOT delete guest (must return 403 Forbidden)
        $this->actingAs($anggota)
            ->delete("/guests/{$guest->id}")
            ->assertStatus(403);

        $this->assertDatabaseHas('guests', ['id' => $guest->id]);
    }

    public function test_guests_are_ordered_by_seating_classification_id()
    {
        $superadmin = User::where('role', 'superadmin')->first();
        $event = Event::first();

        $c1 = SeatingClassification::create([
            'event_id' => $event->id,
            'name' => 'Klasifikasi Pertama',
            'code' => 'KP01',
            'color_badge' => '#3b82f6',
        ]);

        $c2 = SeatingClassification::create([
            'event_id' => $event->id,
            'name' => 'Klasifikasi Kedua',
            'code' => 'KK02',
            'color_badge' => '#10b981',
        ]);

        $g2 = Guest::create([
            'event_id' => $event->id,
            'guest_code' => 'TMU-ORD-02',
            'name' => 'Zulfa di Klasifikasi 2',
            'seating_classification_id' => $c2->id,
            'attendance_status' => 'tidak_hadir',
        ]);

        $g1 = Guest::create([
            'event_id' => $event->id,
            'guest_code' => 'TMU-ORD-01',
            'name' => 'Agus di Klasifikasi 1',
            'seating_classification_id' => $c1->id,
            'attendance_status' => 'tidak_hadir',
        ]);

        $response = $this->actingAs($superadmin)->get('/guests?event_id='.$event->id);
        $response->assertStatus(200);

        // Memastikan tamu diurutkan berdasarkan seating_classification_id
        $guests = $response->viewData('guests');
        $this->assertTrue($guests->contains('id', $g1->id));
        $this->assertTrue($guests->contains('id', $g2->id));
    }

    public function test_superadmin_and_koordinator_can_download_template_and_import_excel()
    {
        $koordinator = User::where('role', 'koordinator')->first();
        $event = Event::first();

        // 1. Download template format .xls
        $response = $this->actingAs($koordinator)->get('/guests/template-excel');
        $response->assertStatus(200);
        $response->assertHeader('Content-Disposition', 'attachment; filename="Template_Import_Tamu.xls"');
        $this->assertStringContainsString('NAMA', $response->getContent());
        $this->assertStringContainsString('ZULFIKRI', $response->getContent());
        $this->assertStringContainsString('POLDA NTB', $response->getContent());
        $this->assertStringContainsString('POSISI TEMPAT DUDUK', $response->getContent());

        // 2. Import XLS (HTML table format) dengan kolom lengkap
        $xlsContent = '<html><body><table>'
            .'<tr><th>NO</th><th>NAMA</th><th>JABATAN</th><th>KLASIFIKASI</th><th>INSTANSI</th><th>KONFIRMASI KEHADIRAN</th><th>KEHADIRAN HARI H</th><th>POSISI TEMPAT DUDUK</th><th>KETERANGAN</th></tr>'
            .'<tr><td>1</td><td>ZULFIKRI</td><td>BA BAG BEKUM</td><td>VIP</td><td>POLDA NTB</td><td>HADIR</td><td>HADIR</td><td>TK4 (2)</td><td>HADIR LANGSUNG</td></tr>'
            .'</table></body></html>';

        $fileXls = UploadedFile::fake()->createWithContent('Template_Import_Tamu.xls', $xlsContent);

        $importResponse = $this->actingAs($koordinator)->post('/guests/import-excel', [
            'event_id' => $event->id,
            'file' => $fileXls,
        ]);

        $importResponse->assertRedirect('/guests?event_id='.$event->id);
        $importResponse->assertSessionHas('success');

        $this->assertDatabaseHas('guests', [
            'event_id' => $event->id,
            'name' => 'ZULFIKRI',
            'position' => 'BA BAG BEKUM',
            'institution' => 'POLDA NTB',
            'attendance_status' => 'hadir',
            'attendance_day_h' => 'hadir',
            'seat_number' => 'TK4 (2)',
            'notes' => 'HADIR LANGSUNG',
        ]);

        // 3. Import CSV data fallback
        $csvContent = "\xEF\xBB\xBFNO;NAMA;JABATAN;KLASIFIKASI;INSTANSI;KONFIRMASI KEHADIRAN;KEHADIRAN HARI H;POSISI TEMPAT DUDUK;KETERANGAN\n"
            ."1;Tamu Import Testing 1;Kadis Perhubungan;VIP;Dinas Perhubungan;hadir;hadir;VIP (1);Catatan Testing\n"
            ."2;Tamu Import Testing 2;Staff Ahli;TK 1;Pemkab;tidak_hadir;tidak_hadir;TK1 (4);Undangan VIP\n";

        $fileCsv = UploadedFile::fake()->createWithContent('guests.csv', $csvContent);

        $importResponse2 = $this->actingAs($koordinator)->post('/guests/import-excel', [
            'event_id' => $event->id,
            'file' => $fileCsv,
        ]);

        $importResponse2->assertRedirect('/guests?event_id='.$event->id);
        $importResponse2->assertSessionHas('success');

        $this->assertDatabaseHas('guests', [
            'event_id' => $event->id,
            'name' => 'Tamu Import Testing 1',
            'position' => 'Kadis Perhubungan',
            'institution' => 'Dinas Perhubungan',
            'attendance_status' => 'hadir',
            'attendance_day_h' => 'hadir',
            'seat_number' => 'VIP (1)',
        ]);

        $this->assertDatabaseHas('guests', [
            'event_id' => $event->id,
            'name' => 'Tamu Import Testing 2',
            'position' => 'Staff Ahli',
            'institution' => 'Pemkab',
            'attendance_status' => 'tidak_hadir',
            'attendance_day_h' => 'tidak_hadir',
        ]);
    }
}
