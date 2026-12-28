<div class="modal fade" id="dynamic_chatting_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-faded-info">
                <h6 class="modal-title text-capitalize" id="chatting_modal_title">
                </h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="{{ route('messages') }}" method="post" id="chat-form">
                    @csrf
                    
                    <input type="hidden" name="vendor_id" id="vendor_id">
                    <input type="hidden" name="user_id" id="user_id">
                    <input type="hidden" name="category" id="category">
                    <input type="hidden" name="quote_id" id="quote_id">
                    <input type="hidden" name="is_vendor" id="is_vendor">

                    <div id="chat_product_block" class="row align-items-center d-none">
                        <div class="col" id="chat_product_image_wrapper">
                            <img class="w-50" id="chat_product_image" src="" alt="Product image">
                        </div>
                        <div class="col">
                            <h2 class="mb-2 __inline-24" id="chat_product_name"></h2>
                        </div>
                    </div>

                    <div class="form-group d-none" id="chat_reference_block">
                        <label for="quote_id">Quotation:</label>
                        <input readonly type="number" class="form-control" id="quote_reference">
                    </div>

                    <textarea name="message" id="message" class="form-control min-height-100px max-height-200px" required
                              placeholder="{{ translate('Write_here') }}..."></textarea>

                    <br>
                    <div class="justify-content-end gap-2 d-flex flex-wrap">
                        <a id="chatbox_link" href="#" class="btn btn-soft-primary bg--secondary border">
                            {{ translate('go_to_chatbox') }}
                        </a>
                        <button type="submit" class="btn btn--primary text-white">
                            {{ translate('send') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<span id="chatting-customer-url" data-url="{{ route('vendor.messages.message') }}"></span>
<span id="image-url" data-url="{{ asset('storage/app/public/chatting') }}"></span>

@push('script')
<script>
    $(document).ready( function() {

        let userType = ''

        $(document).on('click', '.open-chat', function () {
            
            const decoded_s = decodeURIComponent(atob($(this).attr('data-seller')));
            const seller = JSON.parse(decoded_s);
            
            const decoded_q = decodeURIComponent(atob($(this).attr('data-quotes')));
            const quote = JSON.parse(decoded_q);

            const customer = $(this).attr('data-customer') ? JSON.parse($(this).attr('data-customer')) : null;
            const product = $(this).attr('data-product') ? JSON.parse($(this).attr('data-product')) : null;
            const orderId = $(this).data('order-id') ?? null;
            const type = $(this).data('chat-type')
            let userId = $(this).data('user-id')
            userType = $(this).data('user-type');
            
            const _quoteId = quote?.id ?? seller?.quote_id ?? '';
            const _to = (userType === 'customer' || userType === 'vendor')
                ? (seller?.shop?.name || seller?.shop || '')
                    ? (seller?.shop?.name || seller?.shop)
                    : (quote?.rfq?.customer?.name || '')
                : (quote?.rfq?.customer?.name || '');
            let _vendor = quote?.producer?.id ?? '';

            if (!_vendor) {
                _vendor = quote?.seller?.id ?? '';
            }

            $('#chatting_modal_title').text(`Send message to ${_to}`)
           
            let user_id = quote?.rfq?.customer_id ?? quote.customer?.id ?? '';

            if (!user_id) {
                user_id = quote?.producer?.id ?? '';
            }
            
            $('#vendor_id').val(_vendor);
            $('#user_id').val(user_id);
            $('#quote_reference').val(strPad(_quoteId, 6, "0", "left") || '')
            $('#quote_id').val(_quoteId)
            $('#category').val(type)
            $('#is_vendor').val((userType === 'vendor') ? 1 : 0)

            if ($('#quote_id').val() !== '') {
                $('#chat_reference_block').removeClass('d-none')

                if (type == 'quote' && userType == 'customer') {
                    $('#message').val('Hi! I am interested in your proposal.');
                } else if (type == 'quote' && (userType == 'seller' || userType == 'vendor')) {
                    $('#message').val('Hi! I am in interested in your request.');
                }
            }

            const url = userType === 'vendor'
                ? `{{ route('vendor.messages.index', ['type' => 'customer']) }}`
                : `{{ route('chat', ['type' => 'vendor']) }}`;

            $('#chatbox_link').attr("href", url);
            
        });

        $('#chat-form').on("submit", function(e) {
            e.preventDefault();

            let form = $(this);
            let url = (userType === 'customer') ? form.attr('action') : $('#chatting-customer-url').attr('data-url');
            let formData = new FormData(this);

            $.ajax({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="_token"]').attr("content"),
                },
                type: "POST",
                url: url,
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    form.find('button[type="submit"]').prop('disabled', true).text('Sending...');
                },
                success: function(response) {
                    toastr.success($("#message-send-successfully").data("text"), {
                        CloseButton: true,
                        ProgressBar: true,
                    });

                    $("#chat-form").trigger("reset");
                    $("#dynamic_chatting_modal").modal('hide');
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                },
                complete: function() {
                    form.find('button[type="submit"]').prop('disabled', false).text('Send');
                }
            })
        });
    });
    
    function strPad(input, length, padChar, padLeft) {
        padChar = padChar || '0';
        padLeft = (padLeft === undefined) ? true : padLeft;

        let output = String(input);
        while (output.length < length) {
            if (padLeft) {
                output = padChar + output;
            } else {
                output = output + padChar;
            }
        }
        return output;
    };

</script>
@endpush