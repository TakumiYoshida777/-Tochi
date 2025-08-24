<?php

use Illuminate\Support\Facades\Storage;

/**
 * Print data as JSON File
 * Default location is: public/debug/
 **/
if( !function_exists( 'printAsJSON' )){
    function printAsJSON( $data, $filename = null, $exit = false ){

        $isDebugEnabled = config('scraping.json_debug');
        if( $isDebugEnabled ){

            // If filename not supplied, generate one
            if( !$filename ) $filename = time().'.json';

            // The target and JSON output
            $disk = 'public';
            $path = 'debug/scraping';
            $target = "{$path}/{$filename}";
            $output = json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );

            // Create the file
            Storage::disk( $disk )->put( $target, $output );

            // If exit stop the execution
            if( $exit ) exit();

        }
    }
}

/**
 * Get the Eloquent query string with all the values bound
 **/
if( !function_exists( 'getBoundQueryString' )){
    function getBoundQueryString( $query ){
        return vsprintf(
            str_replace( '?', '%s', $query->toSql()),
            collect( $query->getBindings())->map( function($binding ){
                $binding = addslashes( $binding );
                return is_numeric( $binding ) ? $binding : "'{$binding}'";
            }
        )->toArray());
    }
}

if( !function_exists( 'getWhereClause' )){
    function getWhereClause( $operator = 'and', $where = 'where' ){
        $orWhere = 'or'.ucfirst( trim( $where ));
        $operator = trim( strtolower( $operator ));
        return 'or' === $operator ? $orWhere : $where;
    }
}
