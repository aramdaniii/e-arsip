<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Surat;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SuratSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoriSk = Kategori::where('nama', 'SK')->first();
        $kategoriUndangan = Kategori::where('nama', 'Undangan')->first();
        $kategoriNotaDinas = Kategori::where('nama', 'Nota Dinas')->first();
        $kategoriSuratTugas = Kategori::where('nama', 'Surat Tugas')->first();

        $surats = [
            [
                'nomor_surat' => '001/SK/2024/001',
                'judul_surat' => 'SK Pengangkatan Karyawan Tetap',
                'jenis_surat' => 'Masuk',
                'tanggal_surat' => '2024-01-15',
                'instansi_pengirim' => 'Direktorat Jenderal',
                'ringkasan' => 'Surat keputusan mengenai pengangkatan karyawan tetap periode 2024',
                'file_pdf' => null,
                'kategori_id' => $kategoriSk->id,
            ],
            [
                'nomor_surat' => '002/UND/2024/002',
                'judul_surat' => 'Undangan Rapat Koordinasi',
                'jenis_surat' => 'Masuk',
                'tanggal_surat' => '2024-02-20',
                'instansi_pengirim' => 'Kementerian Pusat',
                'ringkasan' => 'Undangan untuk menghadiri rapat koordinasi nasional di Jakarta',
                'file_pdf' => null,
                'kategori_id' => $kategoriUndangan->id,
            ],
            [
                'nomor_surat' => '003/ND/2024/003',
                'judul_surat' => 'Nota Dinas Perintah Tugas',
                'jenis_surat' => 'Keluar',
                'tanggal_surat' => '2024-03-10',
                'instansi_pengirim' => 'Kantor Cabang Utama',
                'ringkasan' => 'Nota dinas perintah tugas untuk inspeksi lapangan',
                'file_pdf' => null,
                'kategori_id' => $kategoriNotaDinas->id,
            ],
            [
                'nomor_surat' => '004/ST/2024/004',
                'judul_surat' => 'Surat Tugas Dinas Luar',
                'jenis_surat' => 'Keluar',
                'tanggal_surat' => '2024-04-05',
                'instansi_pengirim' => 'Bagian SDM',
                'ringkasan' => 'Surat tugas untuk mengikuti pelatihan di Bandung',
                'file_pdf' => null,
                'kategori_id' => $kategoriSuratTugas->id,
            ],
            [
                'nomor_surat' => '005/SK/2024/005',
                'judul_surat' => 'SK Kenaikan Pangkat',
                'jenis_surat' => 'Masuk',
                'tanggal_surat' => '2024-04-25',
                'instansi_pengirim' => 'Badan Kepegawaian',
                'ringkasan' => 'Surat keputusan kenaikan pangkat pegawai tahun 2024',
                'file_pdf' => null,
                'kategori_id' => $kategoriSk->id,
            ],
        ];

        foreach ($surats as $surat) {
            Surat::create($surat);
        }
    }
}
