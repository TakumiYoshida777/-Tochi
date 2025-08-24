<?php

return [

    // This will enable all the JSON debugging in the scraping process
    'json_debug' => env( 'SCRAPING_JSON_DEBUG', false ),

    // List of the Octoparse publishers
    'publishers' => [
        [
            'id' => 'SUUMO',
            'name' => 'SUUMO',
            'handler' => 'App\Console\Scraping\DataRow\SuumoDataRow'
        ],
        [
            'id' => 'ATHOME',
            'name' => 'atHome',
            'handler' => 'App\Console\Scraping\DataRow\AtHomeDataRow'
        ],
        [
            'id' => 'REINS',
            'name' => 'REINS',
            'handler' => 'App\Console\Scraping\DataRow\ReinsDataRow'
        ],
        [
            'id' => 'LP_REINS',
            'name' => 'REINS',
            'handler' => 'App\Console\Scraping\DataRow\LpReinsDataRow'
        ]
    ],

    // The local scraping group suffix
    'local_group_suffix' => 'TESTING',

    // Reins frequency schedule
    // https://docs.google.com/spreadsheets/d/1Cxbwdi7Wm2rhatMixlHJ715zz5UdThxwZWdld9pG0xw/edit#gid=1284252986
    'reins_schedule' => [
        'monday'    => [1, 2, 3],
        'tuesday'   => [4, 5, 6],
        'wednesday' => [7, 8, 9],
        'thursday'  => [10, 11, 12],
        'friday'    => [13, 14, 15],
    ],
    'to_dev_team' => env( 'TO_DEV_TEAM', null ),
    'grune_kaibi_chat' => env('GRUNE_KAIBI_CHAT', '204191276'),
];
