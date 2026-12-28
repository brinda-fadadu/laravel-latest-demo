@push('css_or_js')
<style>
    .delivery-services-box {
        border: 1px solid #e2e5ec;
        border-radius: 5px;
        padding: 15px;
    }
    
    .service-item {
        margin-bottom: 10px;
    }
    
    .service-header {
        font-weight: 600;
        margin-bottom: 15px;
    }
    
    .delivery-info-box {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    
    .delivery-location {
        font-size: 12px;
        color: #677788;
    }
    
    .delivery-time {
        text-align: right;
        font-size: 12px;
    }
</style>
@endpush

<div class="modal fade" id="deliveryProfileModal" tabindex="-1" aria-labelledby="deliveryProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="modal-title" id="exampleModalLabel">{{ translate('Edit Delivery Profile') }}</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card-body">
                <p>{{translate('We use these settings to calculated postage costs and estimated delivery dates for buyers. Learn about')}} 
                    <a href="#">{{translate('delivery settings')}}</a> {{translate('and')}} 
                    <a href="#">{{translate('estimated delivery dates')}}</a>.
                </p>
                
                <div class="mb-3">
                    <p>{{translate('Keep in mind,')}} <strong>11</strong> {{translate('active listings use this profile.')}}</p>
                </div>

                <form method="post">
                    @csrf
                    <div class="form-group mb-4">
                        <div class="row">
                            <div class="col-lg-4 mb-3 mb-lg-0">
                                <label>{{ translate('Postage Prices') }} <span class="text-danger">*</span></label>
                                <p class="text-muted mb-2">{{ translate('Let us calculate them or enter fixed prices yourself') }}</p>
                            </div>
                            <div class="col-lg-8">
                                <select name="postage_price_type" class="form-control mb-3" id="postage_price_type">
                                    <option value="calculated">{{ translate('Let us calculate them or enter fixed prices yourself') }}</option>
                                    <option value="fixed">{{ translate("I'll enter fixed prices manually") }}</option>
                                </select>
                                <p class="text-muted small mt-2">
                                    {{ translate('Shoppers will see prices based on their location and the weight and dimensions of the listing.') }}
                                    <a href="#" class="text-primary">{{ translate('How it works') }}</a>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-4">
                        <div class="row">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="label">{{ translate('Profile name') }} <span class="text-danger">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <select name="postage_price" class="form-control mb-3">
                                    <option value="1" selected>{{ translate('free_delivery') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-4">
                        <div class="row">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="label">{{ translate('Origin postal code') }} <span class="text-danger">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" name="postal_code" value="{{ $shipping->postal_code ?? '13P 3J3' }}" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group mb-4">
                        <div class="row">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="label">{{ translate('Processing Time') }} <span class="text-danger">*</span></label>
                                <p class="text-muted mb-2 small">
                                    <a href="#" class="text-primary">{{ translate('How much time') }}</a>
                                    {{ translate('do you need to prepare and put it in the post? Keep in mind, when items ship faster, they\'re more likely to buy items that dispatch quickly.') }}
                                </p>
                            </div>
                            <div class="col-md-8">
                                <select name="processing_time_preset" class="form-control mb-3">
                                    <option>{{ translate('Custom range') }}</option>
                                    <option>{{ translate('1-2 business days') }}</option>
                                    <option>{{ translate('3-5 business days') }}</option>
                                    <option>{{ translate('1-2 weeks') }}</option>
                                </select>

                                <div class="row align-items-center mb-3">
                                    <div class="col-5 col-sm-4">
                                        <select name="min_processing_time" class="form-control">
                                            <option>1</option>
                                            <option>2</option>
                                            <option>3</option>
                                        </select>
                                    </div>
                                    <div class="col-2 col-sm-1 text-center px-0">
                                        <span>-</span>
                                    </div>
                                    <div class="col-5 col-sm-4">
                                        <select name="max_processing_time" class="form-control">
                                            <option>1</option>
                                            <option>2</option>
                                            <option>3</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="d-flex mb-3">
                                    <div class="custom-control custom-radio mr-3">
                                        <input type="radio" id="days" name="time_unit" value="days" class="custom-control-input" checked>
                                        <label class="custom-control-label" for="days">{{ translate('Days') }}</label>
                                    </div>
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="weeks" name="time_unit" value="weeks" class="custom-control-input">
                                        <label class="custom-control-label" for="weeks">{{ translate('Weeks') }}</label>
                                    </div>
                                </div>

                                <p class="text-muted small mb-4">
                                     {!! translate("Your shop's order processing schedule is set to include: Monday-Friday, and no bank holidays.") !!}
                                </p>
                                
                                <!-- Delivery service section -->
                                <div class="form-group mb-4 delivery_service">
                                    <label for="delivery_service">{{ translate('Delivery Service') }}</label>
                                    <select name="delivery_service" class="form-control">
                                        <option value="">{{ translate('Select delivery service') }}</option>
                                        <option value="Pick Up">{{ translate('Pick Up') }}</option>
                                        <option value="Local Carrier">{{ translate('Local Carrier') }}</option>
                                        <option value="Other">{{ translate('Other') }}</option>
                                    </select>
                                </div>

                                <!-- What you'll charge section -->
                                <div class="form-group mb-4 charge_type">
                                    <label for="charge_type">{{ translate("What_you_will_charge") }}</label>
                                    <select name="charge_type" class="form-control">
                                        <option value="Free Delivery">{{ translate('Free delivery') }}</option>
                                        <option value="Fixed price">{{ translate('Fixed price') }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    @include('vendor-views.shipping-method.partials._delivery-services', [
                        'delivery_services' => $deliveryServices
                    ])
                    <div class="form-group mb-4">
                        <div class="row">
                            <div class="col-lg-4 mb-3 mb-lg-0">
                                <label>{{ translate('Free Delivery') }} <span class="text-muted">({{ translate('Optional') }})</span></label>
                                <p class="text-muted mb-2">{{ translate('Do you offer buyers a free delivery option?') }}</p>
                            </div>
                            <div class="col-lg-8">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="free_domestic" name="free_domestic" checked>
                                    <label class="custom-control-label" for="free_domestic">{{ translate('Free domestic delivery') }}</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-md-row justify-content-between mt-4">
                        <a href="" class="btn btn--light mb-3 mb-md-0">
                            {{ translate('Cancel') }}
                        </a>

                        <button type="submit" name="save_type" value="save" class="btn btn--primary rounded-pill">
                            {{ translate('Save Profile') }}
                            <span class="badge badge-light rounded-pill">{{ translate('affects_11_listings') }}</span>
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
        // Add any JavaScript needed for form functionality
    });
</script>
@endpush
