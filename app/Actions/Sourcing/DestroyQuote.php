<?php

namespace App\Actions\Sourcing;

use App\Models\SourcingQuote;
use Dotenv\Exception\ValidationException;
use Exception;
use Illuminate\Support\Facades\DB;
use Lorisleiva\Actions\Concerns\AsAction;

class DestroyQuote
{
    use AsAction;

    public function handle(int $id)
    {
        DB::beginTransaction();

        try {
            $quote = SourcingQuote::findOrFail($id);

            // Optional: Check ownership or permissions here
            if ($quote->seller_id !== auth('seller')->id()) {
                throw new Exception('Unauthorized action.');
            }

            $quote->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Quote deleted successfully.',
            ]);
        }
        catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        }
        catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred.',
                'errors' => $e->getMessage(),
            ], 500);
        }
    }
}
