<?php

namespace App\Console\Commands;

use App\Mail\InvoiceReminder;
use App\Models\Seller;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class EmailInvoiceToVendor extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seller:email-invoice';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected const STRIPE_MINIMUM_PAYMENT = .50;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to email invoices to vendors...');

        $sellers = Seller::approved()
            ->whereHas('cards', fn($query) => $query->default())
            ->withWhereHas('expenses', fn($query) => $query->unsettledPayment())
            ->get();

        foreach ($sellers as $seller) {

            $unsettledExpenses = $seller->expenses()->unSettledPayment()->get();

            $totalAmount = $unsettledExpenses->sum(fn($expense) => abs($expense->amount));

            if ($totalAmount < self::STRIPE_MINIMUM_PAYMENT) {
                $this->info('Skipping ' . $seller->name . ' as total amount is zero or negative');
                
                continue;
            }

            Mail::to($seller->email)->send(
                new InvoiceReminder($seller, $unsettledExpenses, $totalAmount)
            );
        }

        $this->info('Finished emailing invoices to vendors.');
    }
}
