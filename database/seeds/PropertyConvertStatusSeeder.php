<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use App\Models\PropertyConvertStatus as ModelsPropertyConvertStatus;

class PropertyConvertStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        ModelsPropertyConvertStatus::truncate();
        Schema::enableForeignKeyConstraints();
        $PropertyConvertStatus = new ModelsPropertyConvertStatus();
        $PropertyConvertStatus->insert([
            [
                'id'    => 0,
                'label' => '正常終了',
            ],
            [
                'id'    => 100,
                'label' => '住所違い',
            ],
            [
                'id'    => 200,
                'label' => '料金違い',
            ],
            [
                'id'    => 300,
                'label' => '土地面積違い',
            ],
            [
                'id'    => 999,
                'label' => '更新済み',
            ],
            [
                'id'    => 1000,
                'label' => '不整合データバックアップ',
            ]
        ]);
    }
}
