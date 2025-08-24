<?php

namespace App\Traits\ModelScopes;
use Illuminate\Database\Eloquent\Builder;

use App\Models\PropertyType;

// Scopes for Property and LpProperty models
trait PropertyModelScopes {

    //// Publisher scopes ////

    // Scope properties by the publisher name
    public function scopeWherePublisher( Builder $query, $publisherName, $operator = 'and' ){
        $whereHas = getWhereClause( $operator, 'whereHas' );
        return $query->$whereHas( 'publishes', function( Builder $query ) use( $publisherName ){
            $query->where( 'publication_destination', $publisherName );
        });
    }
    public function scopeOrWherePublisher( Builder $query, $publisherName ){
        return $query->wherePublisher( $publisherName, 'or' );
    }

    // Scope properties and exclude the publisher name
    public function scopeWherePublisherNot( Builder $query, $publisherName, $operator = 'and' ){
        $whereHas = getWhereClause( $operator, 'whereHas' );
        return $query->$whereHas( 'publishes', function( Builder $query ) use( $publisherName ){
            $query->where( 'publication_destination', '<>', $publisherName );
        });
    }
    public function scopeOrWherePublisherNot( Builder $query, $publisherName ){
        return $query->wherePublisherNot( $publisherName, 'or' );
    }

    // Scope properties by a list of publisher names
    public function scopeWherePublisherIn( Builder $query, $publisherNames = [], $operator = 'and' ){
        $whereHas = getWhereClause( $operator, 'whereHas' );
        return $query->$whereHas( 'publishes', function( Builder $query ) use( $publisherNames ){
            $query->whereIn( 'publication_destination', $publisherNames );
        });
    }
    public function scopeOrWherePublisherIn( Builder $query, $publisherName ){
        return $query->wherePublisherIn( $publisherName, 'or' );
    }

    // Scope properties by the publisher name and exclude those that has other publishers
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

    //// Property type scopes ////

    // Get the property-type ID by passing ID or string
    private function getPropertyTypeID( $propertyType ){

        // Default null
        $propertyTypeID = null;

        // If the given type is a numeric string
        if( is_numeric( $propertyType )) $propertyTypeID = (int) $propertyType;

        // If the given type is a normal string
        else if( is_string( $propertyType )){
            $propertyType = trim( strtolower( $propertyType ));
            switch( $propertyType ){
                case 'new':
                    $propertyTypeID = PropertyType::NEW_HOUSE;
                    break;
                case 'old':
                    $propertyTypeID = PropertyType::SECOND_HAND_HOUSE;
                    break;
                default:
                    $propertyTypeID = PropertyType::JUST_LAND;
                    break;
            }
        }

        // Make sure the ID is in the list
        $IDs = [ PropertyType::JUST_LAND, PropertyType::NEW_HOUSE, PropertyType::SECOND_HAND_HOUSE ];
        if( in_array( $propertyTypeID, $IDs )) return $propertyTypeID;

        // Otherwise return null
        return $propertyTypeID;
    }

    // Scope properties by the property-type
    public function scopeWhereType( Builder $query, $propertyType, $operator = 'and' ){
        $whereHas = getWhereClause( $operator, 'whereHas' );

        // Get the property-type ID
        $typeID = $this->getPropertyTypeID( $propertyType );

        // Return the scoped query
        return $query->$whereHas( 'type', function( Builder $query ) use( $typeID ){
            $query->where( 'id', $typeID );
        });
    }
    public function scopeOrWhereType( Builder $query, $propertyType ){
        return $query->whereType( $propertyType, 'or' );
    }

    // Scope properties and exclude the given property-type
    public function scopeWhereTypeNot( Builder $query, $propertyType, $operator = 'and' ){
        $whereHas = getWhereClause( $operator, 'whereHas' );

        // Get the property-type ID
        $typeID = $this->getPropertyTypeID( $propertyType );

        // Return the scoped query
        return $query->$whereHas( 'type', function( Builder $query ) use( $typeID ){
            $query->where( 'id', '<>', $typeID );
        });
    }
    public function scopeOrWhereTypeNot( Builder $query, $propertyType ){
        return $query->whereTypeNot( $propertyType, 'or' );
    }

    //// Location scopes ////

    // Scope properties that has both property location and scraping location value
    public function scopeWhereHasLocation( Builder $query, $operator = 'and' ){
        $where = getWhereClause( $operator );
        return $query->$where( function( Builder $query ){

            // Where property location is not empty
            $query->whereNotEmpty( 'location' );

            // Where scraping location is not empty
            $query->whereHas( 'scraping', function( Builder $scraping ){
                $scraping->whereNotEmpty( 'location' );
            });

        });
    }
    public function scopeOrWhereHasLocation( Builder $query ){
        return $query->whereHasLocation( 'or' );
    }

}
