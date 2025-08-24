<?php

use App\Models\Customer;
use Carbon\Carbon;
use App\Models\CustomerSearchHistory;
use Illuminate\Database\Seeder;

use App\Models\ListConsiderAmount;
use App\Models\ListLandArea;
use Illuminate\Support\Facades\Schema;

class CustomerSearchHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    private $min = 0;
    private $max = 0;
    private $min_land = 0;
    private $max_land = 0;

    public function min_price()
    {
        $min_price = ListConsiderAmount::inRandomOrder()->first();
        $this->min = $min_price->value;
        return $this->min;
    }

    public function max_price($min_price)
    {
        $max_price = ListConsiderAmount::where('value', '>=', $min_price)->inRandomOrder()->first();
        $this->max = $max_price->value;
        return $this->max;
    }

    public function min_land()
    {
        $min_land = ListLandArea::inRandomOrder()->first();
        $this->min_land = $min_land->value;
        return $this->min_land;
    }

    public function max_land($min_lands)
    {
        $max_land = ListLandArea::where('value', '>=', $min_lands)->inRandomOrder()->first();
        $this->max_land = $max_land->value;
        return $this->max_land;
    }

    public function run()
    {
        // All delete.
        Schema::disableForeignKeyConstraints();
        CustomerSearchHistory::truncate();
        Schema::enableForeignKeyConstraints();
        $faker = Faker\Factory::create();
        $num = 1;
        for ($i = 0; $i <= 50; $i++) {
            $CustomerSearchHistory = new CustomerSearchHistory();
            $CustomerSearchHistory->insert([
                [
                    'id'                    =>  $num++,
                    'customers_id'          => Customer::select('id')->inRandomOrder()->first()->id,
                    'location'              => $faker->address,
                    'minimum_price'         => $this->min_price(),
                    'maximum_price'         => $this->max_price($this->min),
                    'minimum_land_area'     => $this->min_land(),
                    'maximum_land_area'     => $this->max_land($this->min_land),
                    'house_price_minimum'   => $this->min_land(),
                    'house_price_maximum'   => $this->max_land($this->min_land),
                    'house_surface_area_minimum'    => $this->min_land(),
                    'house_surface_area_maximum'    => $this->max_land($this->min_land),
                    'created_at'            =>  Carbon::now()->subMonths(rand(1, 36))->subDays(rand(1, 30)),
                    'updated_at'            =>  Carbon::now(),
                ],
            ]);
        }
    }
}
