<?php

// Get an parse array with comma separated ENV values
if( !function_exists( 'arrayEnv' )){
    function arrayEnv( $name ){

        // Get the raw value
        $rawValue = env( $name ) ?? [];

        // If undefined return an empty array
        if( empty( $rawValue ) ) return [];

        // Otherwise parse and return the values
        return array_map( 'trim', explode( ',', $rawValue ));

    }
}
