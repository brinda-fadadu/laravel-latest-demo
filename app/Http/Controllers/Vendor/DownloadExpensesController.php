<?php

namespace App\Http\Controllers\Vendor;

use App\Enums\TransactionType;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\BusinessSettingService;
use App\Services\TransactionService;
use App\Utils\Helpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class DownloadExpensesController extends Controller
{

    public function __construct(protected TransactionService $transactionService, protected BusinessSettingService $businessSettingService)
    {
    }

    public function __invoke(Request $request)
    {
        $dateType = $request['date_type'] ?? 'this_year';
        $search = $request->input('search', null);

        $expenses = Transaction::query()
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->whereIn('transaction_type', [TransactionType::FEE->value, TransactionType::PAYMENT->value])
            ->when(!auth('admin')->check(), fn($query) => $query->where('payer_id', auth('seller')->id()))
            ->filterByDateRange($dateType, $request)
            ->latest()
            ->get();

        $logo = getWebConfig('company_web_logo');

        $seller = auth('admin')->check() ? null : auth('seller')->user();

        $total = $this->transactionService->totalExpenses($seller, $request);

        $company = $this->businessSettingService->getCompanyInfo();

        $pdf = View::make('vendor-views.transaction.expenses_pdf', [
            'expenses' => $expenses,
            'logo' => $logo,
            'total' => $total,
            'company' => $company, 
            'userType' => auth('admin')->check() ? 'admin' : 'vendor'
        ]);

        Helpers::gen_mpdf($pdf, 'expenses_summary_report_', $dateType);
    }
}
