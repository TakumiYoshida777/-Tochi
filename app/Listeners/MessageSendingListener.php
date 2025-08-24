<?php

namespace App\Listeners;
use Illuminate\Mail\Events\MessageSending;

class MessageSendingListener {

    // Handle the event
    public function handle( MessageSending $event ){

        // Get the global Bcc list
        $globalBcc = config('mail.global_bcc') ?? [];

        // Add the Bcc list to the message
        if( !empty( $globalBcc )){
            foreach( $globalBcc as $bcc ){
                $event->message->addBcc( $bcc );
            }
        }

    }
}
