@extends('payment.layouts.master')

@section('title', translate('Checkout for Stripe'))

<div class="row justify-content-center h-100">
    <div class="col-sm-12 col-md-6 col-lg-4 my-auto">
        @if ($hasOtherPaymentProcessor)
            <div class="alert bg-primary opacity-75 mb-4" role="alert">
                <p class="text-white lead align-items-center">
                    <small>
                        {{ translate('Since producers have different payment gateways, you need to pay for each producer separately. Once you pay for this producer, you will be redirected to the next payment page.') }}
                    </small>
                </p>
            </div>
        @endif

        <form class="card p-5 vw-50" id="payment-form-stripe"
              action="{{ route('checkout.stripe.store', $paymentRequest) }}"
              method="POST">
            @csrf
            <div id="payment-element">
                <!-- Elements will create form elements here -->
            </div>

            <button id="submit" class="mt-4 rounded-pill w-100 btn btn--primary btn-block text-white" type="submit">
                Pay {{ $total }}
            </button>

        </form>
    </div>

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
                document.getElementById('submit').disabled = true;
            }
        });
    </script>
@endpush
