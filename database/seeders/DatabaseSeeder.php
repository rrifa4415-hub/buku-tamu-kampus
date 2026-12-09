<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (Event::query()->exists()) {
            return;
        }

        $seminar = Event::create([
            'name' => 'Seminar Nasional Teknologi Informasi',
            'date' => '2026-12-05',
            'location' => 'Aula Utama Kampus',
            'organizer' => 'Himpunan Mahasiswa Teknologi Informasi',
            'status' => 'aktif',
        ]);

        $workshop = Event::create([
            'name' => 'Workshop Public Speaking',
            'date' => '2026-11-20',
            'location' => 'Gedung Serbaguna',
            'organizer' => 'BEM Kampus',
            'status' => 'selesai',
        ]);

        $pelatihan = Event::create([
            'name' => 'Pelatihan Kepemimpinan Mahasiswa',
            'date' => '2026-12-15',
            'location' => 'Ruang Teater',
            'organizer' => 'Fakultas Sains dan Teknologi',
            'status' => 'aktif',
        ]);

        $seminar->guests()->createMany([
            [
                'name' => 'Andi Rahmat',
                'identity_number' => '202101001',
                'institution' => 'UIN Alauddin',
                'category' => 'Mahasiswa',
                'phone' => '081234567801',
                'message' => 'Materinya sangat bermanfaat.',
            ],
            [
                'name' => 'Dr. Siti Aminah',
                'identity_number' => '197805122005012003',
                'institution' => 'UIN Alauddin',
                'category' => 'Dosen',
                'phone' => '081234567802',
                'message' => 'Semoga kegiatan seperti ini rutin diadakan.',
            ],
            [
                'name' => 'Budi Santoso',
                'identity_number' => '202201045',
                'institution' => 'Universitas Hasanuddin',
                'category' => 'Mahasiswa',
                'phone' => '081234567803',
                'message' => 'Pembicara yang inspiratif.',
            ],
            [
                'name' => 'H. Muh. Yusuf',
                'identity_number' => 'VIP-001',
                'institution' => 'Pemerintah Kota',
                'category' => 'Tamu VIP',
                'phone' => '081234567804',
                'message' => 'Acara berjalan dengan baik.',
            ],
            [
                'name' => 'Nurhaliza',
                'identity_number' => '202301012',
                'institution' => 'Politeknik Negeri',
                'category' => 'Mahasiswa',
                'phone' => '081234567805',
                'message' => 'Senang bisa ikut serta.',
            ],
        ]);

        $workshop->guests()->createMany([
            [
                'name' => 'Rina Marlina',
                'identity_number' => '202102033',
                'institution' => 'UIN Alauddin',
                'category' => 'Mahasiswa',
                'phone' => '081234567806',
                'message' => 'Latihannya sangat praktis.',
            ],
            [
                'name' => 'Ahmad Fauzi',
                'identity_number' => '198510102010011002',
                'institution' => 'UIN Alauddin',
                'category' => 'Dosen',
                'phone' => '081234567807',
                'message' => 'Peserta cukup antusias.',
            ],
            [
                'name' => 'Warga Sekitar',
                'identity_number' => 'UMUM-001',
                'institution' => 'Masyarakat Umum',
                'category' => 'Umum',
                'phone' => '081234567808',
                'message' => 'Terima kasih atas kesempatannya.',
            ],
        ]);

        $pelatihan->guests()->createMany([
            [
                'name' => 'Fajar Ramadhan',
                'identity_number' => '202203078',
                'institution' => 'UIN Alauddin',
                'category' => 'Mahasiswa',
                'phone' => '081234567809',
                'message' => 'Menunggu materi berikutnya.',
            ],
            [
                'name' => 'Dewi Lestari',
                'identity_number' => '202303099',
                'institution' => 'Universitas Hasanuddin',
                'category' => 'Mahasiswa',
                'phone' => '081234567810',
                'message' => 'Sangat memotivasi.',
            ],
        ]);
    }
}
