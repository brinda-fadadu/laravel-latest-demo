<div class="d-flex justify-content-end flex-wrap mb-2">
    <div class="row g-1 flex-wrap pt-1 {{ $isCustomer ? 'justify-content-end' : 'justify-content-start' }} w-140">
        @foreach ($attachments as $secondIndex => $attachment)
            @if ($hasValidExtension($attachment))
                <div class="d-flex gap-2">
                    <a href="{{ $attachment['path'] }}" target="_blank">
                        <div class="uploaded-file-item"><img
                                 src="{{ dynamicAsset('public/assets/back-end/img/' . $getIcon($attachment) . '.png') }}"
                                 class="file-icon" alt="">
                            <div class="upload-file-item-content">
                                <div>
                                    {{ $attachment['key'] }}
                                </div>
                                <small>{{ $getSize($attachment) }}</small>
                            </div>
                        </div>
                    </a>
                </div>
            @else
                <div
                     class="col-6 position-relative img_row{{ $secondIndex }} {{ $secondIndex > 3 ? 'd-none' : '' }}">
                    <a data-lightbox="message-group-items-{{ $messageId }}"
                       href="{{ getStorageImages(path: $attachment, type: 'backend-basic') }}"
                       class="aspect-1 overflow-hidden d-block border rounded position-relative">
                        <img class="img-fit" alt=""
                             src="{{ getStorageImages(path: $attachment, type: 'backend-basic') }}">

                        @if ($secondIndex > 2)
                            <div class="extra-images">
                                <span class="extra-image-count">
                                    +{{ count($attachments) - $secondIndex }}
                                </span>
                            </div>
                        @endif
                    </a>
                </div>
            @endif
        @endforeach
    </div>
</div>
