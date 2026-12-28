<div class="row mt-20">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header px-3">
                <div class="row align-items-center">
                    <div class="col-lg-4">
                        <h4>{{ translate('delivery_Profiles') }}</h4>
                    </div>
                    <div class="col-lg-8 mt-3 mt-lg-0 d-flex flex-wrap gap-3 justify-content-lg-end">
                        <button type="button" class="btn btn--primary py-1 px-4" data-toggle="modal" data-target="#deliveryProfileModal-">
                            <span class="text">{{ translate('add_Profile') }}</span>
                        </button>
                        @include('vendor-views.shipping-method.partials._form',[
                            'delivery_services' => $deliveryServices,
                            'profile' => null,
                            'form_type' => 'create',
                            'label' => 'Create Delivery Profile'
                        ])
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="profiles-table"
                        class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100 text-start">
                        <thead class="thead-light thead-50 text-capitalize">
                            <tr>
                                <th>{{ translate('title') }}</th>
                                <th class="text-center text-capitalize">{{ translate('processing_Tiime') }}</th>
                                <th class="text-center text-capitalize">{{ translate('listings') }}</th>
                                <th class="text-center text-capitalize"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($delivery_profiles as $profile)
                                <tr id="profile-row-{{ $profile->id }}">
                                    <td>
                                        <span class="d-block text-body">
                                            {{ $profile->profile_name }}
                                            <span class="badge badge-{{ $profile->postage_price_type == 'fixed' ? 'light text-secondary' : 'secondary' }} shadow rounded-pill text-capitalize">
                                                {{ $profile->delivery_type }}
                                                {{ $profile->postage_price_type }}
                                            </span>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="d-block text-body">
                                            {{ $profile->formatted_processing_time }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="d-block text-body">
                                            {{ $profile->listings }}
                                        </span>
                                    </td>
                                    <td colspan="4">
                                        <div class="d-flex justify-content-end gap-1">
                                            <button type="button" class="btn p-1" data-toggle="modal" data-target="#deliveryProfileModal-{{ $profile->id }}">
                                                <span class="text">
                                                    <i class="tio-edit"></i>
                                                </span>
                                            </button>
                                            <button type="button" class="btn p-1">
                                                <span class="text">
                                                    <i class="tio-copy"></i>
                                                </span>
                                            </button>
                                            <button type="button" class="btn p-1 delete-profile" data-profile-id="{{ $profile->id }}">
                                                <span class="text">
                                                    <i class="tio-delete"></i>
                                                </span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @include('vendor-views.shipping-method.partials._form',[
                                    'delivery_services' => $deliveryServices,
                                    'profile' => $profile,
                                    'form_type' => 'edit',
                                    'label' => 'Edit Delivery Profile'
                                ])
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="table-responsive mt-4">
                    <div class="px-4 d-flex justify-content-lg-end">
                        {{ $delivery_profiles->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('script')
    <script src="{{dynamicAsset(path: 'public/assets/back-end/js/vendor/shipping-method.js')}}"></script>
    <script>
        $(document).ready(function() {
            $('.delete-profile').on('click', function() {
                const profileId = $(this).data('profile-id');
                const $row = $(this).closest('tr');
                console.log(profileId);
                
                const url = "{{ route('vendor.business-settings.shipping-method.delete-delivery-profile', ':id') }}";
                const deleteUrl = url.replace(':id', profileId);

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.value) {
                        $.ajax({
                            url: deleteUrl,
                            type: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}',
                                id: profileId
                            },
                            success: function(response) {
                                if (response.success) {
                                    $row.fadeOut(400, function() {
                                        $(this).remove();
                                    });
                                    
                                    Swal.fire(
                                        'Deleted!',
                                        'Profile has been deleted successfully.',
                                        'success'
                                    );
                                } else {
                                    Swal.fire(
                                        'Error!',
                                        response.message,
                                        'error'
                                    );
                                }
                            },
                            error: function(xhr) {
                                Swal.fire(
                                    'Error!',
                                    'An error occurred while deleting the profile.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });
        });
    </script>
    
@endpush