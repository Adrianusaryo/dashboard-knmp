<?php

namespace Database\Seeders;

use App\Models\MasterWork;
use Illuminate\Database\Seeder;

class MasterWorkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MasterWork::insert([
            [
                'nama_pekerjaan' => 'Tambatan Perahu',
                'deskripsi' => 'Penyediaan/perbaikan tambatan perahu.'
            ],
            [
                'nama_pekerjaan' => 'Kios Perbekalan',
                'deskripsi' => 'Penyediaan/perbaikan kios perbekalan melaut.'
            ],
            [
                'nama_pekerjaan' => 'Shelter Pendaratan Ikan',
                'deskripsi' => 'Penyediaan/perbaikan shelter pendaratan ikan.'
            ],
            [
                'nama_pekerjaan' => 'Miniplan Pengolahan Ikan',
                'deskripsi' => 'Penyediaan/perbaikan miniplan pengolahan ikan.'
            ],
            [
                'nama_pekerjaan' => 'Sentra Kuliner',
                'deskripsi' => 'Penyediaan/perbaikan sentra kuliner produk perikanan.'
            ],
            [
                'nama_pekerjaan' => 'Bengkel Nelayan',
                'deskripsi' => 'Penyediaan/perbaikan kios perbengkelan nelayan dan perlengkapannya.'
            ],
            [
                'nama_pekerjaan' => 'Docking Kapal',
                'deskripsi' => 'Penyediaan/perbaikan docking kapal nelayan.'
            ],
            [
                'nama_pekerjaan' => 'Saluran dan Jalan Kawasan',
                'deskripsi' => 'Penyediaan/perbaikan jalan di kawasan lahan pembangunan.'
            ],
            [
                'nama_pekerjaan' => 'Bale Nelayan',
                'deskripsi' => 'Penyediaan/perbaikan bale nelayan.'
            ],
            [
                'nama_pekerjaan' => 'Kantor Pengelola',
                'deskripsi' => 'Penyediaan/perbaikan kantor pengelola.'
            ],
            [
                'nama_pekerjaan' => 'Sarana Air Bersih',
                'deskripsi' => 'Penyediaan/perbaikan sarana air bersih.'
            ],
            [
                'nama_pekerjaan' => 'Toilet Umum',
                'deskripsi' => 'Penyediaan/perbaikan sarana toilet umum.'
            ],
            [
                'nama_pekerjaan' => 'Penerangan Kawasan',
                'deskripsi' => 'Penyediaan/perbaikan penerangan kawasan.'
            ],
            [
                'nama_pekerjaan' => 'Pagar, Gapura, dan/atau Landmark',
                'deskripsi' => 'Penyediaan/perbaikan pagar, gapura, dan/atau landmark Kampung Nelayan Merah Putih.'
            ],
            [
                'nama_pekerjaan' => 'Kapal Penangkap Ikan',
                'deskripsi' => 'Penyediaan kapal penangkap ikan.'
            ],
            [
                'nama_pekerjaan' => 'Mesin Kapal Perikanan',
                'deskripsi' => 'Penyediaan mesin kapal perikanan.'
            ],
            [
                'nama_pekerjaan' => 'Alat Penangkapan Ikan',
                'deskripsi' => 'Penyediaan alat penangkapan ikan.'
            ],
            [
                'nama_pekerjaan' => 'Perlengkapan Kios Perbekalan Melaut',
                'deskripsi' => 'Penyediaan perlengkapan kios perbekalan melaut.'
            ],
            [
                'nama_pekerjaan' => 'Gudang Beku Portabel',
                'deskripsi' => 'Penyediaan gudang beku portabel (cold storage).'
            ],
            [
                'nama_pekerjaan' => 'Kendaraan Berpendingin',
                'deskripsi' => 'Penyediaan kendaraan berpendingin.'
            ],
            [
                'nama_pekerjaan' => 'Coolbox',
                'deskripsi' => 'Penyediaan coolbox.'
            ],
            [
                'nama_pekerjaan' => 'Pondasi Pabrik Es Portabel',
                'deskripsi' => 'Penyediaan pondasi pabrik es portabel.'
            ],
            [
                'nama_pekerjaan' => 'Pondasi Gudang Beku Portabel',
                'deskripsi' => 'Penyediaan pondasi gudang beku portabel.'
            ],
            [
                'nama_pekerjaan' => 'Pabrik Es Portabel',
                'deskripsi' => 'Penyediaan pabrik es portabel.'
            ],
            [
                'nama_pekerjaan' => 'Sarana Pascapanen',
                'deskripsi' => 'Penyediaan sarana pascapanen.'
            ],
            [
                'nama_pekerjaan' => 'Solar Cell',
                'deskripsi' => 'Penyediaan solar cell.'
            ],
            [
                'nama_pekerjaan' => 'Sarana Pengangkut',
                'deskripsi' => 'Penyediaan sarana pengangkut.'
            ],
            [
                'nama_pekerjaan' => 'Sarana dan Prasarana Pengelolaan Sampah',
                'deskripsi' => 'Penyediaan/perbaikan sarana dan prasarana pengelolaan sampah seperti tempat penampungan dan sarana pengelolaan sampah atau daur ulang.'
            ],
            [
                'nama_pekerjaan' => 'Biaya Operasional',
                'deskripsi' => 'Biaya operasional.'
            ],
            [
                'nama_pekerjaan' => 'Sarana dan Prasarana Lainnya',
                'deskripsi' => 'Penyediaan/perbaikan sarana dan/atau prasarana lainnya di Kampung Nelayan Merah Putih.'
            ],
            [
                'nama_pekerjaan' => 'Sarana dan Prasarana Lainnya Mendukung Produksi',
                'deskripsi' => 'Penyediaan/perbaikan sarana dan/atau prasarana lainnya yang mendukung produksi.'
            ],
        ]);
    }
}
