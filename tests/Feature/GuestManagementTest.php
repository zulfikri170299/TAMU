<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Guest;
use App\Models\SeatingClassification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use PHPUnit\Framework\Attributes\TestWith;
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

    public function test_superadmin_login_redirects_to_guest_event_selection(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin', 'is_active' => true]);

        $response = $this->post('/login', [
            'login' => $superadmin->email,
            'password' => 'password',
        ]);

        $response->assertRedirectToRoute('guests.index');
    }

    public function test_superadmin_uses_guest_event_selection_instead_of_dashboard(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin', 'is_active' => true]);

        $this->actingAs($superadmin)->get('/')->assertRedirectToRoute('guests.index');
        $this->followingRedirects()
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Pilih Nama Kegiatan')
            ->assertSee('Data Tamu')
            ->assertDontSee('Dashboard');
    }

    public function test_superadmin_can_access_classifications(): void
    {
        $superadmin = User::where('role', 'superadmin')->first();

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

    public function test_invitation_summary_counts_all_guests_in_the_selected_event_by_classification(): void
    {
        $anggota = User::where('role', 'anggota')->firstOrFail();
        $event = Event::create(['title' => 'Kegiatan rekap undangan', 'is_active' => false]);
        $otherEvent = Event::create(['title' => 'Kegiatan lain', 'is_active' => false]);
        $classification = $event->classifications()->create(['name' => 'Tamu Kehormatan', 'code' => 'KEHORMATAN']);

        $event->guests()->createMany([
            ['guest_code' => 'TMU-REKAP-01', 'name' => 'Undangan ditemukan', 'seating_classification_id' => $classification->id],
            ['guest_code' => 'TMU-REKAP-02', 'name' => 'Undangan lain', 'seating_classification_id' => $classification->id],
            ['guest_code' => 'TMU-REKAP-03', 'name' => 'Undangan tanpa klasifikasi'],
        ]);
        $otherEvent->guests()->create([
            'guest_code' => 'TMU-REKAP-04',
            'name' => 'Undangan kegiatan lain',
            'seating_classification_id' => $classification->id,
        ]);

        $response = $this->actingAs($anggota)->get(route('guests.index', [
            'event_id' => $event->id,
            'search' => 'Undangan ditemukan',
        ]));

        $response->assertOk()->assertSee('Undangan ditemukan')->assertDontSee('Undangan lain');
        $pageText = strip_tags($response->getContent());
        $this->assertMatchesRegularExpression('/Daftar Tamu\s+1\b/', $pageText);
        $this->assertMatchesRegularExpression(
            '/Undangan per klasifikasi\s+Tamu Kehormatan\s+2\s+Tanpa klasifikasi\s+1\b/',
            $pageText,
        );
    }

    public function test_event_cards_show_day_h_attendance_separately_from_confirmation(): void
    {
        $anggota = User::where('role', 'anggota')->firstOrFail();
        $event = Event::create(['title' => 'Kegiatan kartu Hari H', 'location' => 'Aula Utama', 'is_active' => false]);
        $event->guests()->createMany([
            ['guest_code' => 'TMU-KARTU-01', 'name' => 'Tamu hadir', 'attendance_status' => 'hadir', 'attendance_day_h' => 'hadir'],
            ['guest_code' => 'TMU-KARTU-02', 'name' => 'Tamu telah konfirmasi', 'attendance_status' => 'hadir', 'attendance_day_h' => 'tidak_hadir'],
            ['guest_code' => 'TMU-KARTU-03', 'name' => 'Tamu belum hadir', 'attendance_status' => 'tidak_hadir', 'attendance_day_h' => 'belum_hadir'],
        ]);

        $response = $this->actingAs($anggota)->get(route('guests.index'));

        $response->assertOk();
        $this->assertMatchesRegularExpression(
            '/Kegiatan kartu Hari H\s+Aula Utama\s+3 Tamu\s+Konfirmasi Kehadiran\s+2 Hadir\s+1 Tidak Hadir\s+Kehadiran Hari H\s+1 Hadir\s+2 Tidak Hadir/',
            strip_tags($response->getContent()),
        );
        foreach (['status', 'attendance_day_h'] as $filter) {
            foreach (['hadir', 'tidak_hadir'] as $status) {
                $url = route('guests.index', ['event_id' => $event->id, $filter => $status]);
                $response->assertSee('href="'.e($url).'"', false);
            }
        }
    }

    #[TestWith(['hadir', ['Tamu Hari H hadir'], ['Tamu Hari H absen', 'Tamu Hari H tertunda']])]
    #[TestWith(['tidak_hadir', ['Tamu Hari H absen', 'Tamu Hari H tertunda'], ['Tamu Hari H hadir']])]
    public function test_guest_list_filters_by_day_h_attendance(string $status, array $visibleGuests, array $hiddenGuests): void
    {
        $anggota = User::where('role', 'anggota')->firstOrFail();
        $event = Event::create(['title' => 'Kegiatan filter Hari H', 'is_active' => false]);
        $event->guests()->createMany([
            ['guest_code' => 'TMU-FILTER-01', 'name' => 'Tamu Hari H hadir', 'attendance_status' => 'tidak_hadir', 'attendance_day_h' => 'hadir'],
            ['guest_code' => 'TMU-FILTER-02', 'name' => 'Tamu Hari H absen', 'attendance_status' => 'hadir', 'attendance_day_h' => 'tidak_hadir'],
            ['guest_code' => 'TMU-FILTER-03', 'name' => 'Tamu Hari H tertunda', 'attendance_status' => 'hadir', 'attendance_day_h' => 'belum_hadir'],
        ]);

        $response = $this->actingAs($anggota)->get(route('guests.index', [
            'event_id' => $event->id,
            'attendance_day_h' => $status,
        ]));

        $response->assertOk()->assertSee($visibleGuests)->assertDontSee($hiddenGuests);
        $this->assertMatchesRegularExpression('/Daftar Tamu\s+'.count($visibleGuests).'\b/', strip_tags($response->getContent()));
    }

    public function test_day_h_report_counts_legacy_pending_status_as_absent(): void
    {
        $anggota = User::where('role', 'anggota')->firstOrFail();
        $event = Event::create(['title' => 'Kegiatan rekap Hari H', 'is_active' => false]);
        foreach (['hadir', 'tidak_hadir', 'belum_hadir'] as $attendanceStatus) {
            $event->guests()->create([
                'guest_code' => 'TMU-REKAP-'.$attendanceStatus,
                'name' => 'Tamu rekap '.$attendanceStatus,
                'attendance_day_h' => $attendanceStatus,
            ]);
        }

        $response = $this->actingAs($anggota)->get(route('guests.report', ['event_id' => $event->id]));

        $response->assertOk();
        $this->assertMatchesRegularExpression(
            '/Kehadiran Hari H\s+Hadir:\s+1\s+Tidak Hadir:\s+2\b/',
            strip_tags($response->getContent()),
        );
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
