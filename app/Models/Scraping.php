<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\ModelScopes\CommonModelScopes;
use App\Traits\ModelScopes\FrequencyModelScopes;
use App\Traits\ModelScopes\ScrapingModelScopes;

class Scraping extends Model
{
    // Scraping table uses soft-deletes
    use SoftDeletes;

    // Add the model scope traits
    use CommonModelScopes;
    use FrequencyModelScopes;
    use ScrapingModelScopes;

    protected $table = 'scrapings';
    public $timestamps = true;

    protected $dates = [
        'date_built',
    ];

    protected $fillable = [
        'minimum_price',
        'maximum_price',
        'minimum_land_area',
        'maximum_land_area',
        'location',
        'traffic',
        'property_no', // "property_no" is abolished!! please refer "scraping_publish.property_number"
        'town_id',
        'house_type',
        'house_surface_area_minimum',
        'house_surface_area_maximum',
        'house_layout',
        'date_built',
        'reins_task_id',
        'zoning_types_id',
        'property_classifications_id',
        'building_land_ratio',
        'floor_land_ratio',
        'building_conditions'
    ];

    protected $casts = [
        'minimum_land_area' => 'float',
        'maximum_land_area' => 'float',
        'minimum_price' => 'int',
        'maximum_price' => 'int',
        'house_surface_area_minimum' => 'float',
        'house_surface_area_maximum' => 'float',
    ];


    public function property(){
        return $this->hasOne( Property::class, Property::SCRAPING_ID );
    }

    public function withTrashedProperty(){
        return $this->hasOne( Property::class, Property::SCRAPING_ID )->withTrashed();
    }

    public function scraping_log(){
        return $this->hasMany( ScrapingLog::class, ScrapingLog::SCRAPING_ID );
    }

    public function logs(){
        return $this->hasMany( ScrapingLog::class, ScrapingLog::SCRAPING_ID  );
    }

    public function scraping_publish(){
        return $this->hasMany( ScrapingPublish::class, ScrapingPublish::SCRAPING_ID );
    }

    public function scraping_publish_property_outdate(){
        return $this->hasOne( ScrapingPublish::class, ScrapingPublish::SCRAPING_ID )->where('publication_destination', 'REINS')->orderBy('updated_at','desc');
    }

    public function publishes(){
        return $this->hasMany( ScrapingPublish::class, ScrapingPublish::SCRAPING_ID );
    }

    public function scraping_land_status()
    {
        return $this->belongsTo(ScrapingLandStatus::class, 'scraping_id');
    }

    public function zone_type()
    {
        return $this->belongsTo( ZoningType::class, 'zoning_types_id');
    }

    public function property_classification()
    {
        return $this->belongsTo( PropertyClassification::class, 'property_classifications_id');
    }
}
