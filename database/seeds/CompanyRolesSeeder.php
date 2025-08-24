<?php

use Carbon\Carbon;
use App\Models\CompanyRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class CompanyRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Truncate the table
        Schema::disableForeignKeyConstraints();
        CompanyRole::truncate();
        Schema::enableForeignKeyConstraints();

        $companyRole = new CompanyRole();
        $companyRole->insert([
            [
                'id'       			=> CompanyRole::ROLE_ADMIN,
                'name'  			=> 'ADMIN',
                'Label'      		=> 'admin(不動産)'
            ],
            [
                'id'       			=> CompanyRole::ROLE_HOME_MAKER,
                'name'  			=> 'HOME_MAKER',
                'Label'      		=> 'ハウスメーカー'
            ]
        ]);
    }
}
