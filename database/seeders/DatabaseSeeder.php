<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Guest;
use App\Models\SeatingClassification;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Pengguna (3 Role)
        $superadmin = User::firstOrCreate(
            ['email' => 'admin@tamu.com'],
            [
                'name' => 'Super Administrator',
                'username' => 'superadmin',
                'role' => 'superadmin',
                'phone' => '081234567890',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $koordinator = User::firstOrCreate(
            ['email' => 'koordinator@tamu.com'],
            [
                'name' => 'Koordinator Tamu',
                'username' => 'koordinator',
                'role' => 'koordinator',
                'phone' => '081234567891',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $anggota = User::firstOrCreate(
            ['email' => 'anggota@tamu.com'],
            [
                'name' => 'Anggota Lapangan',
                'username' => 'anggota',
                'role' => 'anggota',
                'phone' => '081234567892',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        // 2. Buat Data Judul Kegiatan (Event)
        $event1 = Event::firstOrCreate(
            ['title' => 'Seminar Nasional & Pelantikan Pengurus Akbar 2026'],
            [
                'event_date' => now()->toDateString(),
                'location' => 'Grand Ballroom Lantai 3 Hotel Aryaduta',
                'description' => 'Kegiatan seremonial pelantikan pengurus dan seminar nasional keynote speaker kementerian.',
                'is_active' => true,
            ]
        );

        $event2 = Event::firstOrCreate(
            ['title' => 'Rapat Koordinasi & Evaluasi Kinerja Tahunan'],
            [
                'event_date' => now()->addDays(14)->toDateString(),
                'location' => 'Ruang Sidang Utama Gedung A',
                'description' => 'Pertemuan internal koordinasi program kerja lintas divisi tahun anggaran 2026.',
                'is_active' => false,
            ]
        );

        // 3. Buat Klasifikasi Tempat Duduk Standar (VIP, TK 1, TK 2, TK 3, TK 4)
        $classifications = [
            [
                'name' => 'VIP',
                'code' => 'VIP',
                'description' => 'Area VIP Utama baris depan dekat panggung kehormatan',
                'capacity' => 50,
                'color_badge' => '#d97706', // amber-600 gold
            ],
            [
                'name' => 'TK 1',
                'code' => 'TK1',
                'description' => 'Tribun / Kelas 1 - Sisi Depan Tengah',
                'capacity' => 100,
                'color_badge' => '#2563eb', // blue-600
            ],
            [
                'name' => 'TK 2',
                'code' => 'TK2',
                'description' => 'Tribun / Kelas 2 - Sisi Sayap Kanan & Kiri Depan',
                'capacity' => 150,
                'color_badge' => '#059669', // emerald-600
            ],
            [
                'name' => 'TK 3',
                'code' => 'TK3',
                'description' => 'Tribun / Kelas 3 - Sisi Tengah Belakang',
                'capacity' => 200,
                'color_badge' => '#7c3aed', // violet-600
            ],
            [
                'name' => 'TK 4',
                'code' => 'TK4',
                'description' => 'Tribun / Kelas 4 - Balkon Atas / Area Umum',
                'capacity' => 300,
                'color_badge' => '#4b5563', // gray-600
            ],
        ];

        $classificationModels = [];
        foreach ($classifications as $data) {
            $classificationModels[$data['code']] = SeatingClassification::firstOrCreate(
                ['code' => $data['code']],
                $data
            );
        }

        // 3. Buat Data Contoh Tamu untuk pengujian langsung (sesuai format tabel 9 kolom)
        $sampleGuests = [
            [
                'guest_code' => 'TMU-TK4-001',
                'name' => 'ZULFIKRI',
                'position' => 'BA BAG BEKUM',
                'institution' => 'POLDA NTB',
                'seating_classification_id' => $classificationModels['TK4']->id,
                'seat_number' => 'TK4 (2)',
                'attendance_status' => 'hadir',
                'attendance_day_h' => 'hadir',
                'check_in_time' => now()->subMinutes(10),
                'check_in_by' => $anggota->id,
                'notes' => 'HADIR LANGSUNG',
            ],
            [
                'guest_code' => 'TMU-VIP-001',
                'name' => 'BRIGJEN POL. (PURN) HENDRA WIJAYA',
                'position' => 'DEWAN PEMBINA YAYASAN',
                'institution' => 'YAYASAN BHAYANGKARA',
                'seating_classification_id' => $classificationModels['VIP']->id,
                'seat_number' => 'VIP (1)',
                'attendance_status' => 'hadir',
                'attendance_day_h' => 'hadir',
                'check_in_time' => now()->subMinutes(45),
                'check_in_by' => $anggota->id,
                'notes' => 'Konfirmasi berhalangan karena tugas mendadak',
            ],
            [
                'guest_code' => 'TMU-VIP-002',
                'name' => 'DRA. HJ. SITI NURJANAH, M.SI.',
                'position' => 'KEPALA DINAS PENDIDIKAN',
                'institution' => 'PEMERINTAH PROVINSI',
                'seating_classification_id' => $classificationModels['VIP']->id,
                'seat_number' => 'VIP (2)',
                'attendance_status' => 'tidak_hadir',
                'attendance_day_h' => 'tidak_hadir',
                'check_in_time' => null,
                'check_in_by' => null,
                'notes' => 'Undangan Pejabat Pemprov',
            ],
            [
                'guest_code' => 'TMU-VIP-003',
                'name' => 'PROF. DR. IR. H. BAMBANG SUDARYO, M.ENG.',
                'position' => 'STAF AHLI KEMENTERIAN',
                'institution' => 'KEMENTERIAN PERENCANAAN & PENDIDIKAN',
                'seating_classification_id' => $classificationModels['VIP']->id,
                'seat_number' => 'VIP (3)',
                'attendance_status' => 'hadir',
                'attendance_day_h' => 'hadir',
                'check_in_time' => now()->subMinutes(30),
                'check_in_by' => $anggota->id,
                'notes' => 'Tamu VVIP didampingi 1 asisten',
            ],
            [
                'guest_code' => 'TMU-TK1-001',
                'name' => 'AHMAD FAUZI, S.T., M.KOM.',
                'position' => 'DIREKTUR TEKNOLOGI',
                'institution' => 'PT TEKNOLOGI NUSANTARA',
                'seating_classification_id' => $classificationModels['TK1']->id,
                'seat_number' => 'TK1 (1)',
                'attendance_status' => 'tidak_hadir',
                'attendance_day_h' => 'tidak_hadir',
                'check_in_time' => null,
                'check_in_by' => null,
                'notes' => 'Delegasi Sponsor Gold',
            ],
            [
                'guest_code' => 'TMU-TK1-002',
                'name' => 'RINA MARLINA, S.E.',
                'position' => 'BRANCH MANAGER',
                'institution' => 'BANK MITRA SEJAHTERA',
                'seating_classification_id' => $classificationModels['TK1']->id,
                'seat_number' => 'TK1 (2)',
                'attendance_status' => 'tidak_hadir',
                'attendance_day_h' => 'belum_hadir',
                'check_in_time' => null,
                'check_in_by' => null,
                'notes' => 'Sudah konfirmasi dalam perjalanan',
            ],
            [
                'guest_code' => 'TMU-TK2-001',
                'name' => 'DRS. BUDI SANTOSO',
                'position' => 'KEPALA SEKOLAH',
                'institution' => 'SMA KEBANGSAAN',
                'seating_classification_id' => $classificationModels['TK2']->id,
                'seat_number' => 'TK2 (1)',
                'attendance_status' => 'hadir',
                'attendance_day_h' => 'hadir',
                'check_in_time' => now()->subMinutes(20),
                'check_in_by' => $koordinator->id,
                'notes' => '-',
            ],
            [
                'guest_code' => 'TMU-TK2-002',
                'name' => 'NURUL HIDAYATI, S.PD.',
                'position' => 'KETUA DEWAN GURU',
                'institution' => 'FORUM GURU INDONESIA',
                'seating_classification_id' => $classificationModels['TK2']->id,
                'seat_number' => 'TK2 (2)',
                'attendance_status' => 'tidak_hadir',
                'attendance_day_h' => 'tidak_hadir',
                'check_in_time' => null,
                'check_in_by' => null,
                'notes' => '-',
            ],
            [
                'guest_code' => 'TMU-TK3-001',
                'name' => 'MUHAMMAD RIZKY PRATAMA',
                'position' => 'KETUA BEM',
                'institution' => 'BEM MAHASISWA UNIVERSITAS',
                'seating_classification_id' => $classificationModels['TK3']->id,
                'seat_number' => 'TK3 (1)',
                'attendance_status' => 'hadir',
                'attendance_day_h' => 'hadir',
                'check_in_time' => now()->subMinutes(15),
                'check_in_by' => $anggota->id,
                'notes' => 'Perwakilan Delegasi Mahasiswa',
            ],
            [
                'guest_code' => 'TMU-TK3-002',
                'name' => 'DEWI ANGGRAINI',
                'position' => 'KOORDINATOR RELAWAN',
                'institution' => 'KOMUNITAS LITERASI MUDA',
                'seating_classification_id' => $classificationModels['TK3']->id,
                'seat_number' => 'TK3 (2)',
                'attendance_status' => 'tidak_hadir',
                'attendance_day_h' => 'tidak_hadir',
                'check_in_time' => null,
                'check_in_by' => null,
                'notes' => 'Keluarga sakit, konfirmasi izin via WA',
            ],
            [
                'guest_code' => 'TMU-TK4-002',
                'name' => 'FAJAR RAMADHAN',
                'position' => 'JURNALIS UTAMA',
                'institution' => 'MEDIA WARTA POS',
                'seating_classification_id' => $classificationModels['TK4']->id,
                'seat_number' => 'TK4 (1)',
                'attendance_status' => 'hadir',
                'attendance_day_h' => 'hadir',
                'check_in_time' => now()->subMinutes(5),
                'check_in_by' => $anggota->id,
                'notes' => 'Press / Peliput Berita',
            ],
        ];

        foreach ($sampleGuests as $g) {
            $g['event_id'] = $event1->id;
            Guest::updateOrCreate(
                ['guest_code' => $g['guest_code']],
                $g
            );
        }
    }
}
