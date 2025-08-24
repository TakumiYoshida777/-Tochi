<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class LpPropertyPublish extends Model {

    protected $table = 'lp_property_publish';
    public $timestamps = true;

    const PROPERTY_ID = 'lp_properties_id';

    protected $fillable = [
        'lp_properties_id',
        'publication_destination',
        'url',
        'property_number'
	];

    public function property(){
		return $this->belongsTo( LpProperty::class, self::PROPERTY_ID );
	}

    public function scopePropertyId( $query, $id ){
        return $query->where( self::PROPERTY_ID, $id );
    }

    public function setPropertyIdAttribute( $value ){
        $this->attributes[self::PROPERTY_ID] = $value;
    }
}
