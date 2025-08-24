<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Traits\ModelScopes\PublishModelScopes;

class LpScrapingPublish extends Model
{
    use PublishModelScopes;

    protected $table = 'lp_scraping_publish';
    public $timestamps = true;

    const SCRAPING_ID = 'lp_scraping_id';

    protected $fillable = [
        'lp_scraping_id',
        'publication_destination',
        'url',
        'property_number',
        'day_of_week'
	];

    public function scraping(){
		return $this->belongsTo( LpScraping::class, self::SCRAPING_ID );
	}

    public function scopeScrapingId($query,$id){
        return $query->where( self::SCRAPING_ID, $id);
    }

    public function setScrapingIdAttribute( $value ){
        $this->attributes[self::SCRAPING_ID] = $value;
    }
}
