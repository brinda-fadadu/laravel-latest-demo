@php
    $label = $label ?? ($profile->profile_name ?? translate('Delivery Profile'));
@endphp
@push('css_or_js')
<style>
    .input-with-price {
        position: relative;
    }
    .input-with-price input {
        padding-left: 3.5rem;
    }
    .input-with-price .price {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        color: #6c757d;
        padding-right: 0.5rem;
        border-right: 1px solid #e9ecef;
    }
</style>
@endpush
<?php
    $deliveryServiceIds = [];
    if (isset($profile) && $profile->delivery_service_ids) {
        if (is_string($profile->delivery_service_ids)) {
            $deliveryServiceIds = json_decode($profile->delivery_service_ids, true) ?? [];
        } elseif (is_array($profile->delivery_service_ids)) {
            $deliveryServiceIds = $profile->delivery_service_ids;
        }
    }
?>
<div class="modal fade" id="deliveryProfileModal-{{ $profile?->id }}" tabindex="-1" aria-labelledby="deliveryProfileModalLabel-{{ $profile?->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="modal-title" id="exampleModalLabel-{{ $profile?->id }}">{{ translate($label) }}</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card-body">
                <p class="text-muted">{{translate('We use these settings to calculated postage costs and estimated delivery dates for buyers. Learn about')}} 
                    <a href="#">{{translate('delivery settings')}}</a> {{translate('and')}} 
                    <a href="#">{{translate('estimated delivery dates')}}</a>.
                </p>
                
                @if($form_type == 'edit')
                <div class="mb-3 mt-2">
                    <p>{{translate('Keep in mind,')}} <strong>{{ $profile->listings }}</strong> {{translate('active listings use this profile.')}}</p>
                </div>
                @endif
                <form method="post" class="delivery-profile-form" id="profile-form-{{ $profile?->id }}">
                    @csrf
                    <input type="hidden" name="affects_listings" value="{{ $profile->listings ?? 0 }}">
                    <div class="form-group mb-3 mt-5">
                        <div class="row">
                            <div class="col-lg-4 mb-3 mb-lg-0">
                                <label>{{ translate('Postage Prices') }} <span class="text-danger">*</span></label>
                                <p class="text-muted mb-2">{{ translate('Let us calculate them or enter fixed prices yourself') }}</p>
                            </div>
                            <div class="col-lg-8">
                                <select name="postage_price_type" class="form-control mb-3" id="postage_price_type-{{ $profile?->id }}">
                                    <option value="calculated" {{ isset($profile) && $profile->postage_price_type == 'calculated' ? 'selected' : '' }}>{{ translate('Let us calculate them') }}</option>
                                    <option value="fixed" {{ isset($profile) && $profile->postage_price_type == 'fixed' ? 'selected' : '' }}>{{ translate("I'll enter fixed prices manually") }}</option>
                                </select>
                                <p class="text-muted small mt-2">
                                    {{ translate('Shoppers will see prices based on their location and the weight and dimensions of the listing.') }}
                                    <a href="#" class="text-primary">{{ translate('How it works') }}</a>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <div class="row">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="label">{{ translate('Profile name') }} <span class="text-danger">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <input name="profile_name" class="form-control mb-3" value="{{ $profile->profile_name ?? '' }}"/>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-3" >
                        <div class="row">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="label">{{ translate('Origin_zip_code') }} <span class="text-danger">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" name="origin_postal_code" id="origin_postal_code-{{ $profile?->id }}" value="{{ $profile->origin_postal_code ?? $shipping->origin_postal_code ?? '' }}" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <div class="row">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="label">{{ translate('Processing Time') }} <span class="text-danger">*</span></label>
                                <p class="text-muted mb-2 small">
                                    <a href="#" class="text-primary">{{ translate('How much time') }}</a>
                                    {{ translate('do you need to prepare and put it in the post? Keep in mind, when items ship faster, they\'re more likely to buy items that dispatch quickly.') }}
                                </p>
                            </div>
                            <div class="col-md-8">
                                <select name="processing_time_type" id="processing_time_type-{{ $profile?->id }}" class="form-control mb-3">
                                    <option value="custom" {{ isset($profile) && $profile->processing_time_type == 'custom' ? 'selected' : '' }}>{{ translate('Custom range') }}</option>
                                    <option value="1-2 days" {{ isset($profile) && $profile->processing_time_type == '1-2 days' ? 'selected' : '' }}>{{ translate('1-2 business days') }}</option>
                                    <option value="3-5 days" {{ isset($profile) && $profile->processing_time_type == '3-5 days' ? 'selected' : '' }}>{{ translate('3-5 business days') }}</option>
                                    <option value="1-2 weeks" {{ isset($profile) && $profile->processing_time_type == '1-2 weeks' ? 'selected' : '' }}>{{ translate('1-2 weeks') }}</option>
                                </select>

                                <div class="row align-items-center mb-3" id="processing_time_custom_range-{{ $profile?->id }}">
                                    <div class="col-5 col-sm-4">
                                        <input type="number" min="1" name="processing_time_min" id="processing_time_min-{{ $profile?->id }}" value="{{ $profile->processing_time_min ?? '' }}" class="form-control" />
                                    </div>
                                    <div class="col-2 col-sm-1 text-center px-0">
                                        <span>-</span>
                                    </div>
                                    
                                    <div class="col-5 col-sm-4">
                                        <input type="number" min="2" name="processing_time_max" id="processing_time_max-{{ $profile?->id }}" value="{{ $profile->processing_time_max ?? '' }}" class="form-control" />
                                    </div>
                                    <div class="d-flex col-12 my-3">
                                        <div class="custom-control custom-radio mr-3">
                                            <input type="radio" id="days-{{ $profile?->id }}" name="processing_unit" value="days" class="custom-control-input" {{ !isset($profile) || $profile->processing_unit == 'days' ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="days-{{ $profile?->id }}">{{ translate('Days') }}</label>
                                        </div>
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="weeks-{{ $profile?->id }}" name="processing_unit" value="weeks" class="custom-control-input" {{ isset($profile) && $profile->processing_unit == 'weeks' ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="weeks-{{ $profile?->id }}">{{ translate('Weeks') }}</label>
                                        </div>
                                    </div>
                                </div>

                                <p class="text-muted small mb-4">
                                    {!! translate("Your shop's order processing schedule is set to include: Monday-Friday, and no bank holidays.") !!}
                                </p>
                                <div class="row" id="delivery_service_div-{{ $profile?->id }}">
                                    <div class="col-md-8 col-sm-12 mb-3 mb-sm-0">
                                        <div class="form-group mb-4 delivery_service">
                                            <label for="delivery_service-{{ $profile?->id }}">{{ translate('Delivery Service') }}</label>
                                            <select name="delivery_service" id="delivery_service-{{ $profile?->id }}" class="form-control" required>
                                                <option value="">{{ translate('Select delivery service') }}</option>
                                                <option value="Pick Up" {{ in_array("Pick Up", $deliveryServiceIds) ? 'selected' : '' }}>{{ translate('Pick Up') }}</option>
                                                <option value="Local Carrier" {{ in_array("Local Carrier", $deliveryServiceIds) ? 'selected' : '' }}>{{ translate('Local Carrier') }}</option>
                                                <option value="Other" {{ in_array("Other", $deliveryServiceIds) ? 'selected' : '' }}>{{ translate('Other') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" id="charge_type_div-{{ $profile?->id }}">
                                    <div class="col-md-8 col-sm-12 mb-3 mb-sm-0">
                                        <div class="form-group mb-4 charge_type">
                                            <label for="charge_type-{{ $profile?->id }}">{{ translate("What_you_will_charge") }}</label>
                                            <select name="charge_type" id="charge_type-{{ $profile?->id }}" class="form-control">
                                                <option value="Free delivery" {{ isset($profile) && $profile->charge_type == 'Free delivery' ? 'selected' : '' }}>{{ translate('Free delivery') }}</option>
                                                <option value="Fixed price" {{ isset($profile) && $profile->charge_type == 'Fixed price' ? 'selected' : '' }}>{{ translate('Fixed price') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" id="delivery_price-{{ $profile?->id }}" {{ isset($profile) && $profile->charge_type != 'Fixed price' ? 'hidden' : '' }} >
                                    <div class="col-md-4 col-sm-8 mb-3 mb-sm-0">
                                        <div class="form-group mb-4">
                                            <label for="price_one_item-{{ $profile?->id }}">{{ translate('One item') }}</label>
                                            <div class="input-with-price">
                                                <input type="number" name="price_one_item" id="price_one_item-{{ $profile?->id }}" class="form-control" 
                                                value="{{ isset($profile) ? $profile->price_one_item : '' }}">
                                                <span class="price">USD</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-8 mb-3 mb-sm-0">
                                        <div class="form-group mb-4">
                                            <label for="price_add_item-{{ $profile?->id }}">{{ translate('Additional item') }}</label>
                                            <div class="input-with-price">
                                                <input type="number" name="price_add_item" id="price_add_item-{{ $profile?->id }}" class="form-control" 
                                                value="{{ isset($profile) ? $profile->price_add_item : '' }}">
                                                <span class="price">USD</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-3 mt-2" id="api-delivery-services-{{ $profile?->id }}">
                        <div class="row">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="label">{{ translate('Delivery services') }} <span class="text-danger">*</span></label>
                                <small class="text-muted mb-2 d-block">{{translate('Buyers can choose these at checkout.')}} <a href="#">{{translate('Service details')}}</a></small>
                            </div>
                            <div class="col-md-8">
                                <div class="accordion" id="accordionDeliveryServices-{{ $profile?->id }}">
                                    @foreach ($deliveryServices->results as $index => $delivery_services)
                                        <div class="card">
                                            <div class="card-header d-flex justify-content-between" id="heading{{ $index }}-{{ $profile?->id }}">
                                                <h2 class="mb-0">
                                                    <button class="btn btn-link btn-block text-left" type="button" data-toggle="collapse" 
                                                            data-target="#collapse{{ $index }}-{{ $profile?->id }}" 
                                                            aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" 
                                                            aria-controls="collapse{{ $index }}-{{ $profile?->id }}">
                                                        {{translate($delivery_services->carrier_name)}}
                                                    </button>
                                                </h2>
                                                <div class="form-check form-check-inline">
                                                    <input type="checkbox" class="form-check-input select-all-delivery-services" 
                                                        id="{{ $index }}-{{ $profile?->id }}" 
                                                        data-service-profile-id="{{ $index }}-{{ $profile?->id }}"
                                                        {{ collect($delivery_services->service_levels)->pluck('token')->diff($deliveryServiceIds)->isEmpty() ? 'checked' : '' }}>   
                                                    <label class="form-check-label" for="{{ $index }}-{{ $profile?->id }}">
                                                        Select All
                                                    </label>
                                                </div>
                                            </div>
                                            <div id="collapse{{ $index }}-{{ $profile?->id }}" class="collapse {{ $index === 0 ? 'show' : '' }}" 
                                                    aria-labelledby="heading{{ $index }}-{{ $profile?->id }}" data-parent="#accordionDeliveryServices-{{ $profile?->id }}">
                                                <div class="card-body">
                                                    @foreach ($delivery_services->service_levels as $service)
                                                        <div class="service-item mb-3 pb-3 border-bottom">
                                                            <div class="row align-items-center">
                                                                <div class="col-12 col-sm-9 mb-2 mb-sm-0">
                                                                    <div class="custom-control custom-checkbox">
                                                                        <input class="custom-control-input delivery_service_ids-{{ $index }}-{{ $profile?->id }}" type="checkbox" name="delivery_service_ids[]" 
                                                                               id="service_{{ $service->service_code }}-{{ $profile?->id }}" value="{{ $service->service_code }}" 
                                                                               {{ ($form_type == 'create') || (isset($profile) && isset($deliveryServiceIds) && is_array($deliveryServiceIds) && in_array($service->service_code, $deliveryServiceIds)) ? 'checked' : '' }}>
                                                                        <label class="custom-control-label fw-medium" for="service_{{ $service->service_code }}-{{ $profile?->id }}">
                                                                            {{translate($service->name)}}
                                                                        </label>
                                                                    </div>
                                                                    <div class="ms-4 mt-2">
                                                                        <small class="text-muted fst-italic">{{translate($service->description)}}</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12 col-sm-3 text-end">
                                                                    <span class="small text-muted me-1">{{translate('Next Day')}}</span>
                                                                    <span class="small text-muted">
                                                                        {{translate($service->is_domestic ? 'Domestic' : 'International')}}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="divider mb-4"></div>

                    <div class="form-group mb-3" id="domestic-delivery-{{ $profile?->id }}" {{ isset($profile) && $profile->postage_price_type == 'fixed' ? 'hidden' : '' }}>
                        <div class="row">
                            <div class="col-lg-4 mb-3 mb-lg-0">
                                <label>{{ translate('Free delivery') }} <span class="small text-muted">({{ translate('Optional') }})</span></label>
                                <p class="small text-muted mb-2">{{ translate('Want to offer buyers a free delivery option?') }}</p>
                            </div>
                            <div class="col-lg-8">
                                <div class="custom-control custom-checkbox">
                                    <input type="hidden" name="free_domestic_delivery" value="0">
                                    <input type="checkbox" class="custom-control-input" id="free_domestic_delivery-{{ $profile?->id }}" name="free_domestic_delivery" 
                                           value="1" {{ isset($profile) && (bool)$profile->free_domestic_delivery === true ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="free_domestic_delivery-{{ $profile?->id }}">{{ translate('Free domestic delivery') }}</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-md-row justify-content-between mt-4">
                        <a href="" class="btn btn--light mb-3 mb-md-0">
                            {{ translate('Cancel') }}
                        </a>

                        <button type="button" name="save_type" value="{{ $form_type == 'edit' ? 'update' : 'save' }}" id="save-profile-{{ $profile?->id }}" class="btn btn-dark rounded-pill">
                            {{ $form_type == 'edit' ? translate('Update Profile') : translate('Save Profile') }}
                            @if($form_type == 'edit')
                                <span class="badge badge-light rounded-pill text-lowercase">{{ translate('affects') }} {{ $profile->listings }} {{ translate('listings') }}</span>
                            @endif
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@push('script')
<script>
    $(document).ready(function() {
        // Cache selectors
        const $profileId = '{{ $profile?->id }}';
        const $form = $(`#profile-form-${$profileId}`);
        const $processingTimeType = $(`#processing_time_type-${$profileId}`);
        const $postagePriceType = $(`#postage_price_type-${$profileId}`);
        const $dometicDelivery = $(`#domestic-delivery-${$profileId}`);
        const $processingTimeCustomRange = $(`#processing_time_custom_range-${$profileId}`);
        const $apiDeliveryServices = $(`#api-delivery-services-${$profileId}`);
        const $deliveryServiceDiv = $(`#delivery_service_div-${$profileId}`);
        const $chargeTypeDiv = $(`#charge_type_div-${$profileId}`);
        const $deliveryService = $(`#delivery_service-${$profileId}`);
        const $chargeType = $(`#charge_type-${$profileId}`);
        const $deliveryServiceIds = $(`.delivery_service_ids-${$profileId}`);
        const $processingTimeMax = $(`#processing_time_max-${$profileId}`);
        const $processingTimeMin = $(`#processing_time_min-${$profileId}`);
        const $deliveryPrice = $(`#delivery_price-${$profileId}`);
        const formType = '{{ $form_type }}';
        const actionUrl = "{{ $form_type == 'edit' ? route('vendor.business-settings.shipping-method.update-delivery-profile', $profile?->id) : route('vendor.business-settings.shipping-method.store-delivery-profile') }}";

        const urlParams = new URLSearchParams(window.location.search);
        const editProfileId = urlParams.get('edit_profile');
        const productId = urlParams.get('product_id');
        
        toggleDeliveryPrice();

        if (editProfileId) {
            // Open the edit modal for this profile
            setTimeout(() => {
                $(`#deliveryProfileModal-${editProfileId}`).modal('show');
            }, 500); // Small delay to ensure DOM is ready
        }
        $('.select-all-delivery-services').on('change', function() {
            const serviceProfileId = $(this).data('service-profile-id');
            const isChecked = $(this).is(':checked');
            $(`.delivery_service_ids-${serviceProfileId}`).prop('checked', isChecked);
        });
        // Form submission
        $(`#save-profile-${$profileId}`).on('click', function(e) {
            e.preventDefault();
            
            // Process processing time values
            if ($processingTimeType.val() !== 'custom') {
            const parts = $processingTimeType.val().split('-');
            const min = parts[0].trim();
            const maxParts = parts[1].trim().split(' ');
            const max = maxParts[0];
            const unit = maxParts[1] === 'days' ? 'days' : 'weeks';
            
            $processingTimeMin.val(min);
            $processingTimeMax.val(max);
                $(`[name="processing_unit"][value="${unit}"]`).prop('checked', true);
            }
            
            // Set disabled states based on postage price type
            const isFixed = $postagePriceType.val() === 'fixed';
            $deliveryService.prop('disabled', !isFixed);
            $chargeType.prop('disabled', !isFixed);
            $deliveryServiceIds.prop('disabled', isFixed);
            
            // Set prices to zero if charge type is Free delivery
            if ($chargeType.val() === 'Free delivery') {
                $(`#price_one_item-${$profileId}`).val(0);
                $(`#price_add_item-${$profileId}`).val(0);
            }
            
            // Show confirmation dialog
            Swal.fire({
                title: formType === 'edit' ? '{{ translate("Update Profile") }}' : '{{ translate("Save Profile") }}',
                text: formType === 'edit' 
                ? '{{ translate("Are you sure you want to update this delivery profile?") }}'
                : '{{ translate("Are you sure you want to create this delivery profile?") }}',
                type: 'question',
                showCancelButton: true,
                cancelButtonColor: 'var(--c2)',
                confirmButtonColor: 'var(--c1)',
                confirmButtonText: formType === 'edit' ? '{{ translate("Yes, update it!") }}' : '{{ translate("Yes, save it!") }}',
                cancelButtonText: '{{ translate("No, cancel") }}',
                reverseButtons: true
            }).then((result) => {
                if (result.value) {
                // Add loading state to button
                const $button = $(`#save-profile-${$profileId}`);
                const loadingText = '<i class="fa fa-circle-notch fa-spin"></i> ' + 
                (formType === 'edit' ? '{{ translate("Updating...") }}' : '{{ translate("Saving...") }}');
                const originalText = $button.html();
                $button.html(loadingText).prop('disabled', true);
                
                // Submit form
                $.ajax({
                url: actionUrl,
                type: 'POST',
                data: $form.serialize(),
                success: function(response) {
                    if (response) {
                    toastr.success(formType === 'edit' 
                    ? '{{ translate("Profile updated successfully") }}'
                    : '{{ translate("Profile created successfully") }}'
                    );
                    $(`#deliveryProfileModal-${$profileId}`).modal('hide');
                    
                    // Handle UI update
                    const profile = response.data;
                    const processingTimeText = profile?.processing_time_type === 'custom' ? 
                    `${profile?.processing_time_min}-${profile?.processing_time_max} ${profile?.processing_unit}` : 
                    profile?.processing_time_type;
                    
                    if (formType === 'edit') {
                    // Update existing row
                    const $row = $(`#profile-row-{{ $profile?->id }}`);
                    $row.find('td:eq(0)').html(`
                    <span class="d-block text-body">
                        ${profile.profile_name}
                        <span class="badge badge-${profile.postage_price_type == 'fixed' ? 'light text-secondary' : 'secondary'} shadow rounded-pill text-capitalize">
                        ${profile.delivery_type || ''}
                        ${profile.postage_price_type}
                        </span>
                    </span>
                    `); 
                    $row.find('td:eq(1)').html(`<span class="d-block text-body">${processingTimeText}</span>`);
                    $row.find('td:eq(2)').html(`<span class="d-block text-body">${profile.affects_listings || '0'}</span>`);

                    if (productId) {
                        window.location.href = `/vendor/products/update/${productId}`;
                    }
                    } else {
                    // Reload page for new row
                    setTimeout(() => window.location.reload(), 1000);
                    }
                    } else {
                    toastr.error('{{ translate("Something went wrong") }}');
                    }
                },
                error: function(xhr) {
                    toastr.error(xhr.responseJSON?.message || '{{ translate("An error occurred. Please try again.") }}');
                    
                    // Focus on first error field
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                    for (const field in errors) {
                    if (Object.hasOwnProperty.call(errors, field)) {
                    const input = $(`[name="${field}"]`);   
                    input.focus().addClass('is-invalid');
                    
                    input.one('input', function() {
                        if ($(this).val().trim()) $(this).removeClass('is-invalid');
                    });
                    
                    break;
                    }
                    }
                    }
                },
                complete: function() {
                    // Restore button state
                    $button.html(originalText).prop('disabled', false);
                }
                });
                }
            });
        });

        // Handle processing time inputs
        $processingTimeMin.on('input', function() {
            const min = parseInt($(this).val()) || 1;
            const max = parseInt($processingTimeMax.val()) || 2;
            
            if (min >= max) $processingTimeMax.val(min + 1);
        });

        $processingTimeMax.on('input', function() {
            const max = parseInt($(this).val()) || 2;
            const min = parseInt($processingTimeMin.val()) || 1;
            
            if (max <= min) $processingTimeMin.val(max - 1);
        });

        $chargeType.on('change', function() {
            toggleDeliveryPrice();
        });
        // Toggle visibility based on selections
        function toggleVisibility() {
            $processingTimeCustomRange.toggle($processingTimeType.val() === 'custom');

            if ($postagePriceType.val() === 'calculated') {
                $dometicDelivery.removeAttr('hidden');
            } else {
                $dometicDelivery.attr('hidden', true);
            }
            const isCalculated = $postagePriceType.val() === 'calculated';
            $apiDeliveryServices.toggle(isCalculated);
            $deliveryServiceDiv.toggle(!isCalculated);
            $chargeTypeDiv.toggle(!isCalculated);
            $deliveryService.prop('disabled', isCalculated);
            $chargeType.prop('disabled', isCalculated);
        }

        function toggleDeliveryPrice() {
            const isFixed = $chargeType.val() === 'Fixed price';
            if (isFixed) {
                $deliveryPrice.removeAttr('hidden');
            } else {
                $deliveryPrice.attr('hidden', true);
            }
        }
        // Initialize form state and event handlers
        toggleVisibility();
        $processingTimeType.change(toggleVisibility);
        $postagePriceType.change(toggleVisibility);
    });
</script>
@endpush
