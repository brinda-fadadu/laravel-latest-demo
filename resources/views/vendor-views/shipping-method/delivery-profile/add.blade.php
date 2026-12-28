@push('css_or_js')
<style>
    .custom-radio-btn input[type="radio"] {
        display: none;
    }

    .custom-radio-btn label {
        border: 1px solid #e7eaf3;
        border-radius: 3px;
        padding: 10px 15px;
        width: 100%;
        cursor: pointer;
    }

    .custom-radio-btn input[type="radio"]:checked+label {
        background-color: #f5f8fe;
        border-color: #377dff;
    }

    .custom-radio-btn .recommended-badge {
        position: absolute;
        top: -8px;
        right: 20px;
        background: #377dff;
        color: white;
        font-size: 10px;
        padding: 1px 8px;
        border-radius: 10px;
    }
</style>
@endpush
<div class="modal fade" id="addProfileModal" tabindex="-1" aria-labelledby="addProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="modal-title" id="exampleModalLabel">{{ translate('Create Delivery Profile') }}</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">
                    {{ translate('We use these settings to calculate postage costs and estimated delivery dates for buyers.') }}
                    <a href="#" class="text-primary">{{ translate('Learn about delivery settings') }}</a> {{ translate('and') }}
                    <a href="#" class="text-primary">{{ translate('estimated delivery dates') }}</a>.
                </p>

                <form method="post">
                    @csrf
                    <!-- Postage prices section -->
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

                    <!-- Processing time section -->
                    <div class="form-group mb-4">
                        <div class="row">
                            <div class="col-lg-4 mb-3 mb-lg-0">
                                <label>{{ translate('Processing Time') }} <span class="text-danger">*</span></label>
                                <p class="text-muted mb-2">
                                    <a href="#" class="text-primary">{{ translate('How much time') }}</a>
                                    {{ translate('do you need to prepare and put it in the post? Keep in mind, when items ship faster, they\'re more likely to buy items that dispatch quickly.') }}
                                </p>
                            </div>
                            <div class="col-lg-8">
                                <select id="processing_time_preset" name="processing_time_preset" class="form-control mb-3" >
                                    <option value="custom">{{ translate('Custom range') }}</option>
                                    <option value="1_2_days">{{ translate('1-2 business days') }}</option>
                                    <option value="3_5_days">{{ translate('3-5 business days') }}</option>
                                    <option value="1_2_weeks">{{ translate('1-2 weeks') }}</option>
                                </select>
                                
                                <p class="text-muted small mb-4">
                                    {!! translate("Your shop's order processing schedule is set to include: Monday-Friday, and no bank holidays.") !!}
                                </p>
                                
                                <div class="row align-items-center mb-3" id="processing_time_custom_range">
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
                                    <div class="d-flex col-12 my-3">
                                        <div class="custom-control custom-radio mr-3">
                                            <input type="radio" id="days" name="processing_unit" value="days" class="custom-control-input" checked>
                                            <label class="custom-control-label" for="days">{{ translate('Days') }}</label>
                                        </div>
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="weeks" name="processing_unit" value="weeks" class="custom-control-input">
                                            <label class="custom-control-label" for="weeks">{{ translate('Weeks') }}</label>
                                        </div>
                                    </div>
                                </div>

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

                    <!-- Api delivery services -->
                    @include('vendor-views.shipping-method.partials._delivery-services', [
                        'delivery_services' => $deliveryServices
                    ])

                    <div class="dropdown-divider"></div>

                    <!-- Profile name section -->
                    <div class="form-group my-4">
                        <div class="row">
                            <div class="col-lg-4 mb-3 mb-lg-0">
                                <label>{{ translate('Profile Name') }} <span class="text-danger">*</span></label> 
                            </div>
                            <div class="col-lg-8">
                                <input type="text" name="profile_name" class="form-control" placeholder="{{ translate('Name of the profile') }}" required>
                            </div>
                        </div>
                    </div>

                    <!-- Free delivery section -->
                    <div class="form-group mb-4">
                        <div class="row">
                            <div class="col-lg-4 mb-3 mb-lg-0">
                                <label>{{ translate('Free Delivery') }} <span class="text-muted">({{ translate('Optional') }})</span></label>
                                <p class="text-muted mb-2">{{ translate('Do you offer buyers a free delivery option?') }}</p>
                            </div>
                            <div class="col-lg-8">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="free_domestic" name="free_domestic">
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