<?php

use App\Models\HouseLayout;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class HouseLayoutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        HouseLayout::truncate();
        Schema::enableForeignKeyConstraints();
        $houseLayout = new HouseLayout();
        $houseLayout->insert([
            [
                'id'        => 1,
                'label'     => '4LDK',
            ],
            [
                'id'        => 2,
                'label'     => '3LDK～4LDK',
            ],
            [
                'id'        => 3,
                'label'     => '3LDK+S（納戸）',
            ],
            [
                'id'        => 4,
                'label'     => '3LDK・3LDK+S（納戸）',
            ],
        ]);
    }
}
