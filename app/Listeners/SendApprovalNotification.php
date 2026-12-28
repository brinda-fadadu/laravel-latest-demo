<?php

namespace App\Listeners;

use App\Events\RFQApproved;
use App\Mail\RFQApproved as MailRFQApproved;
use App\Traits\PushNotificationTrait;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendApprovalNotification
{
    use PushNotificationTrait;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(RFQApproved $event): void
    {
        $quotation = $event->quotation;

        Mail::to($quotation->seller->email)
            ->send(new MailRFQApproved($quotation->rfq));
        
        $this->sendRFQApprovalNotification($quotation);

    }
}
