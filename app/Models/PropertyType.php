<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyType extends Model
{
    protected $table = 'property_types';
    public $timestamps = true;

    const JUST_LAND = 1;
    const NEW_HOUSE = 2;
    const SECOND_HAND_HOUSE = 3;

    public function customers()
    {
        return $this->belongsToMany(Customer::class, 'customer_property_types', 'property_types_id', 'customers_id')
            ->withPivot('is_enabled')
            ->withTimestamps();
    }

    public function properties()
    {
        return $this->hasMany(Property::class);
    }

    public function search_history_property_types()
    {
        return $this->hasMany(CustomerSearchHistoryPropertyType::class);
    }

    public static function getTypeIDFromName($propertyTypeName)
    {
        $propertyTypeID = null;
        switch ($propertyTypeName) {
            case "新築建売":
            case "新築戸建":
                $propertyTypeID = 2;
                break;
            case "中古住宅":
            case "中古戸建":
                $propertyTypeID = 3;
                break;
        }
        return $propertyTypeID;
    }
}
