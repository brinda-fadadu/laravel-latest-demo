<div class="incoming_msg d-flex align-items-end gap-2">
    <div>
        @if ($isCustomer())
            {{-- @TODO: not sure of this condition, this was from the old code --}}
            <div class="incoming_msg_img">
                <img src="{{ $userType == 'admin' ? getStorageImages(path: $web_config['fav_icon'], type: 'shop') : ($userType == 'vendor' ? getStorageImages(path: $message?->shop?->image_full_url, type: 'shop') : getStorageImages(path: $message?->deliveryMan?->image_full_url, type: 'avatar')) }}"
                     alt="Image Description">
            </div>
        @else
            <img class="avatar-img user-avatar-image border inbox-user-avatar-25" id="profile_image" width="40"
                 height="40"
                 src="{{ getStorageImages(path: $messenger->image_full_url, type: 'backend-profile') }}"
                 alt="Image Description">
        @endif
    </div>
    <div class="received_msg" data-toggle="tooltip" data-custom-class="chatting-time min-w-0"
         data-title="{{ $dataTitle ?? '' }}">
        <div class="received_withdraw_msg">
            @if ($hasAttachments())
                <x-attachments :attachments="$message->attachment_full_url" :messageId="$message->id" :isCustomer="$isCustomer()" />
            @endif

            @if ($message->product)
                <x-product-media :product="$message->product" :route="$productRoute" />
            @endif

            @if ($message->order)
                <x-order-media :order="$message->order" :route="$orderRoute" />
            @endif

            @if ($message->quote)
                <x-quote-media :quote="$message?->quote" :route="$quoteRoute"/>
            @endif

            @if ($hasMessage())
                <div class="message-text-section rounded mt-1">
                    <p class="m-0 pb-1">
                        {{ $message->message }}
                    </p>
                </div>
                <p class="text-muted bg-transparent">
                    <small>{{ $message->created_at->toDayDateTimeString() }}</small>
                </p>
            @endif
        </div>
    </div>
</div>
