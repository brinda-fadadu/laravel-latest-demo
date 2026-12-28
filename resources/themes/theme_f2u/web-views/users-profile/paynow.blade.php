@extends('layouts.front-end.app')
@section('title', translate('Pay_Unapid_Order'))
@section('content')
<div class="container py-5">
    <div class="row g-4">
        {{-- Product Details --}}
        <div class="col-12 col-lg-6">
            <div class="card mb-3">
                @foreach ($order->details as $key => $detail)
                    @php($product = json_decode($detail->product_details, true))
                    @if($product)
                        <div class="card-body d-flex flex-column flex-sm-row align-items-start gap-3">
                            <img class="get-view-by-onclick aspect-1 object-cover"
                                 data-link="{{ route('product', $product['slug']) }}"
                                 src="{{ getStorageImages(path: $detail?->productAllStatus?->thumbnail_full_url, type: 'product') }}"
                                 alt="{{ translate('product') }}"
                                 width="100" height="100" style="object-fit: cover;">
                            <div class="flex-grow-1">
                                <h5 class="card-title mb-1">
                                    <a href="{{ route('product', [$product['slug']]) }}" class="fs-14 fw-semibold text-decoration-none">
                                        {{ isset($product['name']) ? Str::limit($product['name'], 60) : '' }}
                                    </a>
                                </h5>
                                <p class="card-text mb-1">Quantities: {{$detail->qty}} | {{$product['unit']}}</p>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- Payment Form square--}}
        @if ($order['seller']->hasSquareAccount())
        <div class="col-12 col-lg-6">
            <form id="payment-form-sourcing-square" class="card p-4" action="{{ route('orders.square-payment', $order->id) }}" method="POST">
                @csrf
                <div id="card-container-square"></div>
                <input id="source-id-square" name="source_id_square" type="hidden" value="">

                @if ($errors->any())
                    <div id="payment-status-container" class="text-danger fs-6 mb-4">{{ $errors->first('message') }}</div>
                @endif

                <button class="invisible btn btn--primary btn-block text-white w-100" id="card-button" type="button">
                    Pay ${{ $order->order_amount }}
                </button>
            </form>
        </div>
        @endif
        @if ($order['seller']->hasStripeAccount())
        <div class="w-50 px-5">
            <form class="card p-5 " id="payment-form-rfq-stripe" action="{{ route('orders.stripe-payment', $order->id) }}" method="POST">
                @csrf
                <div id="payment-element">
                    <!-- Elements will create form elements here -->
                </div>

                <button id="submit" class="mt-4 rounded-pill w-100 btn btn--primary btn-block text-white" type="submit">
                    Pay ${{ $order->order_amount }}
                </button>

            </form>
        </div>
        @endif
    </div>
</div>
@endsection
@if ($order['seller']->hasSquareAccount())
@push('script')
    <script src="{{ $sdkUrl }}"></script>
    <script type="module">
        const appId = {!! Illuminate\Support\Js::from($appId) !!};

        const hasDefaultCard = {!! Illuminate\Support\Js::from(auth('customer')->user()->cardsOnSquare()->exists()) !!}
        const payments = Square.payments(appId);
        const card = await payments.card();
        await card.attach('#card-container-square');

        const cardButton = document.getElementById('card-button');
        cardButton.classList.remove('invisible');
        cardButton.addEventListener('click', async () => {
            const statusContainer = document.getElementById('payment-status-container');
            const sourceId = document.getElementById('source-id-square');
            try {

                const result = await card.tokenize();

                if (result.status === 'OK') {

                    sourceId.value = result.token;
                    cardButton.disabled = true;

                    document.getElementById('payment-form-sourcing-square').submit();
                } else {
                    let errorMessage = `Tokenization failed with status: ${result.status}`;
                    if (result.errors) {
                        errorMessage += ` and errors: ${JSON.stringify(
                    result.errors
                )}`;
                    }

                    throw new Error(errorMessage);
                }
            } catch (e) {
                console.error(e);
                statusContainer.innerHTML = "Payment Failed";
            }
        });
    </script>
@endpush
@endif
@if ($order['seller']->hasStripeAccount())
@push('script')
    <script src="https://js.stripe.com/v3/"></script>
    <script type="module">
        const intent = {!! Illuminate\Support\Js::from($intent) !!};
        const stripeKey = {!! Illuminate\Support\Js::from($stripeKey) !!};
        const stripe = Stripe(stripeKey);

        const options = {
            clientSecret: intent.client_secret,
            // Fully customizable with appearance API.
            appearance: {
                /*...*/
            },
        };

        // Set up Stripe.js and Elements using the SetupIntent's client secret
        const elements = stripe.elements(options);

        // Create and mount the Payment Element
        const paymentElementOptions = {
            layout: {
                type: 'tabs',
                defaultCollapsed: false,
            }
        };
        const paymentElement = elements.create('payment', paymentElementOptions);
        paymentElement.mount('#payment-element');

        const form = document.getElementById('payment-form-rfq-stripe');

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const {
                setupIntent,
                error
            } = await stripe.confirmSetup({
                elements,
                confirmParams: {
                    return_url: `${window.location.origin}/checkout-payment`,
                },
                redirect: 'if_required'
            });

            if (error) {
                // Display error message to the user
                document.querySelector('#error-message').textContent = error.message;
            } else {

                const paymentMethod = document.createElement('input');
                paymentMethod.setAttribute('type', 'hidden');
                paymentMethod.setAttribute('name', 'payment_method_id');
                paymentMethod.setAttribute('value', setupIntent.payment_method);
                form.appendChild(paymentMethod);

                const paymentIntentId = document.createElement('input');
                paymentIntentId.setAttribute('type', 'hidden');
                paymentIntentId.setAttribute('name', 'payment_intent_id');
                paymentIntentId.setAttribute('value', setupIntent.id);
                form.appendChild(paymentIntentId);

                //next - show the other payment form
                // Submit the form
                HTMLFormElement.prototype.submit.call(form);
                document.getElementById('submit').disabled = true;
            }
        });
    </script>
@endpush
@endif
