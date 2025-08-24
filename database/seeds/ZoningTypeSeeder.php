<?php

use App\Models\ZoningType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ZoningTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        ZoningType::truncate();
        Schema::enableForeignKeyConstraints();

        $zone = new ZoningType();
        $zone->insert([
            [
                'label'    		=> '第一種低層住居専用地域',
            ],
            [
                'label'    		=> '第二種低層住居専用地域',
            ],
            [
                'label'    		=> '第一種中高層住居専用地域',
            ],
            [
                'label'    		=> '第二種中高層住居専用地域',
            ],
            [
                'label'    		=> '第一種住居地域',
            ],
            [
                'label'    		=> '第二種住居地域',
            ],
            [
                'label'    		=> '準住居地域',
            ],
            [
                'label'    		=> '田園住居地域',
            ],
            [
                'label'    		=> '近隣商業地域',
            ],
            [
                'label'    		=> '商業地域',
            ],
            [
                'label'    		=> '準工業地域',
            ],
            [
                'label'    		=> '工業地域',
            ],
            [
                'label'    		=> '工業専用地域',
            ],
            [
                'label'    		=> '無指定',
            ],
        ]);
    }
}
