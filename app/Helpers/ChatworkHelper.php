<?php

use App\Lib\ChatworkCustomized;
use App\Lib\Chatwork;

/**
 * Send meessage via chatwork.
 * It is used from controller if layout of publisher site is brokend and data format is changed.
 */
if( !function_exists( 'sendMessageViaChatwork' )){
    function sendMessageViaChatwork( $message ){
        $roomID = config('chatwork.room_id'); 
        $chatwork = new ChatworkCustomized();
        $chatwork->sendMessage( $roomID, "[AUTO POST] ".$message );
    }
}

if( !function_exists( 'sendMessageViaChatworkScrapingReport' )){
    function sendMessageViaChatworkScrapingReport( $publisherName, $messageContent ){
        $roomID = config('chatwork.room_id');
        $chatwork = new ChatworkCustomized();
        $chatwork->sendMessage( $roomID, "[AUTO POST] "."サイト名 : " . $publisherName . ' ' . $messageContent );
    }
}

// Send grouped messages to Chatwork
if( !function_exists( 'sendMessageViaChatworkScrapingGroup' )){
    function sendMessageViaChatworkScrapingGroup( $publisherName, $messages = array()){
        $roomID = config('chatwork.room_id'); 
        $chatwork = new ChatworkCustomized();

        $content = '';
        $prefix = "[AUTO POST] サイト名 : " .$publisherName. ' ';

        // Build the message content
        foreach( $messages as $message ){
            $content .= $prefix . $message . PHP_EOL;
        }

        // Send the message
        $chatwork->sendMessage( $roomID, $content );
    }
}

if( !function_exists( 'sendChatworkSeparator' )){
    function sendChatworkSeparator( $level = 1 ){
        $roomID = config('chatwork.room_id'); 
        $chatwork = new ChatworkCustomized();
        
        $separator = '-----------------------------------------------------------------------------------------------------------';
        if( 2 === $level ) $separator = '----------------------------------------------------------------------------------------';
        if( 3 === $level )                    $separator = '---------------------------------------------------------------------';

        $chatwork->sendMessage( $roomID, "[AUTO POST] ".$separator );
    }
}

if( !function_exists( 'sendChatworkNewLine' )){
    function sendChatworkNewLine( $lines = 1 ){
        $roomID = config('chatwork.room_id'); 
        $chatwork = new ChatworkCustomized();

        foreach( range( 1, $lines ) as $line ){
            $chatwork->sendMessage( $roomID, "[AUTO POST]" );
        }
    }
}
