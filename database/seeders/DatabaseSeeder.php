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

        // 3. Buat Data Contoh Tamu untuk pengujian langsung
        $sampleGuests = [
            [
                'guest_code' => 'TMU-VIP-001',
                'name' => 'Prof. Dr. Ir. H. Bambang Sudaryo, M.Eng.',
                'email' => 'bambang.sudaryo@univ.ac.id',
                'phone' => '08119876543',
                'institution' => 'Kementerian Perencanaan & Pendidikan',
                'seating_classification_id' => $classificationModels['VIP']->id,
                'seat_number' => 'VIP-A01',
                'attendance_status' => 'hadir',
                'check_in_time' => now()->subMinutes(45),
                'check_in_by' => $anggota->id,
                'notes' => 'Tamu VVIP didampingi 1 asisten',
            ],
            [
                'guest_code' => 'TMU-VIP-002',
                'name' => 'Dra. Hj. Siti Nurjanah, M.Si.',
                'email' => 'siti.nurjanah@pemprov.go.id',
                'phone' => '08129876544',
                'institution' => 'Pemerintah Provinsi',
                'seating_classification_id' => $classificationModels['VIP']->id,
                'seat_number' => 'VIP-A02',
                'attendance_status' => 'hadir',
                'check_in_time' => now()->subMinutes(30),
                'check_in_by' => $anggota->id,
                'notes' => 'Undangan Pejabat Pemprov',
            ],
            [
                'guest_code' => 'TMU-VIP-003',
                'name' => 'Brigjen Pol. (Purn) Hendra Wijaya',
                'email' => 'hendra.wijaya@alumni.org',
                'phone' => '08139876545',
                'institution' => 'Dewan Pembina Yayasan',
                'seating_classification_id' => $classificationModels['VIP']->id,
                'seat_number' => 'VIP-A03',
                'attendance_status' => 'tidak_hadir',
                'check_in_time' => null,
                'check_in_by' => null,
                'notes' => 'Konfirmasi berhalangan karena tugas mendadak',
            ],
            [
                'guest_code' => 'TMU-TK1-001',
                'name' => 'Ahmad Fauzi, S.T., M.Kom.',
                'email' => 'ahmad.fauzi@techindo.com',
                'phone' => '08149876546',
                'institution' => 'PT Teknologi Nusantara',
                'seating_classification_id' => $classificationModels['TK1']->id,
                'seat_number' => 'TK1-01',
                'attendance_status' => 'hadir',
                'check_in_time' => now()->subMinutes(15),
                'check_in_by' => $anggota->id,
                'notes' => 'Delegasi Sponsor Gold',
            ],
            [
                'guest_code' => 'TMU-TK1-002',
                'name' => 'Rina Marlina, S.E.',
                'email' => 'rina.marlina@bankmitra.co.id',
                'phone' => '08159876547',
                'institution' => 'Bank Mitra Sejahtera',
                'seating_classification_id' => $classificationModels['TK1']->id,
                'seat_number' => 'TK1-02',
                'attendance_status' => 'tidak_hadir',
                'check_in_time' => null,
                'check_in_by' => null,
                'notes' => 'Sudah konfirmasi dalam perjalanan',
            ],
            [
                'guest_code' => 'TMU-TK2-001',
                'name' => 'Drs. Budi Santoso',
                'email' => 'budi.santoso@sekolah.sch.id',
                'phone' => '08169876548',
                'institution' => 'SMA Kebangsaan',
                'seating_classification_id' => $classificationModels['TK2']->id,
                'seat_number' => 'TK2-15',
                'attendance_status' => 'hadir',
                'check_in_time' => now()->subMinutes(10),
                'check_in_by' => $koordinator->id,
                'notes' => '',
            ],
            [
                'guest_code' => 'TMU-TK2-002',
                'name' => 'Nurul Hidayati, S.Pd.',
                'email' => 'nurul.hidayati@gmail.com',
                'phone' => '08179876549',
                'institution' => 'Forum Guru Indonesia',
                'seating_classification_id' => $classificationModels['TK2']->id,
                'seat_number' => 'TK2-16',
                'attendance_status' => 'tidak_hadir',
                'check_in_time' => null,
                'check_in_by' => null,
                'notes' => '',
            ],
            [
                'guest_code' => 'TMU-TK3-001',
                'name' => 'Muhammad Rizky Pratama',
                'email' => 'rizky.pratama@student.id',
                'phone' => '08189876550',
                'institution' => 'BEM Mahasiswa',
                'seating_classification_id' => $classificationModels['TK3']->id,
                'seat_number' => 'TK3-05',
                'attendance_status' => 'hadir',
                'check_in_time' => now()->subMinutes(5),
                'check_in_by' => $anggota->id,
                'notes' => 'Perwakilan Delegasi Mahasiswa',
            ],
            [
                'guest_code' => 'TMU-TK3-002',
                'name' => 'Dewi Anggraini',
                'email' => 'dewi.anggraini@komunitas.org',
                'phone' => '08199876551',
                'institution' => 'Komunitas Literasi Muda',
                'seating_classification_id' => $classificationModels['TK3']->id,
                'seat_number' => 'TK3-06',
                'attendance_status' => 'tidak_hadir',
                'check_in_time' => null,
                'check_in_by' => null,
                'notes' => 'Keluarga sakit, konfirmasi izin via WA',
            ],
            [
                'guest_code' => 'TMU-TK4-001',
                'name' => 'Fajar Ramadhan',
                'email' => 'fajar.ramadhan@mediawarta.com',
                'phone' => '08219876552',
                'institution' => 'Media Warta Pos',
                'seating_classification_id' => $classificationModels['TK4']->id,
                'seat_number' => 'TK4-30',
                'attendance_status' => 'hadir',
                'check_in_time' => now()->subMinutes(2),
                'check_in_by' => $anggota->id,
                'notes' => 'Press / Peliput Berita',
            ],
            [
                'guest_code' => 'TMU-TK4-002',
                'name' => 'Wahyu Hidayat',
                'email' => 'wahyu.h@gmail.com',
                'phone' => '08229876553',
                'institution' => 'Umum',
                'seating_classification_id' => $classificationModels['TK4']->id,
                'seat_number' => 'TK4-31',
                'attendance_status' => 'tidak_hadir',
                'check_in_time' => null,
                'check_in_by' => null,
                'notes' => '',
            ],
        ];

        foreach ($sampleGuests as $g) {
            $g['event_id'] = $event1->id;
            Guest::firstOrCreate(
                ['guest_code' => $g['guest_code']],
                $g
            );
        }
    }
}
