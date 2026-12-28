<div class="modal fade" id="chatting_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-faded-info">
                <h6 class="modal-title text-capitalize" id="exampleModalLongTitle">
                    @if (isset($seller) && isset($user_type) && $user_type == 'admin')
                        {{ translate('send_message_to') }} {{ getWebConfig(name: 'company_name') }}
                    @elseif(isset($seller) && isset($user_type) && $user_type == 'seller')
                        {{ translate('send_message_to') }} {{ $seller->shop['name'] }}
                    @elseif(isset($customer) && isset($user_type) && $user_type === 'customer')
                        {{ translate('send_message_to') }} {{ $customer->name }}
                    @endif
                </h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form
                      @isset($seller) action="{{ route('messages') }}"
                      method="post" id="seller-chat-form" @endisset
                      @isset($customer) id="customer-chat-form" @endisset>
                    @csrf

                    @isset($seller)
                        <input value="{{ isset($user_type) && $user_type === 'admin' ? 0 : $seller->id }}" name="vendor_id"
                               hidden>
                    @endisset

                    @isset($customer)
                        <input id="current-user-hidden-id"
                               value="{{ isset($user_type) && $user_type === 'customer' ? $customer->id : 0 }}"
                               name="user_id"
                               hidden>
                    @endisset
                    @if (isset($product))
                        <input value="{{ $product->id }}" name="product_id" hidden>
                        <div class="row align-items-center">
                            <div class="col" id="a">
                                <img class="w-50"
                                     src="{{ getStorageImages(path: $product->thumbnail_full_url, type: 'product') }}"
                                     width="">
                            </div>
                            <div class="col">
                                <h2 class="mb-2 __inline-24">{{ $product->name }}</h2>
                            </div>
                        </div>
                    @endif

                    @isset($order)
                        <div class="form-group">
                            <label for="reference_id">Reference ID:</label>
                            <input readonly type="number" class="form-control" id="reference_id" name="reference_id"
                                   value="{{ $order->id }}">
                        </div>
                    @endisset
                    <textarea name="message" class="form-control min-height-100px max-height-200px" required
                              placeholder="{{ translate('Write_here') }}..."></textarea>
                    <br>
                    <div class="justify-content-end gap-2 d-flex flex-wrap">
                        <a href="{{ $current_user_type === 'vendor' ? route('vendor.messages.index', ['type' => 'customer']) : route('chat', ['type' => 'vendor']) }}"
                           class="btn btn-soft-primary bg--secondary border">
                            {{ translate('go_to_chatbox') }}
                        </a>
                        <button id="send-to-customer-btn"
                                @isset($customer) type="submit" @endisset
                                class="btn btn--primary text-white">{{ translate('send') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<span id="chatting-customer-url"
      data-url="{{ route('vendor.messages.message') }}"></span>
<span id="image-url" data-url="{{ asset('storage/app/public/chatting') }}"></span>

@isset($customer)
    @push('script')
        <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/vendor/chatting.js') }}"></script>
    @endpush
@endisset
