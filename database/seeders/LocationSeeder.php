<?php

namespace Database\Seeders;

use App\Models\Provider;
use App\Models\Village;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'Lancok' => [
                [
                    'latitude' => 5.141042756503667,
                    'longitude' => 97.18746585767126,
                    'provider' => 'PT. Viola Cipta Mahakarya',
                ],
            ],
            'Lhok Pawoh' => [
                [
                    'latitude' => 3.622720533165817,
                    'longitude' => 96.89655560000001,
                    'provider' => 'PT. Viola Cipta Mahakarya',
                ],
            ],
            'Birem Puntong' => [
                [
                    'latitude' => 4.505705339515206,
                    'longitude' => 97.95463255767127,
                    'provider' => 'PT. Viola Cipta Mahakarya',
                ],
            ],
            'Tanjung Putri' => [
                [
                    'latitude' => -2.877001524381191,
                    'longitude' => 111.44537182883563,
                    'provider' => 'CV. Clara Benefecia',
                ],
            ],
            'Leato Selatan' => [
                [
                    'latitude' => 0.4976394696067839,
                    'longitude' => 123.07166035767128,
                    'provider' => 'PT. Nila Nasra Nina',
                ],
            ],
            'Banagan' => [
                [
                    'latitude' => 0.865083858971125,
                    'longitude' => 120.32922219999999,
                    'provider' => 'PT. Nila Nasra Nina',
                ],
            ],
            'Waelihang' => [
                [
                    'latitude' => -3.057899237294112,
                    'longitude' => 126.73451511534252,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Labetawi' => [
                [
                    'latitude' => -5.557410337538132,
                    'longitude' => 132.78091035767125,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Warmasen' => [
                [
                    'latitude' => -0.4217620147341685,
                    'longitude' => 130.84085475767125,
                    'provider' => 'PT. Artamakmur Permai',
                ],
            ],
            'Samkai' => [
                [
                    'latitude' => -8.49621912254198,
                    'longitude' => 140.37083330000002,
                    'provider' => 'PT. Artamakmur Permai',
                ],
            ],
            // 10

            'Sekanak Raya' => [
                [
                    'latitude' => 1.1433338471009609,
                    'longitude' => 103.88807257116436,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Kasu' => [
                [
                    'latitude' => 1.0719601582943228,
                    'longitude' => 103.82843367116435,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Sembulang' => [
                [
                    'latitude' => 0.808475283129442,
                    'longitude' => 104.22340597116435,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Poncosari' => [
                [
                    'latitude' => -7.988075930102438,
                    'longitude' => 110.21982705767128,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Ketapang' => [
                [
                    'latitude' => -5.741389024817532,
                    'longitude' => 105.7974167,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Seraya Timur' => [
                [
                    'latitude' => -8.41442005982483,
                    'longitude' => 115.69885232698621,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Aeng Batu Batu' => [
                [
                    'latitude' => -5.2357024955697895,
                    'longitude' => 119.38287272089083,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Sumare' => [
                [
                    'latitude' => -2.6384737856983196,
                    'longitude' => 118.81184402883564,
                    'provider' => 'PT. Aisha Bangun Raya',
                ],
            ],
            'Babana' => [
                [
                    'latitude' => -2.074479963927653,
                    'longitude' => 119.19987817116437,
                    'provider' => 'PT. Aisha Bangun Raya',
                ],
            ],
            'Balangloe Tarowang' => [
                [
                    'latitude' => -5.602228736161824,
                    'longitude' => 119.87966670000002,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            // 20

            'Untia' => [
                [
                    'latitude' => -5.067356809578967,
                    'longitude' => 119.47407257116436,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Tongke Tongke' => [
                [
                    'latitude' => -5.158696563217311,
                    'longitude' => 120.2742222,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Angkue' => [
                [
                    'latitude' => -5.063196534541444,
                    'longitude' => 120.29413255767126,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Bentengnge' => [
                [
                    'latitude' => -5.5616475334423345,
                    'longitude' => 120.19577145767126,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Terapung' => [
                [
                    'latitude' => -4.884435792430778,
                    'longitude' => 121.9393932865069,
                    'provider' => 'PT. Wirabaya Nusantara Permai',
                ],
            ],
            'Anaiwoi' => [
                [
                    'latitude' => -4.372072433401497,
                    'longitude' => 121.51870074232875,
                    'provider' => 'PT. Wirabaya Nusantara Permai',
                ],
            ],
            'Sorue Jaya' => [
                [
                    'latitude' => -3.9393116477005545,
                    'longitude' => 122.62627145767128,
                    'provider' => 'PT. Wirabaya Nusantara Permai',
                ],
            ],
            'Gerak Makmur' => [
                [
                    'latitude' => -5.645709510606588,
                    'longitude' => 122.76043367116436,
                    'provider' => 'PT. Wirabaya Nusantara Permai',
                ],
            ],
            'Malalanda' => [
                [
                    'latitude' => -4.845260614062684,
                    'longitude' => 123.18082705767127,
                    'provider' => 'PT. Wirabaya Nusantara Permai',
                ],
            ],
            'Pulau Bungin' => [
                [
                    'latitude' => -8.47760801431265,
                    'longitude' => 116.99472854232873,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            // 30

            'Bilelando' => [
                [
                    'latitude' => -8.855076381864384,
                    'longitude' => 116.39808778650688,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Ekas Buana' => [
                [
                    'latitude' => -8.872163692608845,
                    'longitude' => 116.45555560000001,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Adang' => [
                [
                    'latitude' => -8.161043318349114,
                    'longitude' => 124.44732257116438,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Mudakaputu' => [
                [
                    'latitude' => -8.261892185271046,
                    'longitude' => 122.99184402883562,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Warloka' => [
                [
                    'latitude' => -8.601896477756426,
                    'longitude' => 119.80931184232875,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Sulamu' => [
                [
                    'latitude' => -10.035431500377483,
                    'longitude' => 123.60254291534248,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Wasileo' => [
                [
                    'latitude' => 1.3806779600983636,
                    'longitude' => 128.74691035767125,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Supu' => [
                [
                    'latitude' => 2.187000473279092,
                    'longitude' => 127.97881632883562,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Sangowo Timur' => [
                [
                    'latitude' => 2.104793367165947,
                    'longitude' => 128.56808329999998,
                    'provider' => 'PT. Adhi Karya (Persero) Tbk',
                ],
            ],
            'Sungsang IV' => [
                [
                    'latitude' => '-2.350082',
                    'longitude' => '104.904486',
                    'provider' => 'PT. Naurah Dinamika Nusantara',
                ],
            ],
            'Bandar Agung' => [
                [
                    'latitude' => -5.624918910880621,
                    'longitude' => 105.78831632883563,
                    'provider' => 'PT. Naurah Dinamika Nusantara',
                ],
            ],
            // 40

            'Sukorahayu' => [
                [
                    'latitude' => -5.231495753717723,
                    'longitude' => 105.8474488865069,
                    'provider' => 'PT. Naurah Dinamika Nusantara',
                ],
            ],
            'Margasari' => [
                [
                    'latitude' => -5.26361962815777,
                    'longitude' => 105.85913889999999,
                    'provider' => 'PT. Naurah Dinamika Nusantara',
                ],
            ],
            'Cikiruhwetan' => [
                [
                    'latitude' => -6.83842776990258,
                    'longitude' => 105.88245512883563,
                    'provider' => 'PT. Tirta Wandhira Utama',
                ],
            ],
            'Wanasari' => [
                [
                    'latitude' => -7.444096947059412,
                    'longitude' => 106.98601707116438,
                    'provider' => 'PT. Tirta Wandhira Utama',
                ],
            ],
            'Gebang Mekar' => [
                [
                    'latitude' => -6.8147291044712786,
                    'longitude' => 108.72811548650691,
                    'provider' => 'PT. Bumi Delta Hatten',
                ],
            ],
            'Ciwaru' => [
                [
                    'latitude' => -7.187308398439639,
                    'longitude' => 106.45550438650689,
                    'provider' => 'PT. Bumi Delta Hatten',
                ],
            ],
            'Lateng' => [
                [
                    'latitude' => -8.198864454859278,
                    'longitude' => 114.3812222,
                    'provider' => 'PT. Rukun Jaya Madura Group',
                ],
            ],
            'Pujiharjo' => [
                [
                    'latitude' => -8.37870845656512,
                    'longitude' => 112.90066221349308,
                    'provider' => 'PT. Rukun Jaya Madura Group',
                ],
            ],
            'Bulumeduro' => [
                [
                    'latitude' => -6.770555897820224,
                    'longitude' => 111.72234402883562,
                    'provider' => 'PT. Rukun Jaya Madura Group',
                ],
            ],
            'Ujung Said' => [
                [
                    'latitude' => 0.672043291702622,
                    'longitude' => 112.37847471534361,
                    'provider' => 'PT. Duta Tunggal Jaya',
                ],
            ],
            // 50

            'Sungai Nyirih' => [
                [
                    'latitude' => 1.0586438320772262,
                    'longitude' => 108.97082257116436,
                    'provider' => 'PT. Duta Tunggal Jaya',
                ],
            ],
            'Bumiharjo' => [
                [
                    'latitude' => -6.408019625737977,
                    'longitude' => 110.8371111,
                    'provider' => 'PT. Rukun Jaya Madura Group',
                ],
            ],
            'Karangduwur' => [
                [
                    'latitude' => -7.77029148452222,
                    'longitude' => 109.41389962883562,
                    'provider' => 'PT. Rukun Jaya Madura Group',
                ],
            ],
            'Banyutowo' => [
                [
                    'latitude' => -6.459833610682878,
                    'longitude' => 111.04937817116438,
                    'provider' => 'PT. Rukun Jaya Madura Group',
                ],
            ],
            'Kertojayan' => [
                [
                    'latitude' => -7.830941039505277,
                    'longitude' => 109.82494001349309,
                    'provider' => 'PT. Tirai Megah Utama',
                ],
            ],
            'Jatimalang' => [
                [
                    'latitude' => -7.8795309043318635,
                    'longitude' => 109.98419888650687,
                    'provider' => 'PT. Tirai Megah Utama',
                ],
            ],
            'Karangjaladri' => [
                [
                    'latitude' => -7.712919728153359,
                    'longitude' => 108.5014444,
                    'provider' => 'PT. Wirakarsa Konstruksi',
                ],
            ],
            'Karangsari' => [
                [
                    'latitude' => -7.582740009804639,
                    'longitude' => 107.61703852883562,
                    'provider' => 'PT. Wirakarsa Konstruksi',
                ],
            ],
            'Merpas' => [
                [
                    'latitude' => -4.913974290804324,
                    'longitude' => 103.53373292883563,
                    'provider' => 'PT. Karsa Prabala',
                ],
            ],
            'Penago I' => [
                [
                    'latitude' => -4.2479784095929105,
                    'longitude' => 102.66350634232872,
                    'provider' => 'PT. Karsa Prabala',
                ],
            ],
            // 60

            'Padang Sarai' => [
                [
                    'latitude' => -0.8109716391072456,
                    'longitude' => 100.29553414232873,
                    'provider' => 'PT. Indopenta Bumi Permai',
                ],
            ],
            'Katapiang' => [
                [
                    'latitude' => -0.7565890814960162,
                    'longitude' => 100.24478852883563,
                    'provider' => 'PT. Indopenta Bumi Permai',
                ],
            ],
            'Dapenda' => [
                [
                    'latitude' => -6.917229138889631,
                    'longitude' => 114.04139524232873,
                    'provider' => 'CV Cendana Indah',
                ],
            ],
            'Kuala Raja' => [
                [
                    'latitude' => 4.505737426550168,
                    'longitude' => 97.95462182883564,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Ghone Bhalano' => [
                [
                    'tahap' => 2,
                    'latitude' => -4.8385000,
                    'longitude' => 122.7382000,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Kahyapu' => [
                [
                    'tahap' => 2,
                    'latitude' => -5.423382,
                    'longitude' => 102.3578423,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Lamu' => [
                [
                    'tahap' => 2,
                    'latitude' => 0.470433,
                    'longitude' => 122.973467,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Pentadu Barat' => [
                [
                    'tahap' => 2,
                    'latitude' => 0.5101715,
                    'longitude' => 122.3419274,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Mootinelo' => [
                [
                    'tahap' => 2,
                    'latitude' => 0.354145,
                    'longitude' => 123.407945,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Bunyu Selatan' => [
                [
                    'tahap' => 2,
                    'latitude' => 3.469500,
                    'longitude' => 117.848600,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Sungai Padang' => [
                [
                    'tahap' => 2,
                    'latitude' => -2.592542,
                    'longitude' => 107.747167,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Tukak' => [
                [
                    'tahap' => 2,
                    'latitude' => -2.997230,
                    'longitude' => 106.399560,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Cemaga Utara' => [
                [
                    'tahap' => 2,
                    'latitude' => 3.829050,
                    'longitude' => 108.243540,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Pambang Pesisir' => [
                [
                    'tahap' => 2,
                    'latitude' => 1.488350,
                    'longitude' => 102.502820,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Tegineneng' => [
                [
                    'tahap' => 2,
                    'latitude' => -5.578611,
                    'longitude' => 104.814167,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Cabang' => [
                [
                    'tahap' => 2,
                    'latitude' => -4.63661,
                    'longitude' => 105.748111,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Kunjir' => [
                [
                    'tahap' => 2,
                    'latitude' => -5.865889,
                    'longitude' => 105.590139,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Durian' => [
                [
                    'tahap' => 2,
                    'latitude' => -5.586667,
                    'longitude' => 105.111667,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Maitara Tengah' => [
                [
                    'tahap' => 2,
                    'latitude' => 0.729722,
                    'longitude' => 127.368333,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Bajo' => [
                [
                    'tahap' => 2,
                    'latitude' => -2.0061038,
                    'longitude' => 125.974429,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Labuhan Sangoro' => [
                [
                    'tahap' => 2,
                    'latitude' => -8.683333,
                    'longitude' => 117.700000,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Jala' => [
                [
                    'tahap' => 2,
                    'latitude' => -8.761044,
                    'longitude' => 118.423719,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Bintaro' => [
                [
                    'tahap' => 2,
                    'latitude' => -8.566812,
                    'longitude' => 116.075936,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Kamalaputi' => [
                [
                    'tahap' => 2,
                    'latitude' => -9.654212,
                    'longitude' => 120.263889,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Kebirangga' => [
                [
                    'tahap' => 2,
                    'latitude' => -8.544100,
                    'longitude' => 121.439300,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Kaye' => [
                [
                    'tahap' => 2,
                    'latitude' => -5.550180,
                    'longitude' => 138.125130,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Baurung' => [
                [
                    'tahap' => 2,
                    'latitude' => -3.528400,
                    'longitude' => 118.986600,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Bambakoro' => [
                [
                    'tahap' => 2,
                    'latitude' => -1.455430,
                    'longitude' => 119.340270,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Nisombalia' => [
                [
                    'tahap' => 2,
                    'latitude' => -5.027415,
                    'longitude' => 119.467885,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Tanete' => [
                [
                    'tahap' => 2,
                    'latitude' => -4.502900,
                    'longitude' => 119.620100,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Bolano Tengah' => [
                [
                    'tahap' => 2,
                    'latitude' => 0.612400,
                    'longitude' => 120.942700,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Labuan' => [
                [
                    'tahap' => 2,
                    'latitude' => -1.417200,
                    'longitude' => 120.785300,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Kalumbatan' => [
                [
                    'tahap' => 2,
                    'latitude' => -1.530386,
                    'longitude' => 123.479261,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Kalupapi' => [
                [
                    'tahap' => 2,
                    'latitude' => -2.008432,
                    'longitude' => 123.136278,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Momalia II' => [
                [
                    'tahap' => 2,
                    'latitude' => 0.366432,
                    'longitude' => 123.633420,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Bagan Kuala' => [
                [
                    'tahap' => 2,
                    'latitude' => 3.513498,
                    'longitude' => 99.191560,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Pematang Sei Baru' => [
                [
                    'tahap' => 2,
                    'latitude' => 2.992644,
                    'longitude' => 99.824255,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Perupuk' => [
                [
                    'tahap' => 2,
                    'latitude' => 3.245812,
                    'longitude' => 99.444321,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
            'Kwala Gebang' => [
                [
                    'tahap' => 2,
                    'latitude' => 4.041692,
                    'longitude' => 98.435427,
                    'provider' => 'PT. Toleransi Aceh',
                ],
            ],
        ];

        foreach ($data as $villageName => $locations) {
            $village = Village::where('name', $villageName)->first();

            if (! $village) {
                continue;
            }

            foreach ($locations as $locationData) {
                $provider = Provider::firstOrCreate(['name' => $locationData['provider']]);
                $village->locations()->firstOrCreate(
                    [
                        'latitude' => $locationData['latitude'],
                        'longitude' => $locationData['longitude'],
                    ],
                    [
                        'tahap' => $locationData['tahap'] ?? 1,
                        'provider_id' => $provider->id,
                    ]
                );
            }
        }
    }
}
