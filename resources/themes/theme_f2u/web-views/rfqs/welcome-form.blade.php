@push('css_or_js')
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.css') }}" rel="stylesheet">
    <link href="{{ dynamicAsset(path: 'public/assets/select2/css/select2.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/file-upload.css') }}" />
@endpush
<x-modal id="wholesaleBuyerInfoModal" title="{{ translate('wholesale_Buyer_Information') }}" size="modal-xl">
    <x-slot name="body">
        <p class="mb-4">{{ translate('create_your_first_request') }}</p>
        <form
              class="post-form text-start"
              action="{{ route('sourcing.rfqs.store') }}"
              method="POST"
              enctype="multipart/form-data" id="post-form">
            @csrf
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <h5 class="mb-0 fs-16 font-bold">{{ translate('Post Your Request') }}</h5>
            </div>
            <div class="card p-3">
                <div class="card-body">
                    <div class="form-system-language-form" id="post-form-div">
                        <div class="row mb-3">
                            <div class="col-sm-12 col-md-6">
                                <label class="title-color" for="product_name">
                                    {{ translate('Product_Name') }}
                                </label>
                                <input type="text" class="form-control" name="product_name" id="product_name"
                                       placeholder="{{ translate('What are you looking for') }}"
                                       value="{{ old('product_name') }}" required>
                            </div>

                            <div class="col-sm-12 col-md-6">
                                <label class="title-color" for="date_required">
                                    {{ translate('respond_by') }}
                                </label>

                                <x-flatpickr
                                             date-format="m/d/Y"
                                             placeholder="Date Required"
                                             value="{{ old('date_required') }}"
                                             name="date_required"
                                             id="date_required" />
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-12 col-md-6">
                                <div class="row">
                                    <div class="col-sm-12 col-md-7">
                                        <label class="title-color" for="product_name">
                                            {{ translate('Sourcing_Quantity') }}
                                        </label>
                                        <input type="text" class="form-control" name="qty" id="qty"
                                               placeholder="{{ translate('Enter the amount you need') }}"
                                               value="{{ old('qty') }}" required>
                                    </div>
                                    <div class="col-sm-12 col-md-5">
                                        <label class="title-color" for="qty_type">&nbsp;</label>
                                        <select class="custom-select" name="qty_type" id="qty_type"
                                                data-placeholder="{{ translate('Select Quantity Type') }}">
                                            @foreach (units() as $unit)
                                                <option
                                                        value={{ $unit }}
                                                        {{ old('qty_type') == $unit ? 'selected' : '' }}>
                                                    {{ $unit }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                            </div>
                            <div class="col-sm-12 col-md-6">
                                <label class="title-color" for="frequency">
                                    {{ translate('Frequency') }}
                                </label>
                                <select class="custom-select" name="frequency" id="frequency"
                                        data-placeholder="{{ translate('Select Frequency') }}">
                                    <option value="daily" {{ old('frequency') === 'daily' ? 'selected' : '' }}>Daily
                                    </option>
                                    <option value="weekly" {{ old('frequency') === 'weekly' ? 'selected' : '' }}>Weekly
                                    </option>
                                    <option value="monthly" {{ old('frequency') === 'monthly' ? 'selected' : '' }}>
                                        Monthly</option>
                                    <option value="quarterly" {{ old('frequency') === 'quarterly' ? 'selected' : '' }}>
                                        Quarterly</option>
                                    <option value="annually" {{ old('frequency') === 'annually' ? 'selected' : '' }}>
                                        Annually</option>
                                    <option value="one_time" {{ old('frequency') === 'one_time' ? 'selected' : '' }}>
                                        One
                                        Time</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group pt-4">
                            <label class="title-color"
                                   for="detailed_requirements">{{ translate('detailed_requirements') }} <span
                                      class="text-danger">*</span></label>
                            <textarea name="detailed_requirements" class="summernote-wholesale" id="detailed_requirements"
                                      data-error="{{ translate('Please provide detailed requirements') }}"
                                      required>{{ old('detailed_requirements') }}
                                </textarea>
                            <div class="invalid-feedback" id="detailed_requirements-error"></div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12 col-md-4">
                                <div class="form-group">
                                    <div class="file-uploader">
                                        <label for="multiFileUploader">
                                            <i class="fa-solid fa-cloud-arrow-up text-dark"></i>
                                            <p>Click to browse</p>
                                        </label>
                                        <input type="file" class="fileUploader position-absolute visibility-hidden"
                                               name="multiple_files[]" id="multiFileUploader"
                                               accept=".jpg,.jpeg,.png,.gif,.mp4,.mov,.wmv,.avi,.mkv,.webm" multiple />
                                        <div class="preview-files">
                                            <div class="row justify-content-start px-3"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center gap-3 mt-3 mx-1">
                <button type="submit" class="btn btn--primary px-5">{{ translate('Create Now') }}</button>
            </div>
        </form>
    </x-slot>
</x-modal>
@push('script')
    <script src="{{ theme_asset(path: 'assets/front-end/js/country-picker-init.js') }}"></script>
    <script src="{{ dynamicAsset('public/assets/select2/js/select2.min.js') }}"></script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.js') }}"></script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/vendor/post-add.js') }}"></script>
    <script src="{{ theme_asset(path: 'assets/front-end/js/file-uploader.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/vendor/bs-custom-file-input/dist/bs-custom-file-input.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            const isLoggedIn = {!! Illuminate\Support\Js::from(auth('customer')->check()) !!};

            // Default values
            let hasSourcingRequests = false;
            let isWholesaleBuyer = false;

            @if(auth('customer')->check())
                hasSourcingRequests = {!! Illuminate\Support\Js::from(auth('customer')->user()->sourcingRfqs()->exists()) !!};
                isWholesaleBuyer = {!! Illuminate\Support\Js::from(auth('customer')->user()->is_wholesale_buyer) !!};
            @endif

            if (!hasSourcingRequests && isWholesaleBuyer) {
                $('#wholesaleBuyerInfoModal').modal('show');
            }

            // Initialize Summernote
            $('.summernote-wholesale').summernote({
                height: 200,
                callbacks: {
                    onChange: function(contents) {
                        validateDetailedRequirements();
                    }
                }
            });

            // Form validation
            $('#post-form').on('submit', function(e) {
                let isValid = true;

                if (!validateDetailedRequirements()) {
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            });

            function validateDetailedRequirements() {
                const content = $('.summernote-wholesale').summernote('code');
                const strippedContent = content.replace(/<[^>]*>/g, '').trim();
                const errorElement = $('#detailed_requirements-error');

                if (!strippedContent) {
                    errorElement.text($('#detailed_requirements').data('error')).show();
                    $('#detailed_requirements').closest('.form-group').addClass('has-error');
                    return false;
                } else {
                    errorElement.hide();
                    $('#detailed_requirements').closest('.form-group').removeClass('has-error');
                    return true;
                }
            }
        });
    </script>
@endpush

