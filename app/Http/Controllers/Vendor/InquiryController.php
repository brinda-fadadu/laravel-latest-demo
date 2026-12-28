<?php

namespace App\Http\Controllers\Vendor;

use App\Actions\Sourcing\GetInquiries;
use App\Http\Controllers\Controller;
use App\Models\SourcingInquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sellerId = auth('seller')->user()->id;
        $inquiries = GetInquiries::run(sellerId: $sellerId, request: request()->all());
        return View('vendor-views.inquiry.index',compact('inquiries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $sellerId = auth('seller')->user()->id;

        $validated = $request->validate([
            'sourcing_rfq_id' => 'required|exists:sourcing_rfqs,id',
        ]);

        SourcingInquiry::updateOrCreate(
            [
                'sourcing_rfq_id' => $validated['sourcing_rfq_id'],
                'seller_id' => $sellerId,
            ],
            []
        );

        return redirect()->back()->with('success', 'Inquiry submitted successfully');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
