@extends('payment.layouts.master')
@section('content')
    <div class="container-fluid d-flex justify-content-center align-items-center min-vh-100">
        <form id="payment-form" class="w-100 mx-400"
              action="{{ route('square.pay.store', $paymentRequest) }}"
              method="POST">
            @csrf
            {{-- @if (auth('customer')->user()->cardsOnSquare()->exists())
                <div id="payment-methods text-muted">
                    <p class="text-uppercase">Payment Methods</p>
                    <ul class="list-group mb-4">
                        @foreach (auth('customer')->user()->cardsOnSquare as $card)
                            <div class="list-group-item d-flex align-items-center gap-2">
                                <i class="fa fa-cc-{{ $card->brand }}"></i>
                                <div>.... {{ $card->last_four }}
                                    @if ($loop->index === 0)
                                        <span class="badge bg-secondary">Default</span>
                                    @endif
                                </div>
                                <div>Expires {{ $card->expiration }}</div>
                            </div>
                        @endforeach
                    </ul>
                </div>
            @endif --}}

            <div id="card-container"></div>
            <input id="source-id" name="source_id" type="hidden" value="">

            @if ($errors->any())
                <div id="payment-status-container" class="text-danger fs-6 mb-4">{{ $errors->first('message') }}</div>
            @endif
            <button class="invisible btn btn-primary w-100" id="card-button" type="button">Pay
                {{ $paymentRequest->currency_code . ' ' . $paymentRequest->payment_amount }}</button>
        </form>
    </div>
@endsection

<style>
    .mx-400 {
        max-width: 400px;
    }
</style>

<script src="{{ $sdkUrl }}"></script>
<script type="module">
    const appId = {{ Illuminate\Support\Js::from($appId) }};

    const hasDefaultCard = {{ Illuminate\Support\Js::from(auth('customer')->user()->cardsOnSquare()->exists()) }}
    const payments = Square.payments(appId);
    const card = await payments.card();
    await card.attach('#card-container');

    const cardButton = document.getElementById('card-button');
    cardButton.classList.remove('invisible');
    cardButton.addEventListener('click', async () => {
        const statusContainer = document.getElementById('payment-status-container');
        const sourceId = document.getElementById('source-id');
        const cardLastFour = document.getElementById('card-last-four');
        const cardNumber = document.getElementById('cardNumber');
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

                document.getElementById('payment-form').submit();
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
