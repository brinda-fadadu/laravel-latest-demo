<form id="payment-form" action="{{ route('vendor.business-settings.vendor-cards.store') }}" method="POST">
    @csrf
    <div id="payment-element">
        <!-- Elements will create form elements here -->
    </div>
    <div class="d-flex justify-content-between mt-4 align-items-center">
        <a role="button" class="font-weight-bold text-black" data-dismiss="modal">Cancel</a>
        <button id="submit" class="btn btn-dark rounded-pill" type="submit">Continue</button>
    </div>

    <div id="error-message" class="text-danger">
        <!-- Display error message to your customers here -->
    </div>
</form>
@push('script')
    <script src="https://js.stripe.com/v3/"></script>

    <script>
        const intent = {{ Illuminate\Support\Js::from($intent) }};
        const vendor = {{ Illuminate\Support\Js::from($vendor) }};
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

        const form = document.getElementById('payment-form');

        form.addEventListener('submit', async (event) => {

            event.preventDefault();
            const {
                setupIntent,
                error
            } = await stripe.confirmSetup({
                elements,
                confirmParams: {
                    return_url: `${window.location.origin}/vendor/business-settings/vendor-cards`,
                },
                redirect: 'if_required'
            });

            if (error) {
                // Display error message to the user
                document.querySelector('#error-message').textContent = error.message;
            } else {

                const hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('name', 'payment_method');
                hiddenInput.setAttribute('value', setupIntent.payment_method);
                form.appendChild(hiddenInput);

                // Submit the form
                HTMLFormElement.prototype.submit.call(form);
            }
        });
    </script>
@endpush
