
@php
    $shop = $order->seller->shop ?? null;
    $dispatchRaw = $order->seller->shop?->dispatchDetail;

    $dispatch = is_array($dispatchRaw) ? (object)$dispatchRaw : ($dispatchRaw ?? (object)[
        'name' => $shop['name'] ?? '',
        'address' => null,
        'phone' => $shop['contact'] ?? '',
        'id' => null
    ]);
    $dispatchFrom = !empty($dispatch->address) ? json_decode($dispatch->address, true) : [
        'address' => $shop->address ?? '',
        'street' => $shop?->street_address ?? '',
        'city' => $shop?->city ?? '',
        'state' => $shop?->state ?? '',
        'zip' => $shop?->zip ?? '',
        'country' => $shop?->country ?? 'US'
    ];
    $shippingAddress = $order['shipping_address_data'] ?? getDefaultShippingAddress($order->customer_id) ?? [
        'contact_person_name' => '',
        'email' => '',
        'phone' => '',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip' => '',
        'country' => ''
    ];

    $shippingAddress = (object) $shippingAddress;

    $shippingAddress->country = strtolower($shippingAddress?->country) == 'canada' ? 'US' : ($shippingAddress?->country_code ?? 'US');

    $parts = array_filter([
        $dispatchFrom['street'] ?? null,
        $dispatchFrom['city'] ?? null,
        $dispatchFrom['state'] ?? null,
        $dispatchFrom['zip'] ?? null,
        $dispatchFrom['country'] ?? null
    ]);

    $formattedAddress = count($parts) >= 3
        ? implode(', ', $parts)
        : ($dispatchFrom['address'] ?? '');

    $shippingLabel = $order->shippingLabel ?? null;
    $isOrderDetail = $isOrderDetail ?? false;
    $order = $order ?? null;
    $parcelDimension = $parcelDimension ?? calculateParcelDimensions($order->details);
@endphp

<div class="modal fade" id="print-labels-modal-{{ $order?->id }}" tabindex="-1" aria-labelledby="print-labels-modal-{{ $order?->id }}" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content pt-4 px-4">
            <div class="modal-body p-0">
                <div class="mb-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="font-weight-bold">{{ translate('Delivery information for order') }} #{{ $order?->id }}</h5>
                        <button type="button" class="close float-right" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="text-secondary">{{ translate('Dispatched from') }} {{ $dispatchFrom['street'] ?? '' }} </span>
                        <button class="btn btn-sm btn-light ml-2 rounded-pill" hidden id="edit-dispatch-{{ $order?->id }}">Edit</button>
                    </div>
                    <div id="dispatch-form-container-{{ $order?->id }}" style="display:none; width:100%; overflow:hidden;">
                        <div class="w-50">
                            <div class="form-group">
                                <label for="dispatchFrom-{{ $order?->id }}">{{ translate('Address') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="dispatchFrom-{{ $order?->id }}" name="dispatchFrom" data-id="{{ $dispatch->id ?? '' }}"
                                    data-dispatchFrom="{{ json_encode([
                                        'street' => $dispatchFrom['street'] ?? '',
                                        'city' => $dispatchFrom['city'] ?? '',
                                        'state' => $dispatchFrom['state'] ?? '',
                                        'zip' => $dispatchFrom['zip'] ?? '',
                                        'country' => $dispatchFrom['country'] ?? ''
                                    ]) }}" 
                                    value="{{ $formattedAddress }}"
                                    required>
                                <input type="hidden" id="google_dispatchFrom_place_id-{{ $order?->id }}" value="{{ $dispatchFrom['place_id'] ?? '' }}">
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-sm btn-light mr-2" id="cancel-dispatch-edit-{{ $order?->id }}">{{ translate('Cancel') }}</button>
                                <button type="button" class="btn btn-sm btn-dark" id="save-dispatch-edit-{{ $order?->id }}">{{ translate('Save') }}</button>
                            </div>
                        </div>
                    </div>
                    <hr>
                </div>
                <div class="row">
                    <!-- Left side form -->
                    <div class="col-md-7">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group border-left border-warning pl-3 py-2">
                                    <label for="dispatchDate-{{ $order?->id }}" class="font-weight-bold mb-2">{{ translate('Dispatch date') }}</label>
                                    <select class="form-control" id="dispatchDate-{{ $order?->id }}">
                                        <option value="" selected>{{ translate('Select date') }}</option>
                                    </select>
                                    <small class="text-muted">{{ translate('This is the date the carrier receives your package') }}</small>
                                    <div class="custom-control custom-checkbox mt-2">
                                        <input type="checkbox" class="custom-control-input" id="applyDateToAll-{{ $order?->id }}" checked>
                                        <label class="custom-control-label" for="applyDateToAll-{{ $order?->id }}">{{ translate('Apply date to all') }}</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group pl-3 py-2">
                                    <div class="d-flex align-items-center mb-2">
                                        <label class="font-weight-bold mb-0">{{ translate('Estimated delivery') }}</label>
                                        <i class="fas fa-info-circle text-muted ml-2" data-toggle="tooltip" title="Estimated delivery time from the carrier"></i>
                                    </div>

                                    <div class="mb-1">
                                        <span class="h5" id="estimated-delivery-{{ $order?->id }}"></span>
                                    </div>

                                    <!-- <div class="text-danger">
                                        <i class="fas fa-exclamation-triangle mr-1 small"></i>
                                        <span class="small">May arrive late</span>
                                    </div>

                                    <div class="text-muted small">
                                        (Buyer expects 07-13 May)
                                    </div> -->
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-4 mt-4">
                            <label for="packageType-{{ $order?->id }}" class="font-weight-bold mb-2">{{ translate('Package type') }} <i class="fas fa-question-circle text-secondary"></i></label>
                            <select class="form-control" id="packageType-{{ $order?->id }}">
                                <option selected>Parcel</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="packageWeight-{{ $order?->id }}" class="font-weight-bold mb-2">{{ translate('Package weight') }} <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="packageWeight-{{ $order?->id }}">
                                </div>
                            </div>
                            <div class="d-flex col-md-6">
                                <div class="form-group">
                                    <label for="packageLength-{{ $order?->id }}" class="font-weight-bold mb-2">{{ translate('Length') }} <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="packageLength-{{ $order?->id }}">
                                </div>
                                <div class="form-group">
                                    <label for="packageWidth-{{ $order?->id }}" class="font-weight-bold mb-2">{{ translate('Width') }} <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="packageWidth-{{ $order?->id }}">
                                </div>
                                <div class="form-group">
                                    <label for="packageHeight-{{ $order?->id }}" class="font-weight-bold mb-2">{{ translate('Height') }} <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="packageHeight-{{ $order?->id }}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label for="deliveryService-{{ $order?->id }}" class="font-weight-bold mb-2">{{ translate('Delivery service') }} <span class="text-danger">*</span></label>
                            <select class="form-control" id="deliveryService-{{ $order?->id }}">
                            </select>
                        </div>

                        <div class="card border-0 bg-light mb-4" id="service-selected-{{ $order?->id }}"></div>
                    </div>

                    <!-- Right side information -->
                    <div class="col-md-5">
                        <div class="border-left pl-3 mb-4">
                            <label class="d-flex align-items-center justify-content-between mb-2">
                                <span class="font-weight-bold">{{ translate('Note to buyer') }}</span>
                                <i class="tio-list"></i>
                            </label>
                            <p class="text-muted small">{{ translate("We'll add this to the email that lets your buyer know their order is dispatched. You can save it to use again later") }}.</p>
                            <button type="button" class="btn btn-light btn-sm d-flex align-items-center rounded-pill" id="add-note-{{ $order?->id }}">
                                <i class="tio-add mr-1"></i> {{ translate('Add note') }}
                            </button>
                            <div id="note-form-container-{{ $order?->id }}" style="display:none; width:100%; overflow:hidden;">
                                <div class="form-group mt-2">
                                    <textarea class="form-control" id="note-{{ $order?->id }}" value="{{ $shippingLabel?->note_to_buyer }}" rows="3" placeholder="Add a note to the buyer..."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="border-left pl-3 mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <label class="font-weight-bold mb-0">Deliver to</label>
                                <button class="btn btn-sm btn-light rounded-pill" id="edit-recipient-{{ $order?->id }}">Edit</button>
                            </div>
                            <div id="customerName-{{ $order?->id }}">{{ translate($shippingAddress?->contact_person_name) }}</div>
                            <div id="customerEmail-{{ $order?->id }}">{{ translate($shippingAddress?->email ?? '') }}</div>
                            <div id="customerPhone-{{ $order?->id }}">{{ translate($shippingAddress?->phone ?? '') }}</div>
                            <div id="customerZip-{{ $order?->id }}">{{ translate($shippingAddress?->zip ?? '') }}</div>
                            <div id="customerStreet-{{ $order?->id }}">{{ translate($shippingAddress?->address) }}</div>
                            <div id="customerCity-{{ $order?->id }}">{{ translate($shippingAddress?->city) }} {{ translate($shippingAddress?->zip) }}</div>
                            <div id="customerState-{{ $order?->id }}">{{ translate($shippingAddress?->state ?? '' ) }}</div>
                            <div id="customerCountry-{{ $order?->id }}">{{ translate($shippingAddress?->country) }}</div>
                        </div>

                        <div class="border-left pl-3">
                            <label class="font-weight-bold mb-3">{{ translate('Payment info') }}</label>
                            <div>{{ translate(ucwords(str_replace('_', ' ', $order->payment_method))) }}</div>
                            <div class="mb-3"> <span class="font-weight-bold">${{ $order->order_amount}}</span></div>
                            <!-- <label class="font-weight-bold mb-2">Payment info</label>
                            <div>Status :
                                <span class="font-weight-bold mb-3">{{ ucwords($order?->payment_status)}} </span>
                            </div>
                            <div>Method :
                                <span class="font-weight-bold">{{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</span>
                            </div> -->
                            
                            @foreach ($order?->details as $detail)
                                <?php
                                    if ($detail->product) {
                                        $productDetails = $detail?->productAllStatus;
                                    } else {
                                        $productDetails = json_decode($detail->product_details);
                                    }
                                ?>
                                @if($detail->product && $detail->product->deliveryProfile && $detail->product->deliveryProfile->postage_price_type != 'fixed')
                                <div class="media align-items-center gap-10">
                                    <img class="avatar avatar-60 rounded img-fit" alt=""
                                        src="{{ getStorageImages(path: $detail?->productAllStatus?->thumbnail_full_url, type: 'backend-product') }}">
                                    <div>
                                        <h6 class="title-color mb-0">
                                            {{ translate($productDetails?->name) }}
                                        </h6>
                                        <span class="small text-muted">{{ translate('qty') }}: 
                                            <strong>{{ $detail->qty }}<strong>
                                        </span></br>
                                        <span class="small text-muted {{ $detail->variant ? 'd-block' : 'd-none'}}">{{ translate('Variant') }}: {{translate($detail?->variant)}}</span>
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer px-0 justify-content-between">
                <button type="button" class="btn btn-light" data-dismiss="modal" aria-label="Close">{{ translate('cancel') }}</button>
                <button type="button" class="btn btn-dark rounded-pill px-4" id="purchase-preview-{{ $order?->id }}" disabled>{{ translate('Review') }}</button>
            </div>
        </div>
    </div>
</div>
<!-- Label Confirmation Modal -->
<div class="modal fade" id="labelConfirmationModal-{{ $order?->id }}" tabindex="-1" aria-labelledby="labelConfirmationModalLabel-{{ $order?->id }}" aria-hidden="true" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4">
            <div class="modal-body p-0">
                <h5 class="font-weight-bold">{{ translate('Label Confirmation') }}</h5>
                <p class="text-muted mb-4"></p>

                <div class="d-flex align-items-start mb-4">
                    <div class="bg-light p-2 mr-2 rounded-pill">
                        <i class="tio-receipt text-dark"></i>
                    </div>
                    <div class="w-100">
                        <h6 class="font-weight-bold mt-2">
                        {{ translate('Order Receipt') }}
                        </h6>

                        <div class="d-flex justify-content-between mb-3">
                            <span>{{ translate("You're purchasing") }}</span>
                            <span id="purchaseingLabel-{{ $order?->id }}" data-label-name=""></span>
                        </div>

                        <div class="d-flex justify-content-between mb-3 border-bottom pb-3">
                            <span>{{ translate('Base Rate') }}</span>
                            <span id="baseRate-{{ $order?->id }}" data-amount="0.00">$0.00</span>
                        </div>

                        <div class="d-flex justify-content-between font-weight-bold">
                            <span>{{ translate('Total') }}</span>
                            <span id="total-{{ $order?->id }}" data-total-cost="0.00">$0.00</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-start mb-4">
                    <div class="bg-light p-2 mr-2 rounded-pill">
                        <i class="tio-email text-dark"></i>
                    </div>
                    <div>
                        <h6 class="font-weight-bold mt-2">{{ translate('Email Notifications') }}</h6>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="emailNotifications-{{ $order?->id }}" checked>
                            <label class="custom-control-label" for="emailNotifications-{{ $order?->id }}">{{ translate('Send me a copy of all notifications') }}</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <button type="button" class="btn btn-light" data-dismiss="modal">{{ translate('Cancel') }}</button>
                <div>
                    <button type="button" class="btn btn-outline-dark rounded-pill mr-2" data-dismiss="modal" data-toggle="modal" data-target="#print-labels-modal-{{ $order?->id }}">{{ translate('Back') }}</button>
                    <button type="button" class="btn btn-dark rounded-pill px-4" id="purchase-label-{{ $order?->id }}">{{ translate('Purchase') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Purchase Success Modal -->
<div class="modal fade" id="purchaseSuccessModal-{{ $order?->id }}" tabindex="-1" aria-labelledby="purchaseSuccessModalLabel-{{ $order?->id }}" aria-hidden="true" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4">
            <div class="modal-body">
                <h5 class="font-weight-bold mb-2">{{ translate('You just purchased 1 label') }}</h5>
                <p class="mb-4">{{ translate('What would you like to print?') }}</p>

                <div class="mb-3">
                    <a type="button" id="printPostageLabel-{{ $order?->id }}" class="btn btn-dark d-block py-3 text-center rounded-pill rounded">
                    {{ translate('Print packing slips') }} <i class="fa fa-arrow-right float-right mt-1"></i>
                    </a>
                </div>

                <div class="mb-3">
                    <a type="button" id="printPackingSlip-{{ $order?->id }}" class="btn btn-outline-dark d-block py-3 text-center rounded-pill rounded">
                    {{ translate('Print postage labels') }} <i class="fa fa-arrow-right float-right mt-1"></i>
                    </a>
                </div>
            </div>

            <div class="text-right mt-3">
                <button type="button" class="btn btn-dark rounded-pill px-4" data-dismiss="modal">{{ translate('Done') }}</button>
            </div>
        </div>
    </div>
</div>
<!-- Edit Address Modal -->
<div class="modal fade" id="editAddressModal-{{ $order?->id }}" tabindex="-1" aria-labelledby="editAddressModalLabel-{{ $order?->id }}" aria-hidden="true" aria-hidden="true" data-backdrop="static" data-keyboard="false"  >
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-bottom">
        <h5 class="modal-title" id="editAddressModalLabel-{{ $order?->id }}">{{ translate('Edit recipient address') }}</h5>
        <button type="button" class="close" id="close-edit-addressModal-{{ $order?->id }}">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="edit-address-form-{{ $order?->id }}">
          <div class="mb-4">
            <h6 class="font-weight-bold">{{ translate('Contact info') }}</h6>
            <div class="form-group">
              <label for="recipientName-{{ $order?->id }}">{{ translate('Name') }} <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="recipientName-{{ $order?->id }}" name="recipientName" value="{{ $shippingAddress?->contact_person_name }}" required>
            </div>
            
            <div class="form-group">
              <label for="recipientEmail-{{ $order?->id }}">{{ translate('Email') }}</label>
              <input type="email" class="form-control" id="recipientEmail-{{ $order?->id }}" name="recipientEmail" value="{{ $shippingAddress?->email ?? '' }}">
            </div>
            
            <div class="form-group">
              <label for="recipientPhone-{{ $order?->id }}">{{ translate('Phone') }}</label>
              <input type="text" class="form-control" id="recipientPhone-{{ $order?->id }}" name="recipientPhone" value="{{ $shippingAddress?->phone }}">
            </div>
          </div>
            <div class="form-group">
                <label for="recipientAddress-{{ $order?->id }}">{{ translate('Address') }} <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="recipientAddress-{{ $order?->id }}" name="recipientAddress" data-recipientAddress="{{ json_encode([
                    'street' => $shippingAddress?->address,
                    'city' => $shippingAddress?->city,
                    'state' => $shippingAddress?->state ?? '',
                    'zip' => $shippingAddress?->zip ?? '',
                    'country' => $shippingAddress?->country
                ]) }}" value="{{ $shippingAddress?->address }}, {{ $shippingAddress?->city }}, {{ $shippingAddress?->state ?? '' }} {{ $shippingAddress?->zip ?? '' }}, {{ $shippingAddress?->country }}" required>
                <input type="hidden" id="google_address_place_id-{{ $order?->id }}" value="{{ $shippingAddress?->place_id ?? '' }}">
            </div>
        </form>
      </div>
      <div class="modal-footer d-flex justify-content-between">
        <button type="button" class="btn btn-light rounded-pill" id="cancel-recipient-address-{{ $order?->id }}">{{ translate('Cancel') }}</button>
        <button type="button" class="btn btn-dark rounded-pill" id="save-address-btn-{{ $order?->id }}">{{ translate('Save') }}</button>
      </div>
    </div>
  </div>
</div>
@push('script')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof google !== 'undefined' && google.maps && google.maps.places) {
            initMapForOrder('{{ $order?->id }}');
        } else {
            window.ordersNeedingMapInit.push('{{ $order?->id }}');
        }
    });

    window.ordersNeedingMapInit = window.ordersNeedingMapInit || [];
    window.mapsLoaded = false;
    function initMapCallback() {
        window.mapsLoaded = true;
        // Initialize maps for all waiting orders
        window.ordersNeedingMapInit.forEach(function(orderId) {
            initMapForOrder(orderId);
        });
        window.ordersNeedingMapInit = [];
    }
    
    function initMapForOrder(orderId) {
        const recipientAddressInput = document.getElementById(`recipientAddress-${orderId}`);
        const dispatchFromInput = document.getElementById(`dispatchFrom-${orderId}`);
        
        if (!recipientAddressInput && !dispatchFromInput) return;

        try {
            const options = {
                componentRestrictions: { country: ["us", "ca"] },
                fields: ["address_components", "geometry", "name", "formatted_address", "place_id"],
                strictBounds: false,
            };
            
            // Initialize autocomplete for recipient address
            if (recipientAddressInput) {
                const recipientAutocomplete = new google.maps.places.Autocomplete(recipientAddressInput, options);
                
                recipientAutocomplete.addListener("place_changed", function() {
                    const place = recipientAutocomplete.getPlace();
                
                    if (!place.geometry) {
                        Swal.fire({
                            icon: "error",
                            title: "Invalid Address",
                            text: "No details available for this address. Please select a valid location.",
                        });
                        return;
                    }
                    
                    // Extract address components
                    let addressComponents = extractAddressComponents(place.address_components);
                    
                    // Check if zipcode exists
                    if (!addressComponents.zip) {
                        Swal.fire({
                            icon: "error",
                            title: "Zipcode Required",
                            text: "Please select an address that includes a zipcode/postal code.",
                        });
                        recipientAddressInput.value = "";
                        return;
                    }
                    
                    updateAddressInput(recipientAddressInput, place, addressComponents, `google_address_place_id-${orderId}`, orderId);
                });
            }
            
            // Initialize autocomplete for dispatch address
            if (dispatchFromInput) {
                const dispatchAutocomplete = new google.maps.places.Autocomplete(dispatchFromInput, options);
                
                dispatchAutocomplete.addListener("place_changed", function() {
                    const place = dispatchAutocomplete.getPlace();
                
                    if (!place.geometry) {
                        Swal.fire({
                            icon: "error",
                            title: "Invalid Dispatch Address",
                            text: "No details available for this address. Please select a valid location.",
                        });
                        return;
                    }
                    
                    // Extract address components
                    let addressComponents = extractAddressComponents(place.address_components);
                    
                    // Check if zipcode exists
                    if (!addressComponents.zip) {
                        Swal.fire({
                            icon: "error",
                            title: "Zipcode Required",
                            text: "Please select an address that includes a zipcode/postal code.",
                        });
                        dispatchFromInput.value = "";
                        return;
                    }
                    
                    updateAddressInput(dispatchFromInput, place, addressComponents, `google_dispatchFrom_place_id-${orderId}`, orderId);
                });
            }
        } catch (error) {
            console.error("Error initializing Google Places Autocomplete:", error);
            Swal.fire({
                icon: "error",
                title: "Map Error",
                text: "There was a problem loading the address finder. Please try again."
            });
        }
    }

    function extractAddressComponents(components) {
        let result = { street: "", city: "", state: "", zip: "", country: "" };
        
        components.forEach(component => {
            const types = component.types;
            
            if (types.includes('street_number')) {
                result.street = component.long_name + " " + result.street;
            }
            if (types.includes('route')) {
                result.street += component.long_name;
            }
            if (types.includes('locality')) {
                result.city = component.long_name;
            }
            if (types.includes('administrative_area_level_1')) {
                result.state = component.short_name;
            }
            if (types.includes('postal_code')) {
                result.zip = component.long_name;
            }
            if (types.includes('country')) {
                result.country = component.long_name;
            }
        });
        
        return result;
    }

    function updateAddressInput(input, place, components, placeIdField, orderId) {
        // Format complete address to show in input field
        const formattedAddress = components.street ? 
            `${components.street}, ${components.city}, ${components.state}, ${components.zip}, ${components.country}` : 
            `${place.formatted_address}`;
            
        // Update address input field with formatted address that includes zip
        input.value = formattedAddress;
        
        // Set data attribute based on input field
        const dataAttrName = input.id === `recipientAddress-${orderId}` ? "data-recipientAddress" : "data-dispatchFrom";
        input.setAttribute(dataAttrName, JSON.stringify(components));

        // Show confirmation before sending
        Swal.fire({
            title: "Is this your place?",
            html: `<strong>${place.name}</strong><br>${formattedAddress}<br><br>Do you want to proceed?`,
            showCancelButton: true,
            confirmButtonText: "Yes, save it",
            cancelButtonText: "No, select again",
            returnFocus: false,
        }).then((result) => {
            if (result.value) {
                // Set the values to form fields
                document.getElementById(placeIdField).value = place.place_id || "";
                
                // Update hidden form fields if it's for recipient address
                if (input.id === `recipientAddress-${orderId}`) {
                    updateHiddenFormFields(components, orderId);
                }
                
                // If dispatch address was updated, update the display in the modal
                if (input.id === `dispatchFrom-${orderId}`) {
                    $(`#edit-dispatch-${orderId}`).text("Edit");
                    $(`#print-labels-modal-${orderId} .text-secondary`).text(`Dispatched from ${components.street}`);
                }
            }
        });
    }
    
    function updateHiddenFormFields(components, orderId) {
        const fields = ['street1', 'city', 'state', 'zip', 'country'];
        const formSelector = `#edit-address-form-${orderId}`;
        
        fields.forEach(field => {
            // Get the component value (map street1 to street)
            const value = components[field === 'street1' ? 'street' : field];
            
            // Create or update the field
            if (!document.getElementById(field + `-${orderId}`)) {
                $('<input>').attr({
                    type: 'hidden',
                    id: field + `-${orderId}`,
                    name: field
                }).appendTo(formSelector);
            }
            document.getElementById(field + `-${orderId}`).value = value;
        });
    }

    function loadGoogleMapsApi(orderId) {
        const script = document.createElement('script');
        script.src = "https://maps.googleapis.com/maps/api/js?key={{getWebConfig('map_api_key')}}&callback=initMapCallback&libraries=places&v=weekly";
        script.defer = true;
        script.async = true;
        document.head.appendChild(script);
    }
    $(document).ready(function() {
        (function(orderId) {
        // Initialize functions
            initShippingLabelSystem();

            function initShippingLabelSystem() {
                // Initialize core functionality
                const shippingLabel = $(this).data('shipping-label') || @json($shippingLabel);
                
                if (!shippingLabel) {
                    loadDispatchDates();
                    getParcel();
                    setupDimensionChangeHandlers();
                }
                setupEventListeners();
            }

            function setupEventListeners() {
                // Print actions
                $('#printPostageLabel-{{ $order?->id }}').on('click', printPostageLabel);
                $('#printPackingSlip-{{ $order?->id }}').on('click', printPackingSlip);
                
                // Button actions
                $('#showPurchaseModal-{{ $order?->id }}').on('click', handlePrintLabelButton);
                $('#show-purchase-label-btn-{{ $order?->id }}').on('click', handlePrintLabelButton);
                $('#printLabel-btn-{{ $order?->id }}').on('click', handlePrintLabelButton);
                $('#purchase-preview-{{ $order?->id }}').on('click', handlePurchasePreview);
                $('#purchase-label-{{ $order?->id }}').on('click', handlePurchaseLabel);
                $('#add-note-{{ $order?->id }}').on('click', addNote);
                
                // Form change events
                $('#dispatchDate-{{ $order?->id }}').on('change', setEstimatedDelivery);
                $('#deliveryService-{{ $order?->id }}').on('change', getSelectedDeliveryService);
                
                // Edit address
                $("#edit-recipient-{{ $order?->id }}").on("click", showAddressModal);
                $("#save-address-btn-{{ $order?->id }}").on("click", saveAddressDetails);
                
                // Modal navigation
                $("#labelConfirmationModal-{{ $order?->id }} .btn-outline-dark").on("click", backToLabelModal);

                $("#edit-dispatch-{{ $order?->id }}").on("click", editDispatch);
                $("#cancel-dispatch-edit-{{ $order?->id }}").on("click", cancelDispatchForm);
                $("#save-dispatch-edit-{{ $order?->id }}").on("click", saveAddressDispatch);

                $('#cancel-recipient-address-{{ $order?->id }}').on('click', closeEditAddressModal);
                $('#close-edit-addressModal-{{ $order?->id }}').on('click', closeEditAddressModal);

            }
            function closeEditAddressModal() {
                $("#editAddressModal-{{ $order?->id }}").modal("hide");
                $("#print-labels-modal-{{ $order?->id }}").modal("show");
            }
            function saveAddressDispatch () {
                // Get the data from the attribute directly instead of using jQuery's .data() cache
                const dispatchFromElement = document.getElementById('dispatchFrom-{{ $order?->id }}');
                let dispatchFrom;
                let dispatchId = "{{ $dispatch->id ?? '' }}";

                try {
                    dispatchFrom = JSON.parse(dispatchFromElement.getAttribute('data-dispatchFrom'));
                } catch (e) {
                    toastr.error('Invalid address data');
                    return;
                }

                $.ajax({
                    url: '{{ route("vendor.update-dispatch-address") }}',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _token: '{{ csrf_token() }}',
                        address: dispatchFrom,
                        dispatch_id: dispatchId,
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success('Dispatch address updated successfully');
                            $("#dispatch-form-container-{{ $order?->id }}").slideUp(300);
                            $("#edit-dispatch-{{ $order?->id }}").text("Edit");

                            if (!dispatchId) {
                                window.location.reload();
                            }

                        } else {
                            toastr.error(response.message || 'Failed to update dispatch address');
                        }
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || 'Failed to update dispatch address');
                    }
                });
            }
            function cancelDispatchForm() {
                // Slide up the form
                $("#dispatch-form-container-{{ $order?->id }}").slideUp(300);
                
                // Reset the edit button text
                $("#edit-dispatch-{{ $order?->id }}").text("Edit");
                
                // Reset form fields to original values (optional)
                const dispatchFrom = @json($dispatchFrom);
                $("#edit-dispatch-address-{{ $order?->id }}").val(dispatchFrom?.street || '');
                $("#edit-dispatch-city-{{ $order?->id }}").val(dispatchFrom?.city || '');
                $("#edit-dispatch-state-{{ $order?->id }}").val(dispatchFrom?.state || '');
                $("#edit-dispatch-zip-{{ $order?->id }}").val(dispatchFrom?.zip || '');
                $("#edit-dispatch-country-{{ $order?->id }}").val(dispatchFrom?.country || '');
            }
            
            function editDispatch(e) {
                e.preventDefault();
                loadGoogleMapsApi({ orderId: '{{ $order?->id }}' });

                $("#dispatch-form-container-{{ $order?->id }}").slideToggle(300);
                
                if ($(this).text().trim() === "Edit") {
                    $(this).html('Close');
                } else {
                    $(this).html('Edit');
                }
            }
            
            function getParcel() {
                if (!'{{ $order?->parcel_id }}') {
                    const parcelDimension = @json($parcelDimension);
                    console.log(parcelDimension);
                    
                    $('#packageWeight-{{ $order?->id }}').val(parcelDimension?.weight || '');
                    $('#packageLength-{{ $order?->id }}').val(parcelDimension?.length || '');
                    $('#packageWidth-{{ $order?->id }}').val(parcelDimension?.width || '');
                    $('#packageHeight-{{ $order?->id }}').val(parcelDimension?.height || '');
                    setTimeout(() => {
                        getDeliveryServiceDetails();
                    }, 1000);
                    return;
                }
                $.ajax({
                    url: '{{ route("vendor.shippo-api.get-parcel") }}',
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        parcelId: '{{ $order?->parcel_id }}',
                    },
                    success: function(response) {
                        if (response.success) {
                            // Populate the parcel details
                            
                            $('#packageWeight-{{ $order?->id }}').val(response.data.weight);
                            $('#packageLength-{{ $order?->id }}').val(response.data.length);
                            $('#packageWidth-{{ $order?->id }}').val(response.data.width);
                            $('#packageHeight-{{ $order?->id }}').val(response.data.height);
                            setTimeout(() => {
                                getDeliveryServiceDetails();
                            }, 1000);
                        } else {
                            toastr.error(response.message || 'Failed to fetch parcel details');
                        }
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || 'Failed to fetch parcel details');
                    }
                });
            }
            function handlePrintLabelButton(e) {
                e.preventDefault();
                
                const shippingLabel = $(this).data('shipping-label') || @json($shippingLabel);
                
                if (shippingLabel && shippingLabel.id) {
                                
                // const shippingLabelId = @json($shippingLabel);
                
                // if (shippingLabelId) {
                    $("#print-labels-modal-{{ $order?->id }}").modal("hide");
                    $("#labelConfirmationModal-{{ $order?->id }}").modal("hide");
                    setTimeout(() => $("#purchaseSuccessModal-{{ $order?->id }}").modal("show"), 500);
                    return;
                }
                $("#print-labels-modal-{{ $order?->id }}").modal("show");
            }

            function handlePurchasePreview(e) {
                e.preventDefault();
                $("#print-labels-modal-{{ $order?->id }}").modal("hide");
                labelConfirmationPreview();
                setTimeout(() => $("#labelConfirmationModal-{{ $order?->id }}").modal("show"), 500);
            }

            function handlePurchaseLabel(e) {
                e.preventDefault();
                const dispatchFrom = @json($dispatchFrom);
                const $button = $(this);
                const originalText = $button.html();
                $button.html('<i class="fa fa-spinner fa-spin"></i> Processing...').prop('disabled', true);

                const startDelivery = $('#estimated-delivery-{{ $order?->id }}').data('start-delivery');
                const endDelivery = $('#estimated-delivery-{{ $order?->id }}').data('end-delivery');
                
                const data = {
                    _token: '{{ csrf_token() }}',
                    order_id: '{{ $order?->id }}',
                    dispatch_detail_id: '{{ $dispatch?->id ?? "" }}',
                    estimated_delivery_start: startDelivery,
                    estimated_delivery_end: endDelivery,
                    shipment_id: $('#deliveryService-{{ $order?->id }} option:selected').data('shipment-id'),
                    rateId: $('#deliveryService-{{ $order?->id }} option:selected').data('rate-id'),
                    delivery_service: $('#deliveryService-{{ $order?->id }}').val(),
                    carrier: $('#deliveryService-{{ $order?->id }} option:selected').data('carrier'),
                    delivery_service_name: $('#deliveryService-{{ $order?->id }} option:selected').data('service-name'),
                    dispatch_date: $('#dispatchDate-{{ $order?->id }}').val(),
                    note_to_buyer: $('#note-{{ $order?->id }}').val(),
                    base_rate: $('#baseRate-{{ $order?->id }}').data('amount'),
                    total_cost: $('#total-{{ $order?->id }}').data('total-cost'),
                    email_notif: $('#emailNotifications-{{ $order?->id }}').is(':checked') ? 1 : 0,
                    package: {
                        type: $('#packageType-{{ $order?->id }}').val(),
                        length: $('#packageLength-{{ $order?->id }}').val(),
                        width: $('#packageWidth-{{ $order?->id }}').val(),
                        height: $('#packageHeight-{{ $order?->id }}').val(),
                        weight: $('#packageWeight-{{ $order?->id }}').val(),
                    },
                    shipment: {
                        toAddress: {
                            name: $('#customerName-{{ $order?->id }}').text(),
                            street1: $('#customerStreet-{{ $order?->id }}').text(),
                            street2: '',
                            city: $('#customerCity-{{ $order?->id }}').text(),
                            state: $('#customerState-{{ $order?->id }}').text(),
                            zip: $('#customerZip-{{ $order?->id }}').text(),
                            country: $('#customerCountry-{{ $order?->id }}').text(),
                            phone: $('#customerPhone-{{ $order?->id }}').text(),
                            email: $('#recipientEmail-{{ $order?->id }}').val() || '{{ $shippingAddress?->email ?? "" }}',
                            validate: true
                        },
                        fromAddress: {
                            name: '{{ $dispatch?->name }}',
                            street1: dispatchFrom?.street,
                            street2: dispatchFrom?.street,
                            city: dispatchFrom?.city,
                            state: dispatchFrom?.state,
                            zip: dispatchFrom?.zip,
                            country: dispatchFrom?.country,
                            phone: '{{ $dispatch?->phone }}',
                            company: '{{ $order->seller->shop->name }}',
                            email: '{{ $order->seller->email }}',
                            validate: true
                        },
                        parcel: {
                            length: $('#packageLength-{{ $order?->id }}').val(),
                            width: $('#packageWidth-{{ $order?->id }}').val(),
                            height: $('#packageHeight-{{ $order?->id }}').val(),
                            distance_unit: 'in',
                            weight: $('#packageWeight-{{ $order?->id }}').val(),
                            mass_unit: 'lb'
                        },
                    }
                };
                
                purchaseShippingLabel(data, $button, originalText);    
            }

            function backToLabelModal() {
                $("#labelConfirmationModal-{{ $order?->id }}").modal("hide");
                setTimeout(() => $("#print-labels-modal-{{ $order?->id }}").modal("show"), 500);
            }

            function showAddressModal() {
                $("#print-labels-modal-{{ $order?->id }}").modal("hide");
                setTimeout(() => {
                    $("#editAddressModal-{{ $order?->id }}").modal("show");
                    loadGoogleMapsApi();
                }, 300);
            }

            function purchaseShippingLabel(data, $button, originalText) {
                $.ajax({
                    url: '{{ route("vendor.orders.store-purchase-shipping-label") }}',
                    type: 'POST',
                    dataType: 'json',
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success('Label purchased successfully');

                            $('#printPostageLabel-{{ $order?->id }}, #printPackingSlip-{{ $order?->id }}').data('shipping-label', response.data)
                                .attr('data-shipping-label', JSON.stringify(response.data));

                            $("#labelConfirmationModal-{{ $order?->id }}").modal("hide");
                            $("#printPackingSlip-{{ $order?->id }}").data('packing-slip', response.data.label_url)
                                .attr('data-packing-slip', response.data.label_url);

                            $("#printLabel-btn-{{ $order?->id }}")
                                .data('shipping-label', response.data)
                                .attr('data-shipping-label', JSON.stringify(response.data));

                            $("#showPurchaseModal-{{ $order?->id }}")
                                .data('shipping-label', response.data)
                                .attr('data-shipping-label', JSON.stringify(response.data));
                                
                            setTimeout(() => $("#purchaseSuccessModal-{{ $order?->id }}").modal("show"), 500);
                        } else {
                            toastr.error(response.message || 'Failed to purchase label');
                        }
                    },
                    error: function(xhr) {
                        $("#labelConfirmationModal-{{ $order?->id }} .btn-outline-dark").click();
                        $button.html(originalText).prop('disabled', false);
                        toastr.error(xhr.responseJSON?.message || 'Failed to purchase label');
                        createShipment();

                    },
                    complete: function() {
                        $button.html(originalText).prop('disabled', false);
                    }
                });
            }
            function createShipment () {
                const dispatchFrom = @json($dispatchFrom);
                
                $('#service-selected-{{ $order?->id }}').empty();

                // Show loading indicator
                showLoadingInServiceSection();
                
                $.ajax({
                    url: '{{ route("vendor.shippo-api.shipment-rates") }}',
                    type: 'GET',
                    data: {
                        _token: '{{ csrf_token() }}',
                        object_id: '{{ $order?->shipment_id }}',
                        toAddress: {
                            name: $('#customerName-{{ $order?->id }}').text(),
                            street1: $('#customerStreet-{{ $order?->id }}').text(),
                            street2: '',
                            city: $('#customerCity-{{ $order?->id }}').text().split(',')[0],
                            state: $('#customerState-{{ $order?->id }}').text(),
                            zip: $('#customerZip-{{ $order?->id }}').text(),
                            country: $('#customerCountry-{{ $order?->id }}').text(),
                            phone: $('#customerPhone-{{ $order?->id }}').text(),
                            email: $('#recipientEmail-{{ $order?->id }}').val() || '{{ $shippingAddress?->email ?? "" }}',
                            validate: true
                        },
                        fromAddress: {
                            name: '{{ $dispatch?->name }}',
                            street1: dispatchFrom?.street,
                            street2: dispatchFrom?.street,
                            city: dispatchFrom?.city,
                            state: dispatchFrom?.state,
                            zip: dispatchFrom?.zip,
                            country: dispatchFrom?.country,
                            phone: '{{ $dispatch?->phone }}',
                            company: '{{ $order->seller->shop->name }}',
                            email: '{{ $order->seller->email }}',
                            validate: true
                        },
                        parcel: {
                            length: $('#packageLength-{{ $order?->id }}').val(),
                            width: $('#packageWidth-{{ $order?->id }}').val(),
                            height: $('#packageHeight-{{ $order?->id }}').val(),
                            distance_unit: 'in',
                            weight: $('#packageWeight-{{ $order?->id }}').val(),
                            mass_unit: 'lb'
                        },
                    },
                    success: function(response) {
                        const data = response;
                        
                            if (!data || data.length === 0) {
                                $('#service-selected-{{ $order?->id }}').html(`
                                    <div class="card-body text-center text-danger">
                                        {{ translate("No shipping rates available for the selected addresses") }}
                                    </div>
                                `);
                                $('#purchase-preview-{{ $order?->id }}').prop('disabled', true);
                                return;
                            }
                            const uniqueRateKeys = new Set();
                            
                            const uniqueRates = data.data.filter(rate => {
                                const key = `${rate.provider}-${rate.servicelevel.name}`;
                                if (uniqueRateKeys.has(key)) {
                                    return false;
                                }
                                uniqueRateKeys.add(key);
                                return true;
                            });

                            const rates = uniqueRates.sort((a, b) => parseFloat(a.amount) - parseFloat(b.amount));
                            let rateOptions = rates.map((rate, index) => {
                                const isSelected = index === 0;
                                return `<option value="${rate.object_id}" 
                                            data-shipment-id="${data.data.shipment_id}"
                                            data-carrier-account="${rate.carrier_account}"
                                            data-service-token="${rate.servicelevel.token}"
                                            data-rate-id="${rate.object_id}"
                                            data-price="${rate.amount}" 
                                            data-estimated="${rate.estimated_days}"
                                            data-carrier="${rate.provider.toLocaleLowerCase()}"
                                            data-service-name="${rate.servicelevel.name}"
                                            data-object="${encodeURIComponent(JSON.stringify(rate))}" 
                                            ${isSelected ? 'selected' : ''}>
                                            ${rate.provider}
                                            ${rate.servicelevel.name}
                                        </option>`;
                            }).join('');

                            $('#deliveryService-{{ $order?->id }}').html(rateOptions);
                            getSelectedDeliveryService();
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || '{{ translate("Failed to fetch shipping rates. Try update customer address") }}');
                        $('#service-selected-{{ $order?->id }}').html(`
                            <div class="card-body text-center text-danger">
                                {{ translate("Failed to fetch shipping rates. Try update customer address") }}
                            </div>
                        `);
                    },
                    complete: function() {
                        $('#purchase-preview-{{ $order?->id }}').prop('disabled', false);
                    }
                });
            }
            function printPostageLabel() {
                const shippingLabel = $('#printPostageLabel-{{ $order?->id }}').data('shipping-label') || @json($shippingLabel);
                if (shippingLabel && shippingLabel.id) {
                    window.open("{{ route('vendor.orders.print-packing-slip', $order?->id) }}", '_blank');
                } else {
                    toastr.error('No shipping label found to print');
                }
            }

            function printPackingSlip() {
                const shippingLabel = $(this).data('packing-slip') || @json($shippingLabel).label_url;
                
                if (shippingLabel || shippingLabel.id) {
                    window.open(shippingLabel, '_blank');
                } else {
                    toastr.error('No packing slip found to print');
                }
            }

            function labelConfirmationPreview() {
                const selectedOption = $('#deliveryService-{{ $order?->id }} option:selected');
                const rate = JSON.parse(decodeURIComponent(selectedOption.data('object')));
                const serviceName = selectedOption.data('service-name') || rate.servicelevel.name;
                const shippingFee = selectedOption.data('price') || rate.amount;

                $('#purchaseingLabel-{{ $order?->id }}')
                    .data('label-name', serviceName)
                    .attr('data-label-name', serviceName)
                    .text(`1 label for ${serviceName}`);
                    
                $('#baseRate-{{ $order?->id }}')
                    .data('amount', shippingFee)
                    .attr('data-amount', shippingFee)
                    .text(`$${parseFloat(shippingFee).toFixed(2)}`);
                    
                $('#total-{{ $order?->id }}')
                    .data('total-cost', shippingFee)
                    .attr('data-total-cost', shippingFee)
                    .text(`$${shippingFee}`);
            }

            function setupDimensionChangeHandlers() {
                // Store previous values to compare against
                let prevValues = {
                    weight: parseFloat($('#packageWeight-{{ $order?->id }}').val()) || 0,
                    length: parseFloat($('#packageLength-{{ $order?->id }}').val()) || 0,
                    width: parseFloat($('#packageWidth-{{ $order?->id }}').val()) || 0,
                    height: parseFloat($('#packageHeight-{{ $order?->id }}').val()) || 0
                };
                
                let dimensionChangeTimeout;
                let isChangingDimensions = false;
                
                const dimensionFields = '#packageWeight-{{ $order?->id }}, #packageLength-{{ $order?->id }}, #packageWidth-{{ $order?->id }}, #packageHeight-{{ $order?->id }}';
                
                $(dimensionFields).on('input', function() {
                    isChangingDimensions = true;
                    clearTimeout(dimensionChangeTimeout);
                    dimensionChangeTimeout = setTimeout(() => {
                        validateAndCallApi();
                        isChangingDimensions = false;
                    }, 2000);
                });
                
                $(dimensionFields).on('blur', function() {
                    if (!isChangingDimensions) {
                        clearTimeout(dimensionChangeTimeout);
                        validateAndCallApi();
                    }
                });
                
                function validateAndCallApi() {
                    // Get current values for validation
                    const currentValues = {
                        weight: parseFloat($('#packageWeight-{{ $order?->id }}').val()) || 0,
                        length: parseFloat($('#packageLength-{{ $order?->id }}').val()) || 0,
                        width: parseFloat($('#packageWidth-{{ $order?->id }}').val()) || 0,
                        height: parseFloat($('#packageHeight-{{ $order?->id }}').val()) || 0
                    };
                    
                    // Validate values
                    if (Object.values(currentValues).some(val => val <= 0)) {
                        return;
                    }
                    
                    // Check if any value has actually changed
                    if (Object.entries(currentValues).every(([key, val]) => val === prevValues[key])) {
                        return;
                    }
                    
                    // Update previous values
                    prevValues = {...currentValues};
                    
                    // Show loading indicator
                    showLoadingInServiceSection();
                    
                    // Call API to get shipping rates
                    getDeliveryServiceDetails();
                }
                
            }
            function showLoadingInServiceSection() {
                $('#service-selected-{{ $order?->id }}').html(`
                    <div class="card-body text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="mt-2">Getting updated shipping rates...</p>
                    </div>
                `);
            }
            function getDeliveryServiceDetails() {
                showLoadingInServiceSection();
                $('#service-selected-{{ $order?->id }}').empty();
                
                const dispatchFrom = @json($dispatchFrom);
                const rate_id = '{{ $order?->rate_id }}';
                const orderData = @json($order);

                $('#service-selected-{{ $order?->id }}').empty();

                // Show loading indicator
                showLoadingInServiceSection();
                if(orderData['details'][0]['product']['delivery_profile']['free_domestic_delivery']){
                    $('#service-selected-{{ $order?->id }}').html(`
                        <div class="card-body text-center">
                            <p class="text-success">{{ translate("Free Shipping") }}</p>
                        </div>
                    `);
                    return true;
                }
                console.log($('#customerCity-{{ $order?->id }}').text().split(' ')[0]);
                
                $.ajax({
                    url: '{{ route("vendor.shippo-api.shipment-rates") }}',
                    type: 'GET',
                    data: {
                        _token: '{{ csrf_token() }}',
                        toAddress: {
                            name: $('#customerName-{{ $order?->id }}').text(),
                            street1: $('#customerStreet-{{ $order?->id }}').text(),
                            street2: '',
                            city: $('#customerCity-{{ $order?->id }}').text().split(' ')[0],
                            state: $('#customerState-{{ $order?->id }}').text(),
                            zip: $('#customerZip-{{ $order?->id }}').text(),
                            country: $('#customerCountry-{{ $order?->id }}').text(),
                            phone: $('#customerPhone-{{ $order?->id }}').text(),
                            email: $('#recipientEmail-{{ $order?->id }}').val() || "{{ $shippingAddress?->email ?? '' }}",
                        },
                        fromAddress: {
                            name: '{{ $dispatch?->name }}',
                            street1: dispatchFrom?.street,
                            street2: dispatchFrom?.street,
                            city: dispatchFrom?.city,
                            state: dispatchFrom?.state,
                            zip: dispatchFrom?.zip,
                            country: dispatchFrom?.country,
                            phone: '{{ $dispatch?->phone }}',
                            company: '{{ $order->seller->shop->name }}',
                            email: '{{ $order->seller->email }}',
                        },
                        parcel: {
                            length: $('#packageLength-{{ $order?->id }}').val(),
                            width: $('#packageWidth-{{ $order?->id }}').val(),
                            height: $('#packageHeight-{{ $order?->id }}').val(),
                            distance_unit: 'in',
                            weight: $('#packageWeight-{{ $order?->id }}').val(),
                            mass_unit: 'lb'
                        },
                    },
                    success: function(response) {
                        const data = response;
                        
                        if (!data || data.length === 0) {
                            $('#service-selected-{{ $order?->id }}').html(`
                                <div class="card-body text-center text-danger">
                                    {{ translate("No shipping rates available for the selected addresses") }}
                                </div>
                            `);
                            $('#purchase-preview-{{ $order?->id }}').prop('disabled', true);
                            return;
                        }
                        
                        if (orderData.shipping_type === 'fixed') {
                            const fixedRate = data.data;
                            const service = fixedRate.delivery_service_ids || '';
                            const formattedService = typeof service === 'string' ? 
                                service.replace(/^\["|"\]$|\\"/g, '').replace(/^\[|\]$/g, '') : 
                                (Array.isArray(service) && service.length > 0 ? service[0] : '');

                            const rateOptions = `<option value="${fixedRate.id}" 
                                data-shipment-id="${fixedRate.id}"
                                data-rate-id="${fixedRate.id}"
                                data-price="${fixedRate.price_one_item}" 
                                data-estimated="${fixedRate.processing_time_type}"
                                data-carrier="${fixedRate.delivery_service_ids}"
                                data-service-name="${fixedRate.profile_name}"
                                data-formatted-service="${formattedService}"
                                data-object="${encodeURIComponent(JSON.stringify(fixedRate))}" 
                                selected>
                                ${fixedRate.profile_name} - ${formattedService}
                            </option>`;
                            
                            $('#deliveryService-{{ $order?->id }}').html(rateOptions);
                            getFixedSelectedDeliveryService();
                            return;
                        }
                        
                        const uniqueRateKeys = new Set();
                        const uniqueRates = data.data.rates.filter(rate => {
                            const key = `${rate.provider}-${rate.servicelevel.name}`;
                            if (uniqueRateKeys.has(key)) {
                                return false;
                            }
                            uniqueRateKeys.add(key);
                            return true;
                        });
                        
                        if (!uniqueRates || uniqueRates.length === 0) {
                            $('#service-selected-{{ $order?->id }}').html(`
                                <div class="card-body text-center text-danger">
                                    {{ translate("No shipping rates available. Try update Deliver To address") }}
                                </div>
                            `);
                            $('#purchase-preview-{{ $order?->id }}').prop('disabled', true);
                            return;
                        }
                        
                        const rates = uniqueRates.sort((a, b) => parseFloat(a.amount) - parseFloat(b.amount));
                        let rateOptions = rates.map((rate, index) => {
                            const isSelected = rate.object_id === rate_id || index === 0;
                            return `<option value="${rate.object_id}" 
                                        data-shipment-id="${rate.shipment_id ?? rate.object_id ?? ''}"
                                        data-carrier-account="${rate.carrier_account}"
                                        data-service-token="${rate.servicelevel.token}"
                                        data-rate-id="${rate.object_id}"
                                        data-price="${rate.amount}" 
                                        data-estimated="${rate.estimated_days}"
                                        data-carrier="${rate.provider.toLocaleLowerCase()}"
                                        data-service-name="${rate.servicelevel.name}"
                                        data-object="${encodeURIComponent(JSON.stringify(rate))}" 
                                        ${isSelected ? 'selected' : ''}>
                                        ${rate.provider} - 
                                        ${rate.servicelevel.name}
                                    </option>`;
                        }).join('');

                        $('#deliveryService-{{ $order?->id }}').html(rateOptions);
                        getSelectedDeliveryService();
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || xhr.responseJSON?.error || '{{ translate("Failed to fetch shipping rates. Try update Deliver To address") }}');
                        $('#service-selected-{{ $order?->id }}').html(`
                            <div class="card-body text-center text-danger">
                                {{ translate("Failed to fetch shipping rates. Try update Deliver To address") }}
                            </div>
                        `);
                    },
                    complete: function() {
                        $('#purchase-preview-{{ $order?->id }}').prop('disabled', false);
                    }
                });
            }
            
            function getFixedSelectedDeliveryService() {
                const selectedOption = $('#deliveryService-{{ $order?->id }} option:selected');
                if (!selectedOption.length) return;
                
                const rate = JSON.parse(decodeURIComponent(selectedOption.data('object')));
                const formattedService = selectedOption.data('formatted-service') || '';
                const fee = rate.charge_type === 'Free delivery' ? 'Free' : '$' + rate.price_one_item;

                $('#service-selected-{{ $order?->id }}').html(`
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <div class="font-weight-bold">${rate.profile_name} - ${formattedService}</div>
                                <div class="text-muted">${rate.processing_time_type} days</div>
                            </div>
                            <div class="h4 mb-0">${fee}</div>
                        </div>
                        <div class="text-muted small">${formatAttributes(rate.attributes)}</div>
                    </div>
                `);
                setEstimatedDelivery();
            }
            function getSelectedDeliveryService() {
                const selectedOption = $('#deliveryService-{{ $order?->id }} option:selected');
                if (!selectedOption.length) return;
                
                const rate = JSON.parse(decodeURIComponent(selectedOption.data('object')));
                
                $('#service-selected-{{ $order?->id }}').html(`
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <div class="font-weight-bold">${rate.provider} - ${rate.servicelevel.name}</div>
                                <div class="text-muted">${rate.duration_terms}</div>
                            </div>
                            <div class="h4 mb-0">$${rate.amount}</div>
                        </div>
                        <div class="text-muted small">${formatAttributes(rate.attributes)}</div>
                    </div>
                `);
                setEstimatedDelivery();
            }
            
            function formatAttributes(attributes) {
                if (!attributes) return '';
                if (!Array.isArray(attributes)) return attributes;
                
                return attributes
                    .map(attr => attr === 'BESTVALUE' ? 'BestValue' : attr)
                    .join(', ')
                    .replace(/, ([^,]*)$/, ' and $1');
            }

            function setEstimatedDelivery() {
                const selectedDispatchDate = $('#dispatchDate-{{ $order?->id }}').val();
                const estimatedDays = $('#deliveryService-{{ $order?->id }} option:selected').data('estimated');

                let startDate;
                
                if (selectedDispatchDate) {
                    startDate = new Date(selectedDispatchDate);
                    startDate.setDate(startDate.getDate() + 1);
                } else {
                    startDate = new Date();
                    startDate.setDate(startDate.getDate() + 4);
                }
                
                const startDay = startDate.getDate();
                const startMonth = startDate.toLocaleString('default', { month: 'short' });
                
                if (estimatedDays) {
                    const endDate = new Date(startDate);
                    endDate.setDate(startDate.getDate() + parseInt(estimatedDays));
                    
                    const endDay = endDate.getDate();
                    const endMonth = endDate.toLocaleString('default', { month: 'short' });
                    
                    // Format and store dates
                    $('#estimated-delivery-{{ $order?->id }}')
                        .text(startMonth === endMonth ? 
                            `${startDay}-${endDay} ${startMonth}` : 
                            `${startDay} ${startMonth}-${endDay} ${endMonth}`)
                        .data('start-delivery', startDate.toISOString().split('T')[0])
                        .data('end-delivery', endDate.toISOString().split('T')[0])
                        .attr('data-start-delivery', startDate.toISOString().split('T')[0])
                        .attr('data-end-delivery', endDate.toISOString().split('T')[0]);
                } else {
                    $('#estimated-delivery-{{ $order?->id }}')
                        .text('Delivery date not available')
                        .removeData('start-delivery')
                        .removeData('end-delivery')
                        .removeAttr('data-start-delivery')
                        .removeAttr('data-end-delivery');
                }
            }

            function addNote(e) {
                e.preventDefault();
                $("#note-form-container-{{ $order?->id }}").slideToggle(300);
                
                if ($(this).text().trim() === "Add note") {
                    $(this).html('<i class="tio-door mr-1"></i> Close note');
                } else {
                    $(this).html('<i class="tio-add mr-1"></i> Add note');
                }
            }

            function loadDispatchDates() {
                const startDate = new Date();
                startDate.setDate(startDate.getDate() + 3);
                
                const dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 
                        'July', 'August', 'September', 'October', 'November', 'December'];
                
                $('#dispatchDate-{{ $order?->id }} option:not(:first)').remove();
                
                for (let i = 0; i < 5; i++) {
                    const currentDate = new Date(startDate);
                    currentDate.setDate(startDate.getDate() + i);
                    
                    const dayOfWeek = dayNames[currentDate.getDay()];
                    const dayOfMonth = String(currentDate.getDate()).padStart(2, '0');
                    const month = monthNames[currentDate.getMonth()];
                    
                    const formattedDate = `${dayOfWeek} ${dayOfMonth} ${month}`;
                    const dateValue = currentDate.toISOString().split('T')[0];
                    
                    $('#dispatchDate-{{ $order?->id }}').append(new Option(formattedDate, dateValue, i === 0, i === 0));
                }
            }
            
            function saveAddressDetails() {
                const name = $('#recipientName-{{ $order?->id }}').val().trim();
                const email = $('#recipientEmail-{{ $order?->id }}').val().trim();
                const phone = $('#recipientPhone-{{ $order?->id }}').val().trim();
                const addressElement = document.getElementById('recipientAddress-{{ $order?->id }}');
                const addressText = addressElement.value.trim();
                const placeId = $('#google_address_place_id-{{ $order?->id }}').val();
                
                let addressData = {};
                if (addressElement.hasAttribute('data-recipientAddress') && addressElement.value) {
                    try {
                        const dataAddress = addressElement.getAttribute('data-recipientAddress');
                        addressData = JSON.parse(dataAddress.replace(/\s*(\w+):\s*/g, '"$1":'));
                    } catch (e) {
                        console.error('Error parsing address data:', e);
                    }
                }
                
                if (!name) {
                    toastr.error('Please enter recipient name');
                    return;
                }
                
                if (!addressText) {
                    toastr.error('Please enter a valid address');
                    return;
                }
                
                const formData = {
                    _token: '{{ csrf_token() }}',
                    order_id: '{{ $order?->id }}',
                    shipping_type: 'shipping',
                    name: name,
                    email: email,
                    phone: phone,
                    address: addressData.street,
                    city: addressData.city || '',
                    state: addressData.state || '',
                    zip: addressData.zip || '',
                    country: addressData.country || ''
                };
                
                $.ajax({
                    url: '{{ route("vendor.orders.address-update-api") }}',
                    type: 'POST',
                    dataType: 'json',
                    data: formData,
                    success: function(response) {
                        if (response.message) {
                            toastr.success('Recipient address updated successfully');
                            
                            // Update customer details in the UI
                            $('#customerName-{{ $order?->id }}').text(name);
                            $('#customerEmail-{{ $order?->id }}').text(email);
                            $('#customerPhone-{{ $order?->id }}').text(phone);
                            $('#customerStreet-{{ $order?->id }}').text(formData.address);
                            $('#customerCity-{{ $order?->id }}').text(formData.city);
                            $('#customerZip-{{ $order?->id }}').text(formData.zip);
                            $('#customerState-{{ $order?->id }}').text(formData.state);
                            $('#customerCountry-{{ $order?->id }}').text(formData.country);
                            
                            switchModals();
                        } else {
                            toastr.error(response.message || 'Failed to update recipient address');
                        }
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || 'Failed to update recipient address');
                    }
                });
            }
            
            function switchModals() {
                $("#editAddressModal-{{ $order?->id }}").modal("hide");
                setTimeout(() => {
                    $("#print-labels-modal-{{ $order?->id }}").modal("show");
                    getDeliveryServiceDetails();
                }, 1000);
            }

        })('{{ $order->id }}'); // Pass the current order ID to the IIFE
    });
</script>
@endpush