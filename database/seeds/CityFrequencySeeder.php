<?php

use App\Models\CityFrequency;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class CityFrequencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    private $cities = [
        [1, '仙台市', 'Sendai-Shi', 3],
        [2, '塩竈市', 'Shiogama-Shi', 3],
        [3, '名取市', 'Natori-Shi', 3],
        [4, '多賀城市', 'Tagajo-Shi', 3],
        [5, '岩沼市', 'Iwanuma-Shi', 3],
        [6, '富谷市', 'Tomigaya-Shi', 3],
        [7, '宮城郡', 'Miyagi-Gun', 3],
        [8, '黒川郡', 'Kurokawa-Gun', 3],
        [9, '石巻市', 'Ishinomaki-Shi', 2],
        [10, '白石市', 'Shiroishi-Shi', 2],
        [11, '東松島市', 'Higashi-Matsushima-Shi', 2],
        [12, '大崎市', 'Osaki-Shi', 2],
        [13, '柴田郡', 'Shibata-Gun', 2],
        [14, '気仙沼市', 'Kessennuma-Shi', 1],
        [15, '角田市', 'Kakuda-Shi', 1],
        [16, '登米市', 'Tome-Shi', 1],
        [17, '栗原市', 'Kurihara-Shi', 1],
        [18, '刈田郡', 'Katta-Gun', 1],
        [19, '伊具郡', 'Igu-Gun', 1],
        [20, '亘理郡', 'Watari-Gun', 1],
        [21, '加美郡', 'Kami-Gun', 1],
        [22, '遠田郡', 'Toda-Gun', 1],
        [23, '牡鹿郡', 'Oshika-Gun', 1],
        [24, '本吉郡', 'Motoyoshi-Gun', 1],
    ];

    private function truncate()
    {
        Schema::disableForeignKeyConstraints();
        CityFrequency::truncate();
        Schema::enableForeignKeyConstraints();
    }

    public function run()
    {
        $this->truncate();
        $cityFrequency = new CityFrequency();
        foreach ($this->cities as $status) {
            // Insert the record
            $cityFrequency->create([
                'id' => $status[0],
                'city_search_text' => $status[1],
                'display_name' => $status[2],
                'scraping_frequency_id' => $status[3],
            ]);
        }
    }
}
