<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HouseLayout extends Model
{
    protected $table = 'house_layouts';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'label',
    ];

    public function properties(){
        return $this->hasMany(Property::class);
    }
}
