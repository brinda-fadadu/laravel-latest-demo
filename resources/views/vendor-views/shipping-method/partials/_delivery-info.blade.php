@push('css_or_js')
<style>
    .label-sheet {
        width: 280px;
        /* 2 inches (2 * 96px) */
        height: 192px;
        /* 2 inches (2 * 96px) */
        border: 1px solid #ccc;
        margin: 10px auto;
        position: relative;
    }

    .label-half {
        width: 50%;
        height: 100%;
        float: left;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: bold;
        color: #999;
        border-right: 2px dashed #ccc;
    }

    .label-half:last-child {
        border-right: none;
    }

    .sheet-size {
        text-align: center;
        font-size: 14px;
        color: #555;
        margin-top: 5px;
    }

    label {
        text-transform: none;
    }

    .card-header {
        display: block;
    }
</style>
@endpush
<div class="card">
    <div class="card-header px-3">
        <div class="row align-items-center">
            <div class="col-md-6 col-12 mb-2 mb-md-0">
                <h4 class="mb-0 d-flex align-items-center gap-2">
                    <img width="22" src="{{dynamicAsset(path: 'public/assets/back-end/img/delivery.png')}}" alt="">
                    {{translate('dispatching_from')}}
                </h4>
            </div>
            <div class="col-md-6 col-12 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                <h4 class="mb-2 mb-md-0">
                    {{translate('label_Preferences')}}
                </h4>
                <button type="button" class="btn btn--primary py-1 px-6" id="dispatch-detail-save-btn">
                    {{translate('save')}}
                </button>
            </div>
        </div>
    </div>
    <div class="card-body">
        <form id="dispatch-detail-form">
            @csrf
            <input type="hidden" name="id" value="{{ $dispatchDetail?->id ?? '' }}">
            <div class="row">
                <div class="col-lg-6 col-md-12 mb-4">
                    <div class="form-group">
                        <label for="name" class="">{{translate('full_Name')}}</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Ex. John Doe" value="{{ $dispatchDetail?->name ?? '' }}">
                    </div>
                    <div class="form-group">
                        @php
                        $address = $dispatchDetail?->address ? json_decode($dispatchDetail->address, true) : [];
                        $street = $address['street'] ?? '';
                        $city = $address['city'] ?? '';
                        $state = $address['state'] ?? '';
                        $zip = $address['zip'] ?? '';
                        $country = $address['country'] ?? '';
                        $addressParts = array_filter([$street, $city, $state, $zip, $country], function($part) {
                        return !empty($part);
                        });
                        $fullAddress = implode(', ', $addressParts);
                        @endphp
                        <label for="address" class="">{{translate('address')}}</label>
                        <input type="text" id="address" name="address" class="form-control" placeholder="Ex. 123 Main Street, City, State, Zip Code"
                            data-address="{{ $dispatchDetail?->address }}"
                            value="{{ $fullAddress ?? '' }}">
                        <input type="text" class="form-control" name="google_place_id" id="google_place_id" hidden value=""></input>
                    </div>
                    <div class="form-group">
                        <label for="phone" class="">{{translate('phone_Number')}}</label>
                        <input type="text" id="phone" name="phone" class="form-control" placeholder="Ex. (123) 456-7890" value="{{ $dispatchDetail?->phone ?? '' }}">
                    </div>
                </div>

                <div class="col-lg-6 col-md-12">
                    <div class="form-group mb-4">
                        <h4>Pre-filled calculated postage labels</h4>
                        <p class="text-muted">
                            {{ translate('we_can_pre_fill_lables_for_calculated_dispatching_orders_with_mall_class_weight_and_dimensions') }}.
                            {{ translate('you_can_make_edits_before_printing') }}
                        </p>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="radio" name="prefilled" id="prefilled" value="0" {{ $dispatchDetail?->prefilled == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="prefilled1">
                                {{ translate('pre_fill_labels_for_me') }}
                            </label>
                        </div>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="radio" name="prefilled" id="prefilled2" value="1" {{ $dispatchDetail?->prefilled == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="prefilled2">
                                {{ translate("i'_ll_fill_labels_out_manually") }}
                            </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <h4>Download labels</h4>
                        <p class="text-muted">
                            {{ translate('choose_how_to_download_and_print_postage_labels') }}.
                        </p>
                        <div class="row">
                            <div class="col-sm-12 col-md-4 mb-3">
                                <h5>{{ translate('format') }}</h5>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="radio" name="format" id="format1" value="1" {{ $dispatchDetail?->format == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="format1">
                                        {{ translate('1_label_per_page') }}
                                    </label>
                                </div>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="radio" name="format" id="format2" value="2" {{ $dispatchDetail?->format == 2 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="format2">
                                        {{ translate('2_labels_per_page') }}
                                    </label>
                                </div>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="radio" name="format" id="format3" value="3" {{ $dispatchDetail?->format == 3 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="format3">
                                        {{ translate('label_printers') }}
                                    </label>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-6 d-flex flex-column align-items-center">
                                <div class="label-sheet">
                                    <div class="row m-0 h-100 w-100">
                                        <div class="col-6 label-half" id="label-half-1">{{ $dispatchDetail?->format }}</div>
                                        <div class="col-6 label-half"></div>
                                    </div>
                                </div>
                                <div class="sheet-size">8.5 in x 11 in</div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h4>{{ translate('order_details') }}</h4>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="order_details_flag" id="order_details_flag" {{ $dispatchDetail?->order_details_flag ? 'checked' : '' }}>
                            <label class="form-check-label" for="order_details_flag">
                                {{ translate('when_I_print_postage_labels,_include_order_details_for_my_reference') }}.
                                {{ translate('these_details_appear_outside_the_label_area') }}.
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@push('script')
<script>
    $(document).ready(function() {
        const $form = $('#dispatch-detail-form');
        const $saveButton = $('#dispatch-detail-save-btn');
        const $addressInput = $('#address');
        const $formatInputs = $('input[name="format"]');
        const action = "{{ route('vendor.business-settings.shipping-method.store-dispatch-detail') }}";

        $form.on('submit', function(e) {
            e.preventDefault();
        });
        $addressInput.on('blur', function() {
            const addressValue = $(this).val().trim();
            const dataAddressAttr = $(this).attr('data-address');

            if (!dataAddressAttr) return;

            // Parse JSON string into an object
            let dataAddress;
            try {
                dataAddress = JSON.parse(dataAddressAttr);
            } catch (e) {
                console.error("Invalid data-address JSON:", e);
                return;
            }

            // Collect values into an array for comparison
            const elements = Object.values(dataAddress).map(e => e.trim()).filter(e => e);

            let matchCount = 0;
            elements.forEach(element => {
                if (addressValue.includes(element)) {
                    matchCount++;
                }
            });

            // If fewer than half match, clear the attribute
            if (matchCount < elements.length / 2) {
                $(this).removeAttr('data-address');
            } else {
                $(this).attr('data-address', JSON.stringify(dataAddress));
            }
        });
        $saveButton.on('click', function(e) {
            e.preventDefault();

            if ($form[0].checkValidity()) {
                $form.removeClass('was-validated');

                const formData = new FormData($form[0]);
                const addressElement = document.getElementById('address');

                // Check if data-address attribute exists
                if (addressElement.hasAttribute('data-address') && addressElement.value) {
                    try {
                        // Get the data-address attribute value
                        const dataAddress = addressElement.getAttribute('data-address');
                        const addressData = JSON.parse(dataAddress.replace(/\s*(\w+):\s*/g, '"$1":'));

                        // Replace the address field with parsed data
                        formData.set('address', JSON.stringify(addressData));
                    } catch (e) {
                        console.error('Error parsing address data:', e);
                    }
                }

                $.ajax({
                    url: action,
                    type: 'POST',
                    data: new URLSearchParams(formData).toString(),
                    beforeSend: function() {
                        $saveButton.prepend('<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>');
                        $saveButton.prop('disabled', true);
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                        } else {
                            toastr.error(response.errors[0].message);
                        }
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON.message || 'An error occurred while saving.');
                    },
                    complete: function() {
                        $saveButton.text('Save');
                        $saveButton.prop('disabled', false);
                        return false;
                    }
                });

                return false;
            } else {
                $form.addClass('was-validated');
            }
        });
        $formatInputs.on('change', function() {
            const selectedFormat = $(this).val();
            $('#label-half-1').text(selectedFormat);
        });
    });
    async function initMap() {
        const CONFIGURATION = {
            "ctaTitle": "Checkout",
            "mapOptions": {
                "center": {
                    "lat": 37.4221,
                    "lng": -122.0841
                },
                "fullscreenControl": true,
                "mapTypeControl": false,
                "streetViewControl": true,
                "zoom": 11,
                "zoomControl": true,
                "maxZoom": 22,
                "mapId": ""
            },
            "mapsApiKey": "AIzaSyCi13kIXghPduvQuzRIneh9WVBZ61W3-T8",
            "capabilities": {
                "addressAutocompleteControl": true,
                "mapDisplayControl": false,
                "ctaControl": false
            }
        };
        const input = document.getElementById("address");

        const options = {
            componentRestrictions: {
                country: ["us", "ca"]
            },
            strictBounds: false,
        };

        const autocomplete = new google.maps.places.Autocomplete(input, options);
        autocomplete.addListener("place_changed", function(event) {
            let place = autocomplete.getPlace();

            if (!place.geometry) {
                Swal.fire({
                    icon: "error",
                    title: "Invalid Address",
                    text: "No details available for this address. Please select a valid location.",
                });
                return;
            }

            // Get the input value to match the order
            const inputValue = input.value.trim();
            const inputParts = inputValue.split(',').map(part => part.trim());

            // Extract address components
            let streetNum = "",
                street = "",
                subpremise = "",
                city = "",
                state = "",
                zip = "",
                country = "";

            place.address_components.forEach(component => {
                const types = component.types;

                if (types.includes('street_number')) {
                    streetNum = component.long_name;
                }
                if (types.includes('route')) {
                    street = component.long_name;
                }
                if (types.includes('subpremise')) {
                    subpremise = component.long_name;
                }
                if (types.includes('locality')) {
                    city = component.long_name;
                }
                if (types.includes('administrative_area_level_1')) {
                    state = component.short_name;
                }
                if (types.includes('postal_code')) {
                    zip = component.long_name;
                }
                if (types.includes('country')) {
                    country = component.short_name;
                }
            });

            if (!['United States', 'US'].includes(country)) {
                Swal.fire({
                    icon: "error",
                    title: "Unsupported Country",
                    text: "Currently, only addresses in the United States and Canada are supported.",
                });
                input.value = "";
                return;
            }

            if (!zip) {
                Swal.fire({
                    icon: "error",
                    title: "Zipcode Required",
                    text: "Please select an address that includes a zipcode/postal code.",
                });
                input.value = "";
                return;
            }

            if (!city || !state) {
                Swal.fire({
                    icon: "error",
                    title: "City and State Required",
                    text: "Please select an address that includes both city and state.",
                });
                input.value = "";
                return;
            }

            if (!street) {
                Swal.fire({
                    icon: "error",
                    title: "Street Address Required",
                    text: "Please select an address that includes a street address.",
                });
                input.value = "";
                return;
            }

            // Format complete address in correct order: Street, Subpremise, City, State Zip, Country
            const fullStreet = streetNum ? `${streetNum} ${street}` : street;
            const streetWithSubpremise = subpremise ? `${fullStreet} ${subpremise}` : fullStreet;
            const formattedAddress = `${streetWithSubpremise}, ${city}, ${state} ${zip}, ${country}`;

            // Update input to match the formatted order
            input.value = formattedAddress;
            input.setAttribute("data-address", JSON.stringify({
                street: `${fullStreet} ${subpremise}`,
                city: city,
                state: state,
                zip: zip,
                country: country,
            }));

            Swal.fire({
                title: "Is this your address?",
                html: `<strong>${formattedAddress}</strong><br><br>Do you want to proceed?`,
                showCancelButton: true,
                confirmButtonText: "Yes, save it",
                cancelButtonText: "No, select again",
                returnFocus: false,
            }).then((result) => {
                if (result.value) {
                    let placeIdField = document.getElementById("google_place_id");
                    placeIdField.value = place.place_id || "";

                    if (!document.getElementById("street1")) {
                        $('<input>').attr({
                            type: 'hidden',
                            id: 'street1',
                            name: 'street1'
                        }).appendTo('#dispatch-detail-form');
                    }
                    document.getElementById("street1").value = fullStreet;

                    if (!document.getElementById("subpremise")) {
                        $('<input>').attr({
                            type: 'hidden',
                            id: 'subpremise',
                            name: 'subpremise'
                        }).appendTo('#dispatch-detail-form');
                    }
                    document.getElementById("subpremise").value = subpremise;

                    if (!document.getElementById("city")) {
                        $('<input>').attr({
                            type: 'hidden',
                            id: 'city',
                            name: 'city'
                        }).appendTo('#dispatch-detail-form');
                    }
                    document.getElementById("city").value = city;

                    if (!document.getElementById("state")) {
                        $('<input>').attr({
                            type: 'hidden',
                            id: 'state',
                            name: 'state'
                        }).appendTo('#dispatch-detail-form');
                    }
                    document.getElementById("state").value = state;

                    if (!document.getElementById("zip")) {
                        $('<input>').attr({
                            type: 'hidden',
                            id: 'zip',
                            name: 'zip'
                        }).appendTo('#dispatch-detail-form');
                    }
                    document.getElementById("zip").value = zip;

                    if (!document.getElementById("country")) {
                        $('<input>').attr({
                            type: 'hidden',
                            id: 'country',
                            name: 'country'
                        }).appendTo('#dispatch-detail-form');
                    }
                    document.getElementById("country").value = country;
                }
            });
        });
    }
</script>
<script src="https://maps.googleapis.com/maps/api/js?key={{getWebConfig('map_api_key')}}&loading=async&libraries=places&callback=initMap"></script>
@endpush