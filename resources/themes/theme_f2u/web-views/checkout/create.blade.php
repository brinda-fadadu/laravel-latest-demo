@extends('payment.layouts.master')

@section('title', translate('Checkout'))

<div class="d-flex align-items-center justify-content-center vh-100">
    @if ($totalPriceForStripe > 0 && $currentPaymentGateway === \App\Enums\PaymentGateway::STRIPE->value)
        <form class="card p-5 vw-50" id="payment-form-stripe" action="{{ route('checkout.store', $paymentRequest) }}"
              method="POST">
            @csrf
            <div id="payment-element">
                <!-- Elements will create form elements here -->
            </div>
            <div class="d-flex justify-content-between mt-4 align-items-center">
                <button id="submit" class="btn btn-dark rounded-pill w-100" type="submit">Pay
                    {{ $totalPriceForStripe }}</button>
            </div>

            <div id="error-message" class="text-danger">
                <!-- Display error message to your customers here -->
            </div>

            <div id="card-container"></div>
        </form>
    @endif

    @if ($totalPriceForSquare > 0 && $currentPaymentGateway === \App\Enums\PaymentGateway::SQUARE->value)
        <form id="payment-form-square" class="w-100 mx-400 ml-4"
              action="{{ route('checkout.store', $paymentRequest) }}"
              method="POST">
            @csrf

            <div id="card-container-square"></div>
            <input id="source-id-square" name="source_id_square" type="hidden" value="">

            @if ($errors->any())
                <div id="payment-status-container" class="text-danger fs-6 mb-4">{{ $errors->first('message') }}</div>
            @endif
            <button class="invisible btn btn-dark w-100" id="card-button" type="button">Pay
                {{ $paymentRequest->currency_code . ' ' . $totalPriceForSquare }}</button>
        </form>
    @endif
</div>

<style>
    .mx-400 {
        max-width: 400px;
    }

    .w-100 {
        width: 100%;
    }
</style>

@push('script')
    @if ($totalPriceForStripe > 0 && $currentPaymentGateway === \App\Enums\PaymentGateway::STRIPE->value)
        <script src="https://js.stripe.com/v3/"></script>
        <script type="module">
            const intent = {{ Illuminate\Support\Js::from($intent) }};
            const stripeKey = {{ Illuminate\Support\Js::from($stripeKey) }};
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

            const form = document.getElementById('payment-form-stripe');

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
                }
            });
        </script>
    @endif

    @if ($totalPriceForSquare > 0 && $currentPaymentGateway === \App\Enums\PaymentGateway::SQUARE->value)
        <script src="{{ $sdkUrl }}"></script>
        <script type="module">
            const appId = {{ Illuminate\Support\Js::from($appId) }};

            const hasDefaultCard = {{ Illuminate\Support\Js::from(auth('customer')->user()->cardsOnSquare()->exists()) }}
            const payments = Square.payments(appId);
            const card = await payments.card();
            await card.attach('#card-container-square');

            const cardButton = document.getElementById('card-button');
            cardButton.classList.remove('invisible');
            cardButton.addEventListener('click', async () => {
                const statusContainer = document.getElementById('payment-status-container');
                const sourceId = document.getElementById('source-id-square');
                try {

                    // if (hasDefaultCard) {
                    //     cardButton.disabled = true;

                    //     document.getElementById('payment-form').submit();
                    //     return;
                    // }

                    const result = await card.tokenize();

                    if (result.status === 'OK') {

                        sourceId.value = result.token;
                        cardButton.disabled = true;

                        document.getElementById('payment-form-square').submit();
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
    @endif
@endpush
