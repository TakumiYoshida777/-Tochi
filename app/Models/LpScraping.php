<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Traits\ModelScopes\CommonModelScopes;
use App\Traits\ModelScopes\FrequencyModelScopes;
use App\Traits\ModelScopes\ScrapingModelScopes;

class LpScraping extends Model {

    // Add the model scope traits
    use CommonModelScopes;
    use FrequencyModelScopes;
    use ScrapingModelScopes;

    protected $table = 'lp_scrapings';
    public $timestamps = true;

    protected $casts = [
        'minimum_land_area' => 'float',
        'maximum_land_area' => 'float',
        'minimum_price' => 'int',
        'maximum_price' => 'int'
    ];
    protected $fillable = [
        'minimum_price',
        'maximum_price',
        'minimum_land_area',
        'maximum_land_area',
        'building_area',
        'building_age',
        'location',
        'house_layout',
        'house_type',
        'property_no',
        'connecting_road',
        'contracted_years',
        'lp_property_category_id',
        'house_surface_area_minimum',
        'house_surface_area_maximum',
        'date_built',
    ];

    public function property(){
        return $this->hasOne( LpProperty::class, LpProperty::SCRAPING_ID );
    }

    public function scraping_log(){
        return $this->hasMany( LpScrapingLog::class, LpScrapingLog::SCRAPING_ID );
    }

    public function logs(){
        return $this->hasMany( LpScrapingLog::class, LpScrapingLog::SCRAPING_ID );
    }

    public function scraping_publish(){
        return $this->hasMany( LpScrapingPublish::class, LpScrapingPublish::SCRAPING_ID );
    }

    public function publishes(){
        return $this->hasMany( LpScrapingPublish::class, LpScrapingPublish::SCRAPING_ID );
    }
}
