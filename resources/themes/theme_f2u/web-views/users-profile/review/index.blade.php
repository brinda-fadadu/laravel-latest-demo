@extends('layouts.front-end.app')
@section('title', 'My Reviews')

@section('content')

    <div class="container py-2 py-md-4 p-0 p-md-2 user-profile-container px-5px">
        <div class="row">
            @include('web-views.partials._profile-aside')

            <section class="col-lg-9 __customer-profile customer-profile-wishlist px-0">
                <div class="card __card d-none d-lg-flex web-direction customer-profile-reviews h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-0 mb-md-3">
                            <h5 class="font-bold mb-0 fs-16">{{ translate('reviews') }}</h5>
                        </div>

                        @if ($reviews->count() > 0)
                            <div class="table-responsive">
                                <table class="table __table __table-2 text-center">
                                    <thead class="thead-light">
                                        <tr>
                                            <td class="tdBorder">
                                                <div>
                                                    <span class="d-block spandHeadO text-start text-capitalize">
                                                        {{ translate('Product_Details') }}
                                                    </span>
                                                </div>
                                            </td>

                                            <td class="tdBorder">
                                                <div class="text-left">
                                                    <span class="d-block spandHeadO">
                                                        {{ translate('review') }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="tdBorder">
                                                <div>
                                                    <span class="d-block spandHeadO">
                                                        {{ translate('Attachment') }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="tdBorder">
                                                <div>
                                                    <span class="d-block spandHeadO">
                                                        {{ translate('Date') }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="tdBorder">
                                                <div>
                                                    <span class="d-block spandHeadO">
                                                        {{ translate('action') }}
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($reviews as $review)
                                            <tr>
                                                <td class="bodytr">
                                                    <div class="media-order">
                                                        <a href="{{ route('product', $review->product->slug) }}"
                                                           class="d-block position-relative">

                                                            <img alt="{{ $review->product->name }}"
                                                                 src="{{ getStorageImages(path: $review->product->thumbnail_full_url, type: 'product') }}">

                                                        </a>
                                                        <div class="cont text-start">
                                                            <h6 class="font-weight-bold m-0 mb-1">
                                                                <a href="{{ route('product', ['slug' => $review->product->slug]) }}"
                                                                   class="fs-14 font-semibold">
                                                                    {{ $review->product->name }}
                                                                </a>
                                                            </h6>

                                                            <div class="text-secondary-50 mt-1">
                                                                <a href="{{ route('account-order-details', ['id' => $review->order_id]) }}"
                                                                   class="fs-14 text-muted">
                                                                    {{ translate('order') }} #{{ $review->order_id }}
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="bodytr">
                                                    <div class="fs-13 text-left">
                                                        <p class="text-muted">{{ $review->comment }}</p>
                                                        <span
                                                              class="w-25 d-flex align-items-center gap-1 status-badge rounded-pill __badge badge-soft-{{ $review->rating >= 3 ? 'success' : 'danger' }}">{{ $review->rating }}
                                                            <i class="tio-star"></i>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td class="bodytr">
                                                    @if ($review->attachment !== [] || $review !== null)
                                                        <div class="d-flex gap-2 flex-wrap">
                                                            @foreach ($review->attachment_full_url as $key => $photo)
                                                                {{-- not sure why we need wrap img with a --}}
                                                                <a data-lightbox="mygallery"
                                                                   href="{{ getStorageImages(path: $photo, type: 'product') }}">
                                                                    <img class="border rounded border-primary-light"
                                                                         src="{{ getStorageImages(path: $photo, type: 'product') }}"
                                                                         alt="{{ translate('attachment') }}"
                                                                         width="60">
                                                                </a>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="bodytr">
                                                    <div class="text-secondary-50 fs-12 font-semibold">
                                                        {{ $review->reviewed_on_formatted }}
                                                    </div>
                                                </td>
                                                <td class="bodytr">
                                                    <div class="__btn-grp-sm flex-nowrap">

                                                        <a role="button"
                                                           data-toggle="modal"
                                                           data-target="#review-form-{{ $review->id }}"
                                                           class="btn-outline--info text-base __action-btn btn-shadow rounded-full"
                                                           title="{{ translate('edit_review') }}">
                                                            <i class="fa fa-edit"></i>
                                                        </a>

                                                        <x-modal id="review-form-{{ $review->id }}"
                                                                 title="{{ translate('Update_Review') }}" size="modal-lg">
                                                            <x-slot name="body">
                                                                @include(
                                                                    'web-views.users-profile.review.form',
                                                                    [
                                                                        'review' => $review,
                                                                    ]
                                                                )
                                                            </x-slot>
                                                        </x-modal>
                                                        <form
                                                              action="{{ route('reviews.destroy', $review->id) }}"
                                                              method="POST"
                                                              id="delete-review-{{ $review->id }}-form">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button
                                                                    type="button"
                                                                    onclick="confirmDelete({{ $review->id }})"
                                                                    title="{{ translate('delete_review') }}"
                                                                    class="btn-outline--info __action-btn btn-shadow rounded-full">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="d-flex justify-content-center align-items-center h-100">
                                <div class="d-flex flex-column justify-content-center align-items-center gap-3">
                                    <img src="{{ theme_asset(path: 'assets/front-end/img/empty-icons/nodata.svg') }}"
                                         alt="" width="100">
                                    <h5 class="text-muted fs-14 font-semi-bold text-center">
                                        {{ translate('sorry_no_review_found_to_show_you') }}!</h5>
                                </div>
                            </div>
                        @endif


                        <div class="card-footer border-0">
                            {{ $reviews->links() }}
                        </div>
                    </div>
                </div>

                {{-- For mobile view --}}
                <div class="bg-white d-lg-none web-direction">
                    <div class="card-body d-flex flex-column gap-3 customer-profile-reviews py-0">

                        <div class="d-flex align-items-center justify-content-between gap-2 mb-0 mb-md-3">
                            <h5 class="font-bold mb-0 fs-16">{{ translate('my_review') }}</h5>

                            <button class="profile-aside-btn btn btn--primary rounded px-3 py-3">
                                <x-icons.box />
                            </button>
                        </div>

                        @foreach ($reviews as $review)
                            <div class="d-flex border-lighter rounded p-2 justify-content-between gap-2">
                                <div class="">
                                    <div class="media-order">
                                        <a href="{{ route('product', $review->product->slug) }}"
                                           class="d-block position-relative">

                                            <img alt="{{ $review->product->name }}"
                                                 src="{{ getStorageImages(path: $review->product->thumbnail_full_url, type: 'product') }}">

                                        </a>
                                        <div class="cont text-start">
                                            <h6 class="font-weight-bold mb-1 fs-14">
                                                <a href="{{ route('product', ['slug' => $review->product->slug]) }}"
                                                   class="fs-14 font-semibold">
                                                    {{ $review->product->name }}
                                                </a>
                                            </h6>
                                            <div class="d-flex flex-column gap-1 fs-12">
                                                <a href="{{ route('account-order-details', ['id' => $review->order_id]) }}"
                                                   class="fs-14 text-muted">
                                                    {{ translate('order') }} #{{ $review->order_id }}
                                                </a>
                                                <div class="fs-11 font-semibold text-secondary-50">
                                                    {{ $review->reviewed_on_formatted }}</div>

                                                <div class="text-dark fs-13 font-weight-normal">
                                                    {{ $review->comment }}</div>

                                                <div>
                                                    <span
                                                          class="d-flex w-25 align-items-center gap-1 status-badge rounded-pill __badge badge-soft-{{ $review->rating >= 3 ? 'success' : 'danger' }}">{{ $review->rating }}
                                                        <i class="tio-star"></i>
                                                    </span>
                                                </div>
                                                @if ($review->attachment !== [] || $review !== null)
                                                    <div class="d-flex gap-2 flex-wrap mt-2">
                                                        @foreach ($review->attachment_full_url as $key => $photo)
                                                            {{-- not sure why we need wrap img with a --}}
                                                            <a data-lightbox="mygallery"
                                                               href="{{ getStorageImages(path: $photo, type: 'product') }}">
                                                                <img class="border rounded border-primary-light"
                                                                     src="{{ getStorageImages(path: $photo, type: 'product') }}"
                                                                     alt="{{ translate('attachment') }}"
                                                                     width="60">
                                                            </a>
                                                        @endforeach
                                                    </div>
                                                @endif

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="__btn-grp-sm">
                                    <a role="button"
                                       data-toggle="modal"
                                       data-target="#review-form-{{ $review->id }}"
                                       class="btn-outline--info text-base __action-btn btn-shadow rounded-full"
                                       title="{{ translate('edit_review') }}">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <x-modal id="review-form-{{ $review->id }}"
                                             title="{{ translate('Update_Review') }}">
                                        <x-slot name="body">
                                            @include('web-views.users-profile.review.form', [
                                                'review' => $review,
                                            ])
                                        </x-slot>

                                        <x-slot name="script">
                                            <script>
                                                $('#review-form-{{ $review->id }}').on('show.bs.modal', function(event) {
                                                    $(this).appendTo('body');
                                                });
                                            </script>
                                        </x-slot>
                                    </x-modal>

                                    <form
                                          action="{{ route('reviews.destroy', $review->id) }}"
                                          method="POST"
                                          id="delete-review-{{ $review->id }}-form">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                                type="button"
                                                onclick="confirmDelete({{ $review->id }})"
                                                title="{{ translate('delete_review') }}"
                                                class="btn-outline--info __action-btn btn-shadow rounded-full">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach

                        @if ($reviews->count() === 0)
                            <div class="d-flex justify-content-center align-items-center h-100 pt-5">
                                <div class="d-flex flex-column justify-content-center align-items-center gap-3">
                                    <img src="{{ theme_asset(path: 'assets/front-end/img/empty-icons/nodata.svg') }}"
                                         alt="" width="100">
                                    <h5 class="text-muted fs-14 font-semi-bold text-center">
                                        {{ translate('sorry_no_review_found_to_show_you') }}!</h5>
                                </div>
                            </div>
                        @endif

                        <div class="card-footer border-0">
                            {{ $reviews->links() }}
                        </div>
                    </div>
                </div>
            </section>
        </div>

    </div>

@endsection

<script>
    const confirmDelete = (id) => {
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.value === true) {
                document.getElementById(`delete-review-${id}-form`).submit();
            }
        });
    }
</script>
