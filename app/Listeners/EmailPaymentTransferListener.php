<?php

namespace App\Listeners;

use App\Events\EmailPaymentTransferEvent;
use App\Mail\Remittance;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class EmailPaymentTransferListener
{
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
    public function handle(EmailPaymentTransferEvent $event): void
    {
        Mail::to($event->email)->send(new Remittance);
    }
}
