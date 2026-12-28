@extends('layouts.front-end.app')

@section('title', translate('pay_sourcing_order'))


@section('content')
    <div class="d-flex justify-content-between p-5">

        <div class="w-50 px-5">
            <div class="card mb-3">
                @if ($order->quote->rfq->full_path)
                    <img src="{{ $order->quote->rfq->full_path }}" class="card-img-top" alt="...">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $order->quote->rfq->product_name }}</h5>
                    <p class="card-text">{{ $order->quote->rfq->detailed_requirements }}</p>
                    <p class="card-text">Quantities: {{ $order->quote->rfq->qty }} | {{ $order->quote->rfq->qty_type }}</p>
                    <p class="card-text">Frequency: {{ $order->quote->rfq->frequency }}</p>
                    <p class="card-text"><small class="text-muted">Date Required: {{ $order->quote->rfq->date_required }}</small>
                    </p>
                </div>

            </div>
        </div>

        <div class="w-50 px-5">
            <form class="card p-5 " id="payment-form-rfq-stripe"
                  action="{{ route('sourcing.quotes.orders.stripe-payment.store', [$quote, $order]) }}"
                  method="POST">
                @csrf
                <div id="payment-element">
                    <!-- Elements will create form elements here -->
                </div>

                <button id="submit" class="mt-4 rounded-pill w-100 btn btn--primary btn-block text-white" type="submit">
                    Pay ${{ $total }}
                </button>

            </form>

        </div>
    </div>
@endsection


@push('script')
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
