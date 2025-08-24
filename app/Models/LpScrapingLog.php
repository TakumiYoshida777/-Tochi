<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LpScrapingLog extends Model {

    const NEW_REGISTER = 100;
    const UPDATE_PRICE = 210;
    const UPDATE_LAND_AREA = 220;
    const UPDATE_HOUSE_AREA = 221;
    const UPDATE_REINS_TASK_ID = 280;
    const UPDATE_CONSTRUCTED_DATE = 290; // Referenced as "contracted_years" in the table
    const UPDATE_BUILDING_AGE = 291;
    const NO_UPDATE = 300;
    const FINISH_PUBLISH = 400;
    const PARTLY_PUBLISHED = 410;
    const WRONG_PRICE = 500;
    const WRONG_LAND_AREA = 510;
    const WRONG_LOCATION = 520;

    const SCRAPING_ID = 'lp_scrapings_id';

    protected $fillable = [
        'lp_scrapings_id',
        'status',
        'is_adapt'
    ];

    public function scraping(){
        return $this->belongsTo( LpScraping::class, self::SCRAPING_ID );
    }

    public static function convertScrapingLog( $scrapingLogStatus ){
        $status = null;
        switch ($scrapingLogStatus) {
            case self::WRONG_LOCATION:
                $status = PropertyConvertStatus::WRONG_LOCATION;
                break;
            case self::WRONG_PRICE:
                $status = PropertyConvertStatus::WRONG_PRICE;
                break;
            case self::WRONG_LAND_AREA:
                $status = PropertyConvertStatus::WRONG_LAND_AREA;
                break;
            default :
                $status = PropertyConvertStatus::SUCCESSFUL;
        }
        return $status;
    }

    public function setScrapingIdAttribute( $value ){
        $this->attributes[self::SCRAPING_ID] = $value;
    }
}
