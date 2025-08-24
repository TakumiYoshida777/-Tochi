<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Config;

class PropertyReportMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user)
    {
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

        return $this->view('mail.property_report')
                    ->from('info@tochi-s.net')
                    ->subject('【トチサーチ】新しい物件の報告がありました')
                    ->bcc(app()->isLocal() ? ["kyglhbzvbqvwcetojc@nvhrw.com","gyxuefjuvuieououkt@bvhrk.com"] : ["saito@siik.co.jp","iwansajah10@gmail.com"])
                    //->to(array_map('trim', explode(",", config('mail.inquiry_email_to'))))
                    ->to(app()->isLocal() ? ["t.sullivan.grune@gmail.com","t-sullivan@grune.co.jp"] : ['info@tochi-s.net', 'tateru@beyond-ets.com'])
                    ->with(['user' => $this->user]);
    }
}
