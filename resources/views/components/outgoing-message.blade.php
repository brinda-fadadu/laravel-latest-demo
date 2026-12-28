<div class="outgoing_msg mb-0">
    <div class="{{ $isCustomer() ? 'send_msg' : 'sent_msg p-2' }}" data-toggle="tooltip"
         data-custom-class="chatting-time min-w-0"
         data-title="{{ $dataTitle ?? '' }}">
        @if ($hasAttachments())
            <x-attachments :attachments="$message->attachment_full_url" :messageId="$message->id" :isCustomer="$isCustomer()" />
        @endif

        @if ($message->order)
            <x-order-media :order="$message->order" :route="$orderRoute" />
        @endif

        @if ($message->product)
            <x-product-media :product="$message->product" :route="$productRoute" />
        @endif

        @if ($message->quote)
            <x-quote-media :quote="$message->quote" :route="$quoteRoute"/>
        @endif

        @if ($hasMessage())
            @if ($isCustomer())
                <p class="btn--primary">
                    {{ $message->message }}
                </p>
            @else
                <div class="message-text-section rounded mt-1">
                    <p class="m-0 pb-1">
                        {{ $message->message }}
                    </p>
                    <span class="small text-start w-100 d-block text-muted"></span>
                </div>
                <div class="text-muted">
                    <small>{{ $message->created_at->toDayDateTimeString() }}</small>
                </div>
            @endif
        @endif
    </div>
</div>
