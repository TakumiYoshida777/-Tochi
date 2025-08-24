<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPropertyType extends Model
{
    protected $table = 'customer_property_types';

    protected $casts = [
        'id' => 'int',
        'customers_id' => 'int',
        'is_enabled' => 'bool',        
        'property_types_id' => 'int',    
    ];

    protected $fillable = [
        'customers_id',
        'property_types_id',
        'is_enabled',        
    ];

    public function customer()
	{
		return $this->belongsTo(Customer::class, 'customers_id');
	}
    
    public function property_type()
	{
		return $this->belongsTo(PropertyType::class, 'property_types_id');
	}	
}
