<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Config;

class PropertyReportThanks extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user)
    {
        //note, actually the request->all() is passed into this method
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail.property_report_thanks')
                    ->from('info@tochi-s.net')
                    ->subject('【トチサーチ】物件のご報告ありがとうございました。')
                    ->bcc(app()->isLocal() ? ["kyglhbzvbqvwcetojc@nvhrw.com","gyxuefjuvuieououkt@bvhrk.com"] : ["saito@siik.co.jp","iwansajah10@gmail.com"])
                    ->to($this->user['email']) // send to inputted email in production
                    ->with(['user' => $this->user]);
    }
}
