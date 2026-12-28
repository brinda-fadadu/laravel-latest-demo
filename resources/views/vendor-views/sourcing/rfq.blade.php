@extends('layouts.back-end.app-seller')

@section('title', translate('rfq'))

@push('css_or_js')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
@endpush

@section('content')
<span id="vendor-reject-quote-url" data-url="{{ route('vendor.sourcing.quotes.reject') }}"></span>
<span id="vendor-approve-quote-url" data-url="{{ route('vendor.sourcing.quotes.approve') }}"></span>

<div class="content container-fluid">
    <div class="mb-3">
        <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
            {{ translate('sourcing_request') }}
        </h2>
    </div>

    @include('vendor-views.sourcing.sourcing-inline-menu')
    @include('vendor-views.sourcing.sourcing-search-form')

    <div class="card">
        <div class="card-body">
            @include('vendor-views.partials._notifications')
            <div class="pb-4">
                <div class="row align-items-center">
                    <div class="col-lg-12 d-flex flex-wrap gap-3 justify-content-lg-end">
                        <a href="{{ route('vendor.sourcing.rfq.create') }}" class="btn btn--primary">
                            <i class="tio-add"></i>
                            <span class="text">{{translate('new_rfq')}}</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="table-responsive"> 
                <table id="datatable" class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100 __table">
                    <thead class="thead-light thead-50 text-capitalize">
                    <tr>
                        <th>{{translate('details')}}</th>
                        <th>{{translate('qty')}}</th>
                        <th>{{translate('vendors')}}</th>
                        <th>{{translate('status')}}</th>
                    </tr>
                    </thead>
                    <tbody>
                        @foreach($rfqs as $rfp)
                            <tr class="rfq-row" data-id="{{ $rfp->id }}">
                                <td>
                                    <div class="left-content-card">
                                        <h4 class="subtitle mb-3">
                                            <span class="mr-3">{{ now()->parse($rfp->created_at)->format('m/d/Y') }}</span>
                                            <span>{{ str_pad($rfp->id, 6, '0', STR_PAD_LEFT) }}</span>
                                        </h4>

                                        <div class="d-flex align-items-start">
                                            @if(!empty($rfp->full_path))
                                                <img src="{{ dynamicAsset(path: $rfp->full_path) }}" 
                                                     alt="cart" 
                                                     class="mr-3 rounded-circle" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/cart.svg') }}" 
                                                     alt="cart" 
                                                     class="mr-3 rounded-circle" 

                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @endif

                                            <div class="info">
                                                <h4 class="subtitle">{{ \Str::words($rfp->product_name, 3) }}</h4>
                                                <p class="full-text d-none">{{ $rfp->product_name }}</p>
                                                <a href="{{ route('vendor.sourcing.rfq.show',$rfp->id) }}" class="view-more">View more</a>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="info">
                                        <h4 class="subtext">
                                            {{ $rfp->qty }} unit/<br>{{ Str::plural($rfp->qty_type, $rfp->qty) }}
                                        </h4>
                                    </div>
                                </td>

                                <td>
                                    <div class="info">
                                        <h4 class="subtext">{{ $rfp->total_quotes ?? 0 }}</h4>
                                    </div>
                                </td>

                                <td>
                                    <div class="info">
                                        <span class="subtext rfq-status">
                                            @if(!$rfp->inquired)
                                                @php
                                                    switch ($rfp->status) {
                                                        case 'rejected':
                                                            $statusClass = 'text-danger';
                                                            break;
                                                        case 'pending':
                                                            $statusClass = 'text-primary';
                                                            break;
                                                        default:
                                                            $statusClass = 'text-success';
                                                            break;
                                                    }
                                                @endphp
                                                <span class="{{ $statusClass }} fw-bold">{{ \Str::ucfirst($rfp->status) }}</span>
                                            @else
                                                <span class="text-success fw-bold">{{ translate('Applied') }}</span>
                                            @endif
                                        </span>

                                        <div class="mt-2">
                                            @if($rfp->inquired)
                                                <a href="{{ route('vendor.messages.index',['type'=>'customer']) }}" class="btn btn--primary px-4 px-md-5 btn-md">
                                                    {{ translate('Chat') }}
                                                </a>
                                            @else
                                                {{-- <form action="{{ route('vendor.sourcing.inquiry.store') }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="sourcing_rfq_id" value="{{ $rfp->id }}">
                                                    <button type="submit"
                                                            class="btn btn--primary px-4 px-md-5 btn-md"
                                                            @if($rfp->status !== 'posted') disabled @endif>
                                                        {{ translate('Apply') }}
                                                    </button>
                                                </form> --}}

                                                @if ($rfp->is_owned)
                                                    <button
                                                        type="button"
                                                        class="btn btn-primary px-4 px-md-5 btn-md view-quote-btn"
                                                        data-rfq_id="{{ $rfp->id }}"
                                                        data-quote_url="{{  route('vendor.sourcing.rfq.quotes', ['id' => $rfp->id]) }}" 
                                                        data-rfq_url="{{  route('vendor.sourcing.rfq.get', ['id' => $rfp->id]) }}"
                                                        data-rfq_show="{{ route('vendor.sourcing.rfq.show', $rfp->id) }}"
                                                        data-rfq_edit="{{ route('vendor.sourcing.rfq.edit', $rfp->id) }}"
                                                        data-rfq_update="{{ route('vendor.sourcing.rfq.update', ['id' => $rfp->id]) }}"                                                        
                                                        >
                                                        {{ translate('view_quote') }}
                                                    </button>
                                                @else
                                                    @if ($rfp->status === 'posted')
                                                        <button
                                                            type="button"
                                                            class="btn btn-primary px-4 px-md-5 btn-md apply-btn"
                                                            data-target="#sourceQuoteFormModal"
                                                            data-rfq_id="{{ $rfp->id }}"
                                                        >
                                                            {{ translate('Apply') }}
                                                        </button>
                                                    @endif
                                                @endif
                                            @endif
                                        </div>

                                        {{-- <div class="mt-2">
                                            <a href="#">Open Requests</a>
                                        </div> --}}
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="table-responsive mt-4">
                <div class="px-4 d-flex justify-content-lg-end">
                    {{ $rfqs->links() }}
                </div>
            </div>
            @if(count($rfqs)==0)
                @include('layouts.back-end._empty-state',['text'=>'no_quote_found'],['image'=>'default'])
            @endif
        </div>
    </div>

    {{-- Form Modal --}}
    {{-- <div class="modal fade" id="sourceQuoteForm" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="sourceQouteModal" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <form action="{{ route('vendor.sourcing.quote.store') }}" method="POST" enctype="multipart/form-data" id="create-quote">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            Offer a source
                        </h5>
                    </div>
                    <div class="modal-body">
                        <div class="container-fluid">
                                <div class="row justify-content-md-center">
                                    <div class="mb-3 col-9 ms-auto">
                                        <label for="product name" class="form-label">What can you offer?</label>
                                        <textarea name="what_can_you_offer" id="offer" cols="30" rows="5" class="form-control"></textarea>
                                        <input type="hidden" name="sourcing_rfq_ids[]" id="sourcingRfqId">
                                    </div>
                                </div>
                                <div class="row justify-content-md-center">
                                    <div class="mb-3 col-9 ms-auto">
                                        <label for="product name" class="form-label">Why you?</label>
                                        <textarea name="why_you" id="cover" cols="30" rows="5" class="form-control"></textarea>
                                    </div>
                                </div>
                                <div class="row g-0 justify-content-md-center">
                                    <div class="mb-3 col-9 row">
                                        <div class="col-md-6">
                                            <label for="price" class="form-label">Price</label>
                                            <input type="text" name="price" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="product name" class="form-label"></label>
                                            <select class="form-control mt-2" name="qty_type" aria-label="Default select example">
                                                <option value="pieces" {{ old('qty_type') == 'pieces' ? 'selected' : '' }}>
                                                    {{ translate('Pieces') }}
                                                </option>
                                                <option value="bulk" {{ old('qty_type') == 'bulk' ? 'selected' : '' }}>
                                                    {{ translate('Bulk') }}
                                                </option>
                                                <option value="box" {{ old('qty_type') == 'box' ? 'selected' : '' }}>
                                                    {{ translate('Box') }}
                                                </option>
                                                <option value="set" {{ old('qty_type') == 'set' ? 'selected' : '' }}>
                                                    {{ translate('Set') }}
                                                </option>
                                                <option value="pack" {{ old('qty_type') == 'pack' ? 'selected' : '' }}>
                                                    {{ translate('Pack') }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-0 justify-content-md-center">
                                    <div class="mb-3 col-9 row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="product name" class="form-label">Product Name</label>
                                                <select class="form-control mt-2" name="product" id="product" aria-label="Default select example">
                                                    <option selected>Open this select menu</option>
                                                    <option value="1">One</option>
                                                    <option value="2">Two</option>
                                                    <option value="3">Three</option>
                                                </select>
                                            </div>

                                            <div class="mt-2">
                                                <label for="product name" class="form-label">Shipping Expense</label>
                                                <select class="form-control mt-2" name="shipping_expense" aria-label="Default select example">
                                                    <option value="included">Included</option>
                                                    <option value="excluded">Excluded</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="fileUpload" class="w-100 border border-secondary rounded d-flex flex-column justify-content-center align-items-center p-4 text-center" style="cursor: pointer; height: 200px;" id="uploadBox">
                                                <i class="fa-solid fa-cloud-arrow-up display-3 mb-2" id="uploadIcon"></i>
                                                <span id="uploadText">Max File Size 12MB. Types supported: jpg, jpeg, png</span>
                                                <img src="#" alt="Preview" id="previewImage" class="img-fluid d-none rounded">
                                                <input type="file" id="fileUpload" name="fileUpload" class="d-none" accept="image/">
                                            </label>
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary">Close</button>
                        <button type="submit" class="btn btn-primary" id="save-btn">Respond Now</button>
                    </div>
                </div>
            </form>
        </div>
    </div> --}}

    <div class="modal fade" id="sourceQuoteFormModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content shadow-lg" id="open-to-public-modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ translate('Offer a source') }}</h5>
                    <button type="button" class="btn-close border-0" data-dismiss="modal" aria-label="Close">
                        <i class="tio-clear"></i>
                    </button>
                </div>
                <div class="modal-body px-4 px-sm-5">
                    <form id="sourceQuoteForm" action="{{ route('vendor.sourcing.quote.store') }}" method="POST" enctype="multipart/form-data" id="create-quote">
                            @include('layouts.front-end.partials.modal._quote_form', ['rfqId' => $rfq->id ?? null, 'quote' => null, 'products' => $products ?? []])
            
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary cls-btn">Close</button>
                                <button type="submit" class="btn btn-primary" id="btn-respond">Respond Now</button>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="view-quote-modal" tabindex="-1" aria-labelledby="toggle-modal" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content shadow-lg" id="open-to-public-modal-content">
                <div class="modal-header border-0 pb-0 d-flex justify-content-end">
                    <button type="button" class="btn-close border-0" data-dismiss="modal" aria-label="Close">
                        <i class="tio-clear"></i>
                    </button>
                </div>
                <div class="modal-body px-4 px-sm-5">
                    <table class="table __table __table-2 text-center">
                        <tbody>
                            <tr id="rfq-row">
                                <td>
                                    <div class="left-content-card text-start">
                                        <span class="d-block fs-13 font-semibold">
                                            <span class="mr-3" id="rfq-date"></span>
                                            <span id="rfq-code"></span>
                                        </span>
                    
                                        <div class="d-flex align-items-start mt-2">
                                            <div class="mr-3">
                                                <img src="" 
                                                    alt="cart"
                                                    id="rfq-image"
                                                    class="mr-3 rounded-circle" 
                                                    style="width: 50px; height: 50px; object-fit: cover;">
                                            </div>
                    
                                            <div class="info">
                                                <span class="d-block fs-13 font-semibold" id="rfq-name"></span>
                    
                                                <div class="full-text" style="display: none;" id="rfq-details">
                                                    <span class="d-block fs-13 font-semibold"></span>
                                                </div>
                    
                                                <a href="#" 
                                                    id="rfq-view"
                                                    class="view-quote-btn mr-2 fs-13 font-semibold text-primary edit-inline" 
                                                   >
                                                   View more...
                                                </a>
                                                <a 
                                                    id="rfq-edit"
                                                    href="#" class="fs-13 font-semibold text-primary edit-inline btn-edit">Edit</a>
                                                <p>
                                                    <button 
                                                        class="btn btn--primary mt-1 btn-close-quote" 
                                                        data-rfq_update=""
                                                        style="min-width: 140px;"
                                                        type="button">
                                                        <span class="btn-text">Close Request</span>
                                                        <span class="btn-loader d-none">
                                                            <i class="fas fa-spinner fa-spin"></i>
                                                        </span>
                                                    </button>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="info text-start" id="rfq-qty">
                                        <span class="d-block fs-13 font-semibold">
                                            
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="info text-start">
                                        <span class="d-block fs-13 font-semibold" id="rfq-quotes">
                                        </span>
                                        <span class="d-block fs-13 font-semibold text-success" id="rfq-new-quotes">
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="info text-start">
                                        <span class="d-block fs-13 font-semibold " id="rfq-status">
                                        </span>
                                        
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <hr>

                    <table class="table table-bordered" id="comparison-quote-table">
                        <thead>
                            <tr>
                                <td width="15%"></td>
                                <td>Company 1</td>
                                <td>Company 2</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Ratings</td>
                                <td>Company 1</td>
                                <td>Company 2</td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="text-center text-muted no-rfqs" style="display: none">
                        <h5>No RFQ data found.</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @include('layouts.front-end.partials.modal._dynamic-chatting')
</div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('.cls-btn').on('click', function() {
                $(this).closest('.modal').modal('hide');
            });

            getProducts()

            $('#fileUpload').on('change', function (e) {
                const file = e.target.files[0];

                if (file) {
                    const reader = new FileReader();
                    
                    reader.onload = function (event) {
                        $('#previewImage').attr('src', event.target.result).removeClass('d-none');
                        $('#uploadIcon, #uploadText').addClass('d-none');
                    };
                    reader.readAsDataURL(file);
                }
            });

            $(document).on("click", ".btn-reject", function() {

                let quote_id = $(this).data('quote_id');
                let reject_url = $('#reject-quote-url').data('url');

                $.ajax({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="_token"]').attr("content"),
                    },
                    url: reject_url,
                    type: 'POST',
                    data: {
                        id: quote_id
                    },
                    success: function(producers) {
                        window.location.reload();
                    }
                });
            });

            $(document).on('click', '.apply-btn', function (e) {
                e.preventDefault();

                console.log('click open appy')
                
                let rfqId = $(this).data('rfq_id');
                let target = $(this).data('target');
                
                $('#sourcingRfqId').val(rfqId);
                
                console.log('target')
                console.log(target)
                $(target).modal('show');
            });

           $('#sourceQuoteForm').on('submit', function (e) {
                e.preventDefault();

                const $form = $(this);
                const $btn = $('#btn-respond');

                // Disable button + change label
                $btn.prop('disabled', true).text('Submitting...');

                // Clear old errors
                $form.find('.error').text('');

                const formData = new FormData(this);

                $.ajax({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="_token"]').attr("content"),
                        "Accept": "application/json"
                    },
                    url: "{{ route('vendor.sourcing.quote.store') }}",
                    method: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,

                    success: function (response) {
                        if (response.success) {
                            toastr.success(response?.message);

                            $form[0].reset();
                            $('#sourceQuoteFormModal').modal('hide');

                        }

                        if (response.redirect) {
                            window.location.href = response.redirect;
                        }
                    },

                    error: function (xhr) {
                        // Validation errors (422)
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;

                            for (const field in errors) {
                                $form.find(`[data-error="${field}"]`).text(errors[field][0]);
                            }
                        } else {
                            alert('Something went wrong. Please try again.');
                        }

                        // Re-enable button after error
                        $btn.prop('disabled', false).text('Respond Now');
                    }
                });
            });

            $(".view-quote-btn").on("click", function() {
                let rfq_url = $(this).data('rfq_url')
                let rfq_show = $(this).data('rfq_show')
                let rfq_edit = $(this).data('rfq_edit')
                let rfq_update = $(this).data('rfq_update')
                let quote_url = $(this).data('quote_url')
                let rfq_id = $(this).data('rfq_id')

                console.log("rfq rfq_url", rfq_url)

                $.ajax({
                    url: rfq_url,
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function (rfq) {
                        console.log("rfq", rfq)

                        let img_path = rfq.full_path ? rfq.dynamic_full_path : `{{ dynamicAsset(path: 'public/assets/back-end/img/cart.svg') }}`

                        $('#rfq-date').text(formatDate(rfq.created_at));
                        $('#rfq-code').text(String(rfq.id).padStart(6, '0'));
                        $('#rfq-view').attr('href', rfq_show)
                        $('#rfq-edit').attr('href', rfq_edit)
                        $('.btn-close-quote').attr('data-rfq_update', rfq_update)
                        $('#rfq-name').text(rfq.product_name);
                        $('#rfq-details span').text(rfq.detailed_requirements);
                        $('#rfq-image').attr('src', img_path);

                        $('#rfq-qty span').text(`${rfq.qty} unit/ ${rfq.qty > 1 ? pluralize(rfq.qty_type) : rfq.qty_type}`);
                        $('#rfq-quotes').text(`${rfq.total_quotes ?? 0} ${rfq.total_quotes === 1 ? 'Quote' : 'Quotes'}`);
                        $('#rfq-new-quotes').text(`${rfq.new_quotes ?? 0} New/${rfq.approved_quotes ?? 0} Approved/${rfq.rejected_quotes ?? 0} Rejected`);
                        $('#rfq-status').text(capitalize(rfq.status));

                        if (rfq.status === 'closed') {
                            $('.btn-close-quote').hide()
                            $('.btn-edit').hide()
                        } else {
                            $('.btn-close-quote').show()
                            $('.btn-edit').show()

                            $('.btn-close-quote').attr('data-rfq', rfq.id)
                        }
                    },
                    error: function (xhr) {
                        console.error("Error fetching RFQ:", xhr.responseText);
                    }
                });

                console.log("quote url", quote_url);

                populateComparisonTable(quote_url);

                $('#view-quote-modal').modal('show')
            })

            async function getProducts() {
                try {
                    const response = await new Promise((resolve, reject) => {
                        $.ajax({
                            url: "{{ route('vendor.products.list-items', ['type' => 'all']) }}",
                            type: "GET",
                            success: resolve,
                            error: reject
                        });
                    });

                    const productSelect = $("#product");
                    productSelect.empty().append('<option value="">Select Product</option>');

                    $.each(response.products, function (key, product) {
                        productSelect.append('<option value="' + product.id + '">' + product.name + '</option>');
                    });
                } catch (error) {
                    console.error('Failed to fetch products:', error);
                    alert('Failed to fetch products.');
                }
            }

            $(document).on("click", ".btn-approve", function() {

                let quote_id = $(this).data('quote_id');
                let approve_url = $('#vendor-approve-quote-url').data('url');
                
                $('.btn-reject').prop('disabled', true);
                $('.btn-approve').prop('disabled', true);
                
                $.ajax({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="_token"]').attr("content"),
                    },
                    url: approve_url,
                    type: 'POST',
                    data: {
                        id: quote_id
                    },
                    success: function (response) {
                        toastr.success(response?.message);

                        window.location.reload();
                    }
                });
            });


            $(document).on("click", ".btn-reject", function() {

                let quote_id = $(this).data('quote_id');
                let reject_url = $('#vendor-reject-quote-url').data('url');

                $('.btn-reject').prop('disabled', true);
                $('.btn-approve').prop('disabled', true);
                
                $.ajax({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="_token"]').attr("content"),
                    },
                    url: reject_url,
                    type: 'POST',
                    data: {
                        id: quote_id
                    },
                    success: function (response) {
                        toastr.success(response?.message);

                        window.location.reload();
                    }
                });
            });

            function populateComparisonTable(rfqLink) {
                $.ajax({
                    url: rfqLink,
                    type: 'GET',
                    success: function (producers) {

                        console.log('response for populate', producers)

                        const headers = [
                            { label: 'Product', key: 'product' },
                            { label: 'Unit Price', key: 'unit_price' },
                            { label: 'Shipping Price', key: 'shipping_price' },
                            { label: 'Brief', key: 'brief' },
                            { label: 'Why us?', key: 'why_us' },
                            { label: 'Amount', key: 'amount' },
                            // { label: 'Size', key: 'size' },
                            { label: 'Business Type', key: 'business_category_name' },
                            { label: 'Primary Metric', key: 'primary_metric' },
                            { label: 'Secondary Metric', key: 'secondary_metric' },
                            // { label: 'Years in business', key: 'business_years' },
                            // { label: 'Type', key: 'type' },
                            // { label: 'What I can produce', key: 'what_i_can_produce' },
                            { label: 'Categories', key: 'categories' },
                            // { label: 'Certifications/Awards', key: 'certifications' },
                        ];


                        const rows = headers.map(({ label, key }) => {
                            return `<tr>
                                <td>${label}</td>
                                ${producers.map(p => `<td>${p[key] ?? ''}</td>`).join('')}
                            </tr>`;
                        });


                        // Header Row
                        // user-type = vendor for vendor to vendor chat
                        let headerRow = `<tr>
                            <td width="15%"></td>
                            ${producers.map(c => `
                                <td>
                                    <div class="flex flex-column items-center">
                                        ${c.shop}<br>
                                        <button
                                            class="btn btn--primary mt-1 btn-sm open-chat"
                                            data-toggle="modal"
                                            data-target="#dynamic_chatting_modal"
                                            data-seller='${btoa(JSON.stringify(c))}'
                                            data-quotes='${btoa(JSON.stringify(c))}'
                                            data-user-type="vendor"
                                            data-chat-type="quote"
                                        >Chat</button>
                                    </div>
                                </td>
                            `).join('')}
                        </tr>`;


                        // Section Titles
                        const sections = {
                            1: 'Product Information',
                            6: 'Vendor Information',
                        };

                        let finalRows = rows.map((r, i) => {
                            return sections[i] ? `<tr><td colspan="${producers.length + 1}"><strong>${sections[i]}</strong></td></tr>${r}` : r;
                        });

                        // Button Row
                        let buttonRow = $('<tr><td></td></tr>');

                        producers.forEach((producer, index) => {
                            let button = "";
                            let rejectButton = "";
              
                            if (producer.status.toLowerCase() == 'pending') {
                                button = $(`<button class="btn btn-sm btn-primary btn-approve" data-quote_id="${producer.quote_id}">Approve</button>`);
                                rejectButton = $(`<button class="btn btn-sm btn-danger btn-reject ml-2" data-quote_id="${producer.quote_id}">Reject</button>`);
                            } else {
                                button = $(`<strong>${producer.formatted_status}</strong>`)
                            }

                            let td = $('<td></td>').append(button).append(rejectButton);
                            buttonRow.append(td);
                        });

                        $('#comparison-quote-table thead').html(headerRow);
                        $('#comparison-quote-table tbody').html(finalRows.join('')).append(buttonRow);
                    }
                });
            }

            $(".btn-close-quote").on("click", function() {
    
                $(this).prop('disabled', true);

                // Show loader, hide text
                $(this).find('.btn-text').addClass('d-none');
                $(this).find('.btn-loader').removeClass('d-none');

                let rfq = $(this).data("rfq");
                let close_url = $(this).data('rfq_update');

                $.ajax({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="_token"]').attr("content"),
                        Accept: 'application/json',
                    },
                    url: close_url,
                    type: 'PUT',
                    data: {
                        status: 'closed'
                    },
                    success: function (response) {
                        console.log("response", response);
                        toastr.success(response?.message);

                        $('#view-quote-modal').modal('hide')

                        $('#comparison-quote-table thead').html("");
                        $('#comparison-quote-table tbody').html("");
                        $(`.rfq-row[data-id="${rfq}"]`).find('.rfq-status').html(`<span class="text-success fw-bold">Closed</span>`);
                    }
                })
            });

            $('#view-quote-modal').on('hidden.bs.modal', function () {
                $('#rfq-date').text('');
                $('#rfq-code').text('');
                $('#rfq-name').text('');
                $('#rfq-details span').text('');
                $('#rfq-image').attr('src', '');

                $('#rfq-qty span').text('');
                $('#rfq-quotes').text('');
                $('#rfq-new-quotes').text('');
                $('#rfq-status').text('');

                $('.btn-close-quote').show()
                $('.btn-edit').show()
            });

            function formatDate(dateStr) {
                const date = new Date(dateStr);
                return date.toLocaleDateString('en-GB');
            }

            function pluralize(word) {
                return word.endsWith('s') ? word : word + 's';
            }

            function capitalize(word) {
                return word.charAt(0).toUpperCase() + word.slice(1);
            }
        });
    </script>
@endpush