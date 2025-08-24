<?php

return [
    // grune config
    'grune_api_key'                      => env('CHATWORK_API_KEY', null),
    'message_site_layout_is_changed'     => "Broken scraped data found. Layout may have been changed on the publisher site. Check the log file for more detail.",
    'message_site_dataformat_is_changed' => "正常にスクレイピングデータの保存が出来ませんでした。公開元のサイトのデータ形式が変わった可能性があります。例: 5,000万円 →　5000万円",
    // 'grune_room_id'       => env('GRUNE_ROOM_ID', null),
    // 'grune_to_account_id' => env('GRUNE_TO_ACCOUNT_ID', null),

    // Chatwork room ID for logging
    // Group id '204191276' : "G-RealEstateSearch" group
    // Group id '251066234' : "G-RealEstateSearch-AutoPost" group (Default ID)
    'room_id' => env( 'CHATWORK_ROOM_ID', 251066234 ),
];
