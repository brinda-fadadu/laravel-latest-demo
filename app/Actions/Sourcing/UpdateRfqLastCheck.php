<?php

namespace App\Actions\Sourcing;

use App\Models\SourcingRfq;
use App\Traits\FileManagerTrait;
use Dotenv\Exception\ValidationException;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Lorisleiva\Actions\Concerns\AsAction;
use App\Mail\RfqClosedMail;
use Carbon\Carbon;

class UpdateRfqLastCheck
{
    use AsAction, FileManagerTrait;

    public function handle(int $id)
    {
       
        $rfq = SourcingRfq::findOrFail($id);
        $rfq->last_checked = Carbon::now();
        $rfq->save();  
    }
}
