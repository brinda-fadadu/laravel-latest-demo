<?php

namespace App\Actions\Sourcing;

use App\Models\SourcingRfq;
use App\Services\OrderService;
use App\Traits\FileManagerTrait;
use Carbon\Carbon;
use Dotenv\Exception\ValidationException;
use Exception;
use Illuminate\Support\Facades\DB;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateRfq
{
    use AsAction, FileManagerTrait;

    public function handle(array $validated, string $guard)
    {
        DB::beginTransaction();

        try {

            if (request()->hasFile('multiple_files')) {

                //why multiple files when we only upload one file?
                $file = request()->file('multiple_files')[0];

                $uploadedPath = $this->upload(
                    'uploads/sourcing/rfqs/',
                    $file->getClientOriginalExtension(),
                    $file
                );

                $validated['image'] = $uploadedPath ?? null;
            }

            // $user = auth('seller')->user() ?? auth('customer')->user();

            if ($guard === 'seller') {
                $user = auth('seller')->user();
            } else if ($guard === 'customer') {
                $user = auth('customer')->user();
            }

            $rfq = SourcingRfq::create([
                ...$validated,
                'status' => 'posted',
                'customer_id' => $user?->id,
                'customer_type' => get_class($user),
                'date_required' => Carbon::parse($validated['date_required'] ?? null)->format('Y-m-d')
            ]);

            DB::commit();

            return [
                'success' => true,
                'message' => 'Request created successfully.',
                'data' => $rfq,
            ];
        } catch (ValidationException $e) {
            DB::rollBack();

            return [
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ];
        } catch (Exception $e) {
            DB::rollBack();

            return [
                'success' => false,
                'message' => 'An unexpected error occurred.',
                'errors' => $e->getMessage(),
            ];
        }
    }
}
