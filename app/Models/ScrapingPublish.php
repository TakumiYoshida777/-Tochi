<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\ModelScopes\CommonModelScopes;
use App\Traits\ModelScopes\PublishModelScopes;

class ScrapingPublish extends Model
{
    // Scraping-publish table uses soft-deletes
    use SoftDeletes;
    use CommonModelScopes;
    use PublishModelScopes;

    protected $table = 'scraping_publish';
    public $timestamps = true;

    const SCRAPING_ID = 'scraping_id';

    protected $fillable = [
        'scraping_id',
        'publication_destination',
        'url',
        'day_of_week',
        'property_number'
	];

    public function scraping(){
		return $this->belongsTo( Scraping::class, self::SCRAPING_ID );
	}

    public function scopeScrapingId( $query,$id ){
        return $query->where( self::SCRAPING_ID, $id );
    }

    public function setScrapingIdAttribute( $value ){
        $this->attributes[self::SCRAPING_ID] = $value;
    }
}
