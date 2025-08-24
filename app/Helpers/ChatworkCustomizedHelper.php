<?php

use App\Lib\ChatworkCustomized;
use Carbon\Carbon;

/**
 * Send meessage via chatwork.
 * It is used from controller if layout of publisher site is brokend and data format is changed.
 */
if( !function_exists( 'sendMessageViaChatworkCustomID' )){
    function sendMessageViaChatworkCustomID( $roomID, $messageContent ){
        $chatwork = new ChatworkCustomized();
        $chatwork->sendMessage( $roomID, $messageContent );
    }
}

/**
 * $message: [required]
 * $error: [optional] Take over error object if you get it in try-catch.
 */
if( !function_exists( 'sendMessageOfErrorReport' )){
    function sendMessageOfErrorReport( $message, $error = null ){

        // The Chatwork room ID
        $roomID = config('chatwork.room_id'); 

        if (is_string($error)){
            $error_message = "[AUTO POST] ". $message . " Error: " . $error;
        } else if ($error) {
            $error_message = "[AUTO POST: stacktrace is on laravel-log] ". $message . " Error: " . $error->getMessage();
            Log::error( $error->getTraceAsString() );
        } else {
            $error_message = "[AUTO POST] ". $message;
        }
        Log::info(Carbon::now() . " - " . $error_message);
        sendMessageViaChatworkCustomID( $roomID, $error_message );
    }
}
    // ----------------------------------------------------------------------
