<?php

use App\Models\PropertyClassification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class PropertyClassificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        PropertyClassification::truncate();
        Schema::enableForeignKeyConstraints();

        $class = new PropertyClassification();
        $class->insert([
            [
                'label'    		=> '田',
            ],
            [
                'label'    		=> '畑',
            ],
            [
                'label'    		=> '宅地',
            ],
            [
                'label'    		=> '学校用地',
            ],
            [
                'label'    		=> '鉄道用地',
            ],
            [
                'label'    		=> '塩田',
            ],
            [
                'label'    		=> '鉱泉地',
            ],
            [
                'label'    		=> '池沼',
            ],
            [
                'label'    		=> '山林',
            ],
            [
                'label'    		=> '牧場',
            ],
            [
                'label'    		=> '原野',
            ],
            [
                'label'    		=> '墓地',
            ],
            [
                'label'    		=> '境内地',
            ],
            [
                'label'    		=> '運河用地',
            ],
            [
                'label'    		=> '水道用地',
            ],
            [
                'label'    		=> '用悪水路',
            ],
            [
                'label'    		=> 'ため池',
            ],
            [
                'label'    		=> '堤',
            ],
            [
                'label'    		=> '井溝',
            ],
            [
                'label'    		=> '保安林',
            ],
            [
                'label'    		=> '公衆用道路',
            ],
            [
                'label'    		=> '公園',
            ],
            [
                'label'    		=> '雑種地',
            ],
            [
                'label'    		=> '他',
            ],

        ]);
    }
}
