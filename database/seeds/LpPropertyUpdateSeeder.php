<?php

use App\Models\LpProperty;
use App\Models\LpPropertyCotegory;
use App\Models\PropertyType;
use Illuminate\Database\Seeder;

class LpPropertyUpdateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $lpProperty = LpProperty::all();
        foreach ($lpProperty as $key => $value) {
            if ($value->lp_property_category_id == LpPropertyCotegory::NEW_HOUSE) {
                $value->property_type_id = PropertyType::NEW_HOUSE;
                $value->save();
            }
            if ($value->lp_property_category_id == LpPropertyCotegory::SECOND_HAND) {
                $value->property_type_id = PropertyType::SECOND_HAND_HOUSE;
                $value->save();
            }
        }
    }
}
