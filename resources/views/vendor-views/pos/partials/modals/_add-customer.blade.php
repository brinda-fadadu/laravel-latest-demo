<div class="modal fade" id="add-customer" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ translate('add_new_customer') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('vendor.customer.add') }}" method="post" id="customer-form">
                    @csrf
                    <input type="hidden" name="referred_by" value="{{ auth('seller')->id() }}">
                    <div class="row pl-2">
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label class="input-label">{{ translate('email') }}<span
                                        class="input-label-secondary text-danger">*</span></label>
                                <input 
                                    type="email" 
                                    name="email" 
                                    class="form-control" 
                                    value="{{ old('email') }}"
                                    placeholder="{{ translate('ex').': ex@example.com' }}" 
                                    required
                                    onblur="checkIfCustomerExists({field: 'email'})"
                                >
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label class="input-label">{{ translate('phone') }}<span
                                        class="input-label-secondary text-danger">*</span></label>
                                <div class="mb-3">
                                    <input 
                                        class="form-control form-control-user phone-input-with-country-picker"
                                        type="tel" 
                                        id="phone" 
                                        value="{{old('phone')}}"
                                        placeholder="{{ translate('enter_phone_number') }}" 
                                        required
                                        onblur="checkIfCustomerExists({field: 'phone'})"
                                    >
                                    <div class="">
                                        <input type="text" class="country-picker-phone-number w-50" value="{{old('phone')}}" name="phone" hidden  readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row pl-2">
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label class="input-label">{{ translate('first_name') }} <span
                                        class="input-label-secondary text-danger">*</span></label>
                                <input type="text" name="f_name" class="form-control" value="{{ old('f_name') }}"
                                       placeholder="{{ translate('first_name') }}" required>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label class="input-label">{{ translate('last_name') }}
                                    <span class="input-label-secondary text-danger">*</span></label>
                                <input type="text" name="l_name" class="form-control" value="{{ old('l_name') }}"
                                       placeholder="{{ translate('last_name') }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="row pl-2">
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label class="input-label">{{ translate('country') }}</label>
                                <select name="country" class="form-control js-select2-custom" data-live-search="true">
                                    @foreach($countries as $country)
                                        <option value="{{ $country['name'] }}">{{ $country['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label class="input-label">{{ translate('state') }}</label>
                                <input type="text" name="state" class="form-control" value="{{ old('state') }}"
                                       placeholder="{{ translate('state') }}">
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label class="input-label">{{ translate('city') }}</label>
                                <input type="text" name="city" class="form-control" value="{{ old('city') }}"
                                       placeholder="{{ translate('city') }}">
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label class="input-label">{{ translate('zip_code') }}</label>
                                @if($zipCodes)
                                    <select name="zip" class="form-control js-select2-custom" data-live-search="true">
                                        @foreach($zipCodes as $code)
                                            <option
                                                value="{{ $code->zipcode }}">{{ $code->zipcode }}</option>
                                        @endforeach
                                    </select>
                                @else
                                <input type="text" name="zip_code" class="form-control"
                                       value="{{ old('zip_code') }}" placeholder="{{ translate('zip_code') }}">
                                @endif
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="input-label">{{ translate('address') }}</label>
                                <input type="text" name="address" class="form-control" value="{{ old('address') }}"
                                       placeholder="{{ translate('address') }}">
                            </div>
                        </div>
                    </div>
                    <div class="row pl-2">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="business_name"
                                    class="mb-2 text-capitalize">{{translate('business_name')}} </label>
                                <input type="text" class="form-control" id="business_name" name="business_name"
                                    value="{{ old('business_name') }}" placeholder="{{ translate('business_name') }}">
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-end">
                        <button type="submit" id="submit_new_customer"
                                class="btn btn--primary">{{ translate('submit') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script>
        function checkIfCustomerExists(form) {
            let email = $('input[name="email"]').val();
            let phone = $('input[name="phone"]').val();
            let values = form.field === 'email' ? {email: email} : {phone: phone};

            $.get({
                url: '{{ route("vendor.customer.check-customer-exists") }}',
                data: values,
                success: function (data) {
                    if(data.data.customerInList) {
                        swal.fire({
                            title: `${data.data.customer?.name} {{ __('already exists in your customer list!') }}`,
                            type: 'warning',
                            showCloseButton: true,
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: '{{ translate("OK") }}',
                        });

                        if(form.field === 'email') {
                            $('input[name="email"]').val('');
                        } else {
                            $('input[name="phone"]').val('');
                            $('#phone').val('');
                        }

                        return;
                    }

                    if (data.data.customerExists) {
                        swal.fire({
                            title: `${data.data.customer?.name} {{ __('already exists!') }}`,
                            text: '{{ translate("would_You_Like_To_Add_Them_To_Your_Customer_List") }}',
                            type: 'warning',
                            showCloseButton: true,
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: '{{ translate("Yes") }}',
                        }).then((result) => {
                            if (result.value) {
                                $.post({
                                    url: '{{ route("vendor.customer.add-to-list") }}',
                                    data: values,
                                    success: function (response) {
                                        $('#add-customer').modal('hide');
                                        let customer = response.data.data.customer;
                                        $('#customer-form').reset();
                                        toastr.success('{{ translate("customer_added_to_your_list") }}');          
                                    }
                                });
                            }
                        });
                    }
                }
            });
        }
    </script>
@endpush
