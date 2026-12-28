<?php

namespace App\Listeners;

use App\Events\QuoteCreatedEvent;
use App\Mail\MailQuoteCreated;
use App\Models\SourcingQuote;
use App\Traits\PushNotificationTrait;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class QuoteCreatedListener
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
    public function handle(QuoteCreatedEvent $event): void
    {
        $quotation = SourcingQuote::find($event->quoteId);
        Mail::to($event->email)
            ->send(new MailQuoteCreated($quotation));
    }
}
