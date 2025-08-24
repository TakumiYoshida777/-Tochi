<?php

namespace App\Traits\ModelScopes;
use Illuminate\Database\Eloquent\Builder;
use App\Models\CityFrequency;

// Filter the model location by the frequency range
trait FrequencyModelScopes {

    // Extend the query and filter the location by the provided cities
    private function queryLocation( Builder $query, $cities, $operator = 'and' ){
        $where = getWhereClause( $operator );
        return $query->$where( function( Builder $query ) use( $cities ){
            foreach( $cities as $city ){
                $location = $city->city_search_text;
                $query->orWhere( 'location', 'like', '%'.$location.'%' );
            }
        });
    }

    // Filter location inside the frequency range
    public function scopeWhereFrequency( Builder $query, $frequencyID, $operator = 'and' ){
        $cities = CityFrequency::where( 'scraping_frequency_id', (int) $frequencyID )->get();
        return $this->queryLocation( $query, $cities, $operator );
    }
    public function scopeOrWhereFrequency( Builder $query, $frequencyID ){
        return $query->whereFrequency( $frequencyID, 'or' );
    }

    // Filter location outside of the frequency range
    public function scopeWhereFrequencyNot( Builder $query, $frequencyID, $operator = 'and' ){
        $cities = CityFrequency::where( 'scraping_frequency_id', '<>', (int) $frequencyID )->get();
        return $this->queryLocation( $query, $cities, $operator );
    }
    public function scopeOrWhereFrequencyNot( Builder $query, $frequencyID ){
        return $query->whereFrequencyNot( $frequencyID, 'or' );
    }

    // Filter location by array of frequency value
    public function scopeWhereFrequencyIn( Builder $query, $frequencyIDs = array(), $operator = 'and' ){
        $cities = CityFrequency::whereIn( 'scraping_frequency_id', $frequencyIDs )->get();
        return $this->queryLocation( $query, $cities );
    }
    public function scopeOrWhereFrequencyIn( Builder $query, $frequencyIDs = array()){
        return $query->whereFrequencyIn( $frequencyIDs, 'or' );
    }
}
