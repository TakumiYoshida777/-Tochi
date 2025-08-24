<?php

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use App\Models\CustomerSearchHistoryPropertyType;
use App\Models\CustomerSearchHistory;
use App\Models\PropertyType;
use Illuminate\Support\Facades\Schema;

class CustomerSearchHistoriesPropertyTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    public function customer_search_history()
    {
        $search_history = CustomerSearchHistory::inRandomOrder()->first();
        $this->search_history = $search_history->id;
        return $this->search_history;
    }
    public function property_type()
    {
        $property_type = PropertyType::inRandomOrder()->first();
        $this->property_type = $property_type->id;
        return $this->property_type;
    }

    public function run()
    {
        Schema::disableForeignKeyConstraints();
        CustomerSearchHistoryPropertyType::truncate();
        Schema::enableForeignKeyConstraints();
        $num = 1;
        for ($i = 0; $i <= 50; $i++) {
            $CustomerSearchHistoryPropertyType = new CustomerSearchHistoryPropertyType();
            $CustomerSearchHistoryPropertyType->insert([
                [
                    'id'                    =>  $num++,
                    'customer_histories_id' =>  $this->customer_search_history(),
                    'property_types_id'     =>  $this->property_type(),
                    'is_enabled'            =>  rand(0, 1),
                    'created_at'            =>  Carbon::now()->subMonths(rand(1, 36))->subDays(rand(1, 30)),
                    'updated_at'            =>  Carbon::now(),
                ],
            ]);
        }
    }
}
