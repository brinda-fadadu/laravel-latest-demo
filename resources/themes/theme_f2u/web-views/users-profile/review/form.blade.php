<form
      {{-- @TODO we might want to add an update route on review so we can only pass the review object --}}
      action="{{ route('review.store') }}"
      method="post"
      enctype="multipart/form-data">
    @csrf

    @php
        $product = $review ? $review->product : $product;
    @endphp

    <div class="border rounded bg-white">
        <div class="p-3">
            @if ($product)
                <div class="media gap-3">
                    <div class="position-relative">
                        <img class="d-block get-view-by-onclick"
                             data-link="{{ route('product', $product->slug) }}"
                             src="{{ getStorageImages(path: $product->thumbnail_full_url, type: 'product') }}"
                             alt="{{ translate('product') }}" width="100">

                        @if ($product->discount > 0)
                            <span
                                  class="price-discount badge badge-primary position-absolute top-1 left-1">
                                @if ($product->discount_type == 'percent')
                                    -{{ round($product->discount) }}%
                                @elseif($product->discount_type == 'flat')
                                    -{{ webCurrencyConverter(amount: $product->discount) }}
                                @endif
                            </span>
                        @endif
                    </div>
                    <div class="media-body text-left">

                        <a href="{{ route('product', $product->slug) }}">
                            <h6 class="mb-1">
                                {{ $product->excerpt }}
                            </h6>
                        </a>

                        @php
                            $orderDetail = App\Models\OrderDetail::where([
                                'order_id' => $review?->order_id ?? $order_id,
                                'product_id' => $review?->product_id ?? $product->id,
                            ])->first();
                        @endphp
                        @if ($orderDetail->variant)
                            <div>
                                <small class="text-muted">
                                    {{ translate('variant') }} : {{ $orderDetail->variant }}
                                </small>
                            </div>
                        @endif
                        <div>
                            <small class="text-muted">
                                {{ translate('qty') }}
                                : {{ $orderDetail->qty }}
                            </small>
                        </div>
                        <div>
                            <small class="text-muted">
                                {{ translate('price') }} :
                                <span class="text-primary">
                                    {{ webCurrencyConverter(amount: $orderDetail->price) }}
                                </span>
                            </small>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center text-capitalize">
                    <img src="{{ theme_asset(path: 'assets/front-end/img/icons/nodata.svg') }}"
                         alt=""
                         width="100">
                    <h5>{{ translate('no_product_found') }}!</h5>
                </div>
            @endif
        </div>
    </div>
    <div class="mb-5 mt-3">
        <div class="star-rating-form">
            <div class="star-wrap text-center">
                <h3 class="text-capitalize mb-3">{{ translate('rate_the_quality') }}</h3>
                @for ($index = 1; $index <= 5; $index++)
                    <input
                           class="star"
                           type="radio"
                           id="star-{{ $orderDetail->id }}-{{ $index }}"
                           value="{{ $index }}"
                           name="rating"
                           autocomplete="off"
                           {{ $review?->rating === $index || (!isset($review) && $index === 5) ? 'checked' : '' }}>
                    <label class="star-label" for="star-{{ $orderDetail->id }}-{{ $index }}">
                        <div class="star-shape"></div>
                    </label>
                @endfor
                @if ($review)
                    <p class="{{ $review->rating >= 3 ? 'text-primary' : 'text-muted' }}">
                        {{ $review->rating_status }}
                    </p>
                @endif
            </div>
        </div>
    </div>
    <div>
        <h6 class="cursor-pointer">{{ translate('have_thoughts_to_share') }}?</h6>
        <textarea rows="4" class="form-control" name="comment">{{ $review?->comment }}</textarea>
    </div>

    <div class="mt-3">
        <h6 class="mb-4 text-capitalize">{{ translate('upload_images') }}</h6>
        <div class="mt-2">
            <div class="d-flex gap-2 flex-wrap">
                <div class="d-flex gap-4 flex-wrap coba_review">
                    @if ($review?->attachment_full_url && count($review?->attachment_full_url) > 0)
                        @foreach ($review->attachment_full_url as $key => $attachment)
                            <div
                                 class="position-relative img_row{{ $key }} border rounded border-primary-light">
                                <span class="img_remove_icon remove-img-row-by-key cursor-pointer"
                                      data-key="{{ $key }}"
                                      data-review-id="{{ $review->id }}"
                                      data-photo="{{ $attachment['key'] }}"
                                      data-route="{{ route('delete-review-image') }}">
                                    <i class="fa fa-trash"></i>
                                </span>
                                <div class="overflow-hidden upload_img_box_img rounded">
                                    <img class="h-100 w-100 object-cover"
                                         src="{{ getStorageImages(path: $attachment, type: 'product') }}"
                                         alt="{{ translate('review') }}">
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <div class="d-flex flex-wrap upload_images_area pt-3">

                <div class="d-flex flex-wrap filearray"></div>
                <div class="selected-files-container"></div>

                <label class="py-0 d-flex align-items-center m-0 cursor-pointer">
                    <span class="position-relative">
                        <img class="border rounded border-primary-light h-70px"
                             src="{{ theme_asset(path: 'assets/front-end/img/image-place-holder.png') }}"
                             alt="">
                    </span>
                    <input type="file" class="reviewFilesValue h-100 position-absolute w-100 "
                           hidden
                           multiple accept=".jpg, .png, .jpeg, .gif, .bmp, .webp |image/*">
                </label>

            </div>

        </div>
    </div>

    {{-- This is needed on the implementation on the backend --}}
    <input name="product_id" value="{{ $orderDetail->product_id }}" hidden>
    <input name="order_id" value="{{ $orderDetail->order_id }}" hidden>
    {{-- We might want to update the review implementation so we can pass the review object  --}}
    @isset($review)
        <input name="review_id" value="{{ $review->id }}" hidden>
    @endisset
    <div class="mt-3 d-flex justify-content-end">
        <button type="submit"
                class="btn btn--primary">{{ $review ? translate('update_review') : translate('submit') }}</button>
    </div>
</form>

@push('script')
    <script src="{{ theme_asset(path: 'assets/front-end/js/spartan-multi-image-picker.js') }}"></script>
    <script type="text/javascript">
        $(document).on('ready', () => {
            let reviewSelectedFiles = [];
            $(".reviewFilesValue").on('change', function() {
                for (let i = 0; i < this.files.length; ++i) {
                    reviewSelectedFiles.push(this.files[i]);
                }
                let pre_container = $(this).closest('.upload_images_area');
                reviewFilesValueDisplaySelectedFiles(pre_container);
            });

            function reviewFilesValueDisplaySelectedFiles(pre_container = null) {
                let container;
                if (pre_container == null) {
                    container = document.getElementsByClassName("selected-files-container");
                } else {
                    container = pre_container.find('.selected-files-container');
                }
                container.innerHTML = "";
                reviewSelectedFiles.forEach((file, index) => {
                    const input = document.createElement("input");
                    input.type = "file";
                    input.name = `fileUpload[${index}]`;
                    input.classList.add(`image_index${index}`);
                    input.hidden = true;
                    container.append(input);
                    const blob = new Blob([file], {
                        type: file.type
                    });
                    const file_obj = new File([file], file.name);
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file_obj);
                    input.files = dataTransfer.files;
                });

                pre_container.find(".filearray").empty();
                for (let i = 0; i < reviewSelectedFiles.length; ++i) {
                    let fileReader = new FileReader();
                    let uploadDiv = jQuery.parseHTML(
                        "<div class='upload_img_box'><span class='img-clear'><i class='tio-clear'></i></span><img src='' alt=''></div>"
                    );

                    fileReader.onload = function() {
                        let imageData = this.result;
                        $(uploadDiv).find('img').attr('src', imageData);
                    };

                    fileReader.readAsDataURL(reviewSelectedFiles[i]);
                    pre_container.find(".filearray").append(uploadDiv);
                    $(uploadDiv).find('.img-clear').on('click', function() {
                        $(this).closest('.upload_img_box').remove();
                        reviewSelectedFiles.splice(i, 1);
                        $('.image_index' + i).remove();
                    });
                }
            }
        });
    </script>
@endpush
