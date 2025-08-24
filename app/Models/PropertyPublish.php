<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

use App\Traits\ModelScopes\CommonModelScopes;
use App\Traits\ModelScopes\PublishModelScopes;

class PropertyPublish extends Model {

    use CommonModelScopes;
    use PublishModelScopes;

    protected $table = 'property_publish';
    public $timestamps = true;

    const PROPERTY_ID = 'properties_id';

    protected $fillable = [
        'properties_id',
        'publication_destination',
        'url',
        'property_number'
	];

    public function property(){
		return $this->belongsTo( Property::class, self::PROPERTY_ID );
	}

    public function scopePropertyId( $query, $id ){
        return $query->where( self::PROPERTY_ID, $id );
    }

    public function setPropertyIdAttribute($value){
        $this->attributes[self::PROPERTY_ID] = $value;
    }
}
