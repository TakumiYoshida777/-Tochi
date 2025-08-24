<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\PropertyType;
use Faker\Generator as Faker;

$factory->define(PropertyType::class, function (Faker $faker) {
    return [
        //
    ];
});

// --------------------------------------------------------------------------
// CustomerContactUs initial state
// --------------------------------------------------------------------------
$factory->state( PropertyType::class, 'init', function(){
    $data = new \stdClass;
    // ----------------------------------------------------------------------

    // ----------------------------------------------------------------------
    $data->id = null;
    $data->label = null;

    // ----------------------------------------------------------------------
    return (array) $data;
    // ----------------------------------------------------------------------
});
// --------------------------------------------------------------------------
