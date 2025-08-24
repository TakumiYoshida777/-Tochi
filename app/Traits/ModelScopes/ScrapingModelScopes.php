<?php

namespace App\Traits\ModelScopes;
use Illuminate\Database\Eloquent\Builder;

// Scopes for Scraping and LpScraping models
trait ScrapingModelScopes {

    //// Publisher scopes ////

    // Scope scrapings by the publisher name
    public function scopeWherePublisher( Builder $query, $publisherName, $operator = 'and' ){
        $whereHas = getWhereClause( $operator, 'whereHas' );
        return $query->$whereHas( 'publishes', function( Builder $query ) use( $publisherName ){
            $query->where( 'publication_destination', $publisherName );
        });
    }
    public function scopeOrWherePublisher( Builder $query, $publisherName ){
        return $query->wherePublisher( $publisherName, 'or' );
    }

    // Scope scrapings and exclude the publisher name
    public function scopeWherePublisherNot( Builder $query, $publisherName, $operator = 'and' ){
        $whereHas = getWhereClause( $operator, 'whereHas' );
        return $query->$whereHas( 'publishes', function( Builder $query ) use( $publisherName ){
            $query->where( 'publication_destination', '<>', $publisherName );
        });
    }
    public function scopeOrWherePublisherNot( Builder $query, $publisherName ){
        return $query->wherePublisherNot( $publisherName, 'or' );
    }

    // Scope scrapings by a list of publisher names
    public function scopeWherePublisherIn( Builder $query, $publisherNames = [], $operator = 'and' ){
        $whereHas = getWhereClause( $operator, 'whereHas' );
        return $query->$whereHas( 'publishes', function( Builder $query ) use( $publisherNames ){
            $query->whereIn( 'publication_destination', $publisherNames );
        });
    }
    public function scopeOrWherePublisherIn( Builder $query, $publisherNames = []){
        return $query->wherePublisherIn( $publisherNames, 'or' );
    }

    // Scope scrapings by the publisher name and exclude those that has other publishers
    public function scopeWherePublisherOnly( Builder $query, $publisherName, $operator = 'and' ){
        $where = getWhereClause( $operator );
        return $query->$where( function( Builder $query ) use( $publisherName ){

            // Filter by the publisher name
            $query->wherePublisher( $publisherName );

            // Exclude property that has other publishers
            $query->whereDoesntHave( 'publishes', function( Builder $query ) use( $publisherName ){
                $query->where( 'publication_destination', '<>', $publisherName );
            });

        });
    }
    public function scopeOrWherePublisherOnly( Builder $query, $publisherName ){
        return $query->wherePublisherOnly( $publisherName, 'or' );
    }

    //// Scraping property-type scopes ////
    //// The field is "house_type" in scrapings table ////

    // Scope scrapings by the property-type
    public function scopeWhereType( Builder $query, $propertyType, $operator = 'and' ){
        $where = getWhereClause( $operator );

        // The field name
        $houseType = 'house_type';

        // Get the house type string
        $type = $propertyType;
        if( is_string( $type )) $type = trim( strtolower( $type ));

        // Return the scoped query
        return $query->$where( function( Builder $query ) use( $type, $houseType ){

            // Land type
            if( 'land' == $type ){
                $query->whereNull( $houseType )->orWhere( $houseType, '' );
            }

            // New or Old house
            else $query->where( $houseType, $type );

        });
    }
    public function scopeOrWhereType( Builder $query, $propertyType ){
        $query->whereType( $propertyType, 'or' );
    }

    // Scope scrapings and exclude the given property-type
    public function scopeWhereTypeNot( Builder $query, $propertyType, $operator = 'and' ){
        $where = getWhereClause( $operator );

        // The field name
        $houseType = 'house_type';

        // Get the house type string
        $type = $propertyType;
        if( is_string( $type )) $type = trim( strtolower( $type ));

        // Return the scoped query
        return $query->$where( function( Builder $query ) use( $type, $houseType ){

            // Land type
            if( 'land' == $type ){
                $query->whereNotNull( $houseType )->where( $houseType, '<>', '' );
            }

            // New or Old house
            else $query->where( $houseType, '<>', $type );

        });
    }
    public function scopeOrWhereTypeNot( Builder $query, $propertyType ){
        $query->whereTypeNot( $propertyType, 'or' );
    }

    //// Location scopes ////

    // Scope scrapings that has location value
    public function scopeWhereHasLocation( Builder $query ){
        return $query->whereNotEmpty('location');
    }
    public function scopeOrWhereHasLocation( Builder $query ){
        return $query->orWhereNotEmpty('location');
    }

}
