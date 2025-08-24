<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\PropertyConvertStatus;

class ScrapingLog extends Model
{
    // Scraping-log table uses soft-deletes
    use SoftDeletes;

    const NEW_REGISTER = 100;
    const UPDATE_PRICE = 210;
    const UPDATE_LAND_AREA = 220;
    const UPDATE_HOUSE_AREA = 221;
    const UPDATE_REINS_TASK_ID = 280;
    const UPDATE_CONSTRUCTED_DATE = 290; // Referenced as "contracted_years" in the table
    const UPDATE_BUILDING_AGE = 291;
    const UPDATE_ZONING_TYPE = 292;
    const UPDATE_PROPERTY_CLASSIFICATION = 293;
    const UPDATE_BUILDING_RATIO = 294;
    const UPDATE_FLOOR_RATIO = 295;
    const UPDATE_BUILDING_CONDITION = 296;
    const NO_UPDATE = 300;
    const FINISH_PUBLISH = 400;
    const PARTLY_PUBLISHED = 410;
    const WRONG_PRICE = 500;
    const WRONG_LAND_AREA = 510;
    const WRONG_LOCATION = 520;

    const SCRAPING_ID = 'scraping_id';

    protected $fillable = [
        'scraping_id',
        'publication_destination',
        'status',
        'is_adapt'
	];

    public function scraping(){
		return $this->belongsTo( Scraping::class, self::SCRAPING_ID );
	}

    public static function convertScrapingLog( $scrapingLogStatus ){
        $status = null;
        switch($scrapingLogStatus){
            case self::WRONG_LOCATION:
                $status = LpPropertyConvertStatus::WRONG_LOCATION;
                break;
            case self::WRONG_PRICE:
                $status = LpPropertyConvertStatus::WRONG_PRICE;
                break;
            case self::WRONG_LAND_AREA:
                $status = LpPropertyConvertStatus::WRONG_LAND_AREA;
                break;
            default :
                $status = LpPropertyConvertStatus::SUCCESSFUL;
        }
        return $status;
    }

    public function setScrapingIdAttribute( $value ){
        $this->attributes[self::SCRAPING_ID] = $value;
    }

}
