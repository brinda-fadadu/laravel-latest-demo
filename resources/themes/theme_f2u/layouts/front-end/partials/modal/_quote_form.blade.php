@csrf
<input type="hidden" name="sourcing_rfq_ids[]" id="sourcingRfqId" value="{{ $rfqId ?? '' }}">

<div class="modal-body">
    <div class="container-fluid">
        <div class="row justify-content-md-center">
            <div class="mb-3 col-9 ms-auto">
                <label for="offer" class="form-label">What can you offer?</label>
                <textarea name="what_can_you_offer" id="offer" cols="30" rows="5" class="form-control">{{ old('what_can_you_offer', $quote->what_can_you_offer ?? '') }}</textarea>
                <div class="error text-danger small" data-error="what_can_you_offer"></div>
            </div>
        </div>
        <div class="row justify-content-md-center">
            <div class="mb-3 col-9 ms-auto">
                <label for="cover" class="form-label">Why you?</label>
                <textarea name="why_you" id="cover" cols="30" rows="5" class="form-control">{{ old('why_you', $quote->why_you ?? '') }}</textarea>
                <div class="error text-danger small" data-error="why_you"></div>
            </div>
        </div>
        <div class="row g-0 justify-content-md-center">
            <div class="mb-3 col-9 row">
                <div class="col-md-6">
                    <label for="price" class="form-label">Price</label>
                    <input type="text" name="price" value="{{ old('price', $quote->price ?? '') }}" class="form-control">
                    <div class="error text-danger small" data-error="price"></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label mt-2 d-block">&nbsp;</label>
                    <select class="form-control" name="qty_type">
                        @foreach(units() as $type)
                            <option value="{{ $type }}" {{ (old('qty_type', $quote->qty_type ?? '') == $type) ? 'selected' : '' }}>
                                {{ ucfirst($type) }}
                            </option>
                        @endforeach
                    </select>
                    <div class="error text-danger small" data-error="qty_type"></div>
                </div>
            </div>
        </div>
        <div class="row g-0 justify-content-md-center">
            <div class="mb-3 col-9 row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="product" class="form-label">Product Name</label>
                        <select class="form-control" name="product" id="product">
                            <option selected disabled>Select product</option>
                            @foreach($products ?? [] as $id => $name)
                                <option value="{{ $id }}" {{ (old('product', $quote->product_id ?? '') == $id) ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                        <div class="error text-danger small" data-error="product"></div>
                    </div>
                    <div class="mt-2">
                        <label class="form-label">Shipping Expense</label>
                        <select class="form-control" name="shipping_expense">
                            <option value="included" {{ (old('shipping_expense', $quote->shipping_expense ?? '') == 'included') ? 'selected' : '' }}>Included</option>
                            <option value="excluded" {{ (old('shipping_expense', $quote->shipping_expense ?? '') == 'excluded') ? 'selected' : '' }}>Excluded</option>
                        </select>
                        <div class="error text-danger small" data-error="shipping_expense"></div>
                    </div>

                    <div class="mt-2">
                        <label for="amount" class="form-label">Amount</label>
                        <input type="text" name="amount" value="{{ old('amount', $quote->amount ?? '') }}" class="form-control">
                        <div class="error text-danger small" data-error="amount"></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <label for="fileUpload" class="w-100 border border-secondary rounded d-flex flex-column justify-content-center align-items-center p-4 text-center" style="cursor: pointer; height: 200px;" id="uploadBox">
                        <i class="fa-solid fa-cloud-arrow-up display-3 mb-2" id="uploadIcon"></i>
                        <span id="uploadText">Max File Size 12MB. Types supported: jpg, jpeg, png</span>
                        <img src="#" alt="Preview" id="previewImage" class="img-fluid d-none rounded">
                        <input type="file" id="fileUpload" name="fileUpload" class="d-none" accept="image/*">
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>