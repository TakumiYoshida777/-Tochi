<?php

namespace App\Traits\ModelScopes;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

// Comon model scopes
trait CommonModelScopes {

    //// Like scopes ////

    // Where like scope
    public function scopeWhereLike( Builder $query, $column, $value, $operator = 'and' ){
        $where = getWhereClause( $operator );
        return $query->$where( $column, 'like', '%'.$value.'%' );
    }

    // Or where like scope
    public function scopeOrWhereLike( Builder $query, $column, $value ){
        return $query->whereLike( $column, $value, 'or' );
    }

    //// Empty scopes ////

    // Scope where attribute is empty or null
    public function scopeWhereEmpty( Builder $query, $column, $operator = 'and' ){
        $where = getWhereClause( $operator );
        return $query->$where( function( Builder $query ) use( $column ){
            $query->whereNull( $column )->orWhere( $column, '' );
        });
    }
    public function scopeOrWhereEmpty( Builder $query, $column ){
        return $query->whereEmpty( $column, 'or' );
    }

    // Scope where attribute is NOT empty and NOT null
    public function scopeWhereNotEmpty( Builder $query, $column, $operator = 'and' ){
        $where = getWhereClause( $operator );
        return $query->$where( function( Builder $query ) use( $column ){
            $query->whereNotNull( $column )->where( $column, '<>', '' );
        });
    }
    public function scopeOrWhereNotEmpty( Builder $query, $column ){
        return $query->whereNotEmpty( $column, 'or' );
    }

    //// None - Empty or Zero scopes ////

    // Scope where attribute is none (empty, null or zero)
    public function scopeWhereNone( Builder $query, $column, $operator = 'and' ){
        $where = getWhereClause( $operator );
        return $query->$where( function( Builder $query ) use( $column ){
            $query->whereNull( $column )->orWhere( $column, '' )->orWhere( $column, 0 );
        });
    }
    public function scopeOrWhereNone( Builder $query, $column ){
        return $query->whereNone( $column, 'or' );
    }

    // Scope where attribute is NOT none (empty, null or zero)
    public function scopeWhereNotNone( Builder $query, $column, $operator = 'and' ){
        $where = getWhereClause( $operator );
        return $query->$where( function( Builder $query ) use( $column ){
            $query->whereNotNull( $column )->where( $column, '<>', '' )->where( $column, '<>', 0 );
        });
    }
    public function scopeOrWhereNotNone( Builder $query, $column ){
        return $query->whereNotNone( $column, 'or' );
    }

    //// Time scopes ////

    // Scope records within the last given hour
    public function scopeWithinLastHours( Builder $query, $lastHours, $timestamps = ['updated_at', 'created_at'], $operator = 'and' ){
        $where = getWhereClause( $operator );

        $now = Carbon::now(); // Right now
        $lastHours = $now->subHours( $lastHours ); // Last given hours from now

        // Turn to array if single timestamp is supplied
        if( is_string( $timestamps )) $timestamps = [ $timestamps ];

        // Return the scoped query
        return $query->$where( function( Builder $query ) use( $lastHours, $timestamps ){
            foreach( $timestamps as $timestamp ){
                $query->orWhere( $timestamp, '>=', $lastHours );
            }
        });
    }
    public function scopeOrWithinLastHours( Builder $query, $lastHours, $timestamps ){
        return $query->whereWithinLastHours( $lastHours, $timestamps, 'or' );
    }

    // Scope records within the last given hour
    public function scopeWithinLastDays( Builder $query, $lastDays, $timestamps = ['updated_at', 'created_at'],$operator = 'and' ){
        $where = getWhereClause( $operator );

        $now = Carbon::now(); // Right now
        $lastDays = $now->subDays( $lastDays ); // Last given days from now

        // Turn to array if single timestamp is supplied
        if( is_string( $timestamps )) $timestamps = [ $timestamps ];

        // Return the scoped query
        return $query->$where( function( Builder $query ) use( $lastDays, $timestamps ){
            foreach( $timestamps as $timestamp ){
                $query->orWhere( $timestamp, '>=', $lastDays );
            }
        });
    }
    public function scopeOrWithinLastDays( Builder $query, $lastDays, $timestamps ){
        return $query->whereWithinLastDays( $lastDays, $timestamps, 'or' );
    }

    // Scope records with property ID (If the table has one)
    public function scopeWhereProperty( Builder $query, $propertyID ){

        // Get the table-name and schema of the current model
        $table = $this->getTable();
        $schema = $this->getConnection()->getSchemaBuilder();

        // Initial null value
        // Process only when this is not null
        $propertyIDName = null;

        // Due to foreign key naming inconsistencies,
        // We have to find out if the column either has properties_id or property_id
        if( $schema->hasColumn( $table, 'property_id' )) $propertyIDName = 'property_id';
        else if( $schema->hasColumn( $table, 'properties_id' )) $propertyIDName = 'properties_id';

        // If the current model has the property ID column
        if( $propertyIDName ){
            return $query->where( $propertyIDName, $propertyID );
        }

        // Otheriwse just return the original query
        return $query;
    }
}
