<?php

namespace App\Traits\ModelScopes;
use Illuminate\Database\Eloquent\Builder;

// Scopes for Scraping and Property Publish models
trait PublishModelScopes {

    //// Publish scopes ////

    // Scope publishes by the publisher name
    public function scopeWherePublisher( Builder $query, $publisherName, $operator = 'and' ){
        $where = getWhereClause( $operator );
        return $query->$where( 'publication_destination', $publisherName );
    }
    public function scopeOrWherePublisher( Builder $query, $publisherName ){
        return $query->wherePublisher( $publisherName, 'or' );
    }

    // Scope publishes and exclude the publisher name
    public function scopeWherePublisherNot( Builder $query, $publisherName, $operator = 'and' ){
        $where = getWhereClause( $operator );
        return $query->$where( 'publication_destination', '<>', $publisherName );
    }
    public function scopeOrWherePublisherNot( Builder $query, $publisherName ){
        return $query->wherePublisherNot( $publisherName, 'or' );
    }

    // Scope publishes by a list of publisher names
    public function scopeWherePublisherIn( Builder $query, $publisherNames = [], $operator = 'and' ){
        $whereIn = getWhereClause( $operator, 'whereIn' );
        return $query->$whereIn( 'publication_destination', $publisherNames );
    }
    public function scopeOrWherePublisherIn( Builder $query, $publisherNames = []){
        return $query->wherePublisherIn( $publisherNames, 'or' );
    }

}
