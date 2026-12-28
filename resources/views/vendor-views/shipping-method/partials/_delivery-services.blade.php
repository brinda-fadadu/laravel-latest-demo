<div class="form-group mb-4 mt-2" id="api-delivery-services">
    <div class="row">
        <div class="col-md-4 mb-3 mb-md-0">
            <label class="label">{{ translate('Delivery services') }} <span class="text-danger">*</span></label>
            <small class="text-muted mb-2 d-block">{{translate('Buyers can choose these at checkout.')}} <a href="#">{{translate('Service details')}}</a></small>
        </div>
        <div class="col-md-8">
            <div class="accordion" id="accordionDeliveryServices">
                @foreach ($deliveryServices->results as $index => $delivery_services)
                    <div class="card">
                        <div class="card-header" id="heading{{ $index }}">
                            <h2 class="mb-0">
                                <button class="btn btn-link btn-block text-left" type="button" data-toggle="collapse" 
                                        data-target="#collapse{{ $index }}" 
                                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" 
                                        aria-controls="collapse{{ $index }}">
                                    {{translate($delivery_services->carrier_name)}}
                                </button>
                            </h2>
                        </div>

                        <div id="collapse{{ $index }}" class="collapse {{ $index === 0 ? 'show' : '' }}" 
                                aria-labelledby="heading{{ $index }}" data-parent="#accordionDeliveryServices">
                            <div class="card-body">
                                @foreach ($delivery_services->service_levels as $service)
                                    <div class="service-item mb-3 pb-3 border-bottom">
                                        <div class="row align-items-center">
                                            <div class="col-12 col-sm-9 mb-2 mb-sm-0">
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" name="services[]" id="service_{{ $service->service_code }}" value="{{ $service->service_code }}" checked>
                                                    <label class="custom-control-label fw-medium" for="service_{{ $service->service_code }}">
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