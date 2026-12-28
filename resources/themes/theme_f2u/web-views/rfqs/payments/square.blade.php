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
            <form id="payment-form-sourcing-square" class="card p-5"
                  action="{{ route('sourcing.quotes.orders.square-payment.store', [$quote, $order]) }}"
                  method="POST">
                @csrf

                <div id="card-container-square"></div>
                <input id="source-id-square" name="source_id_square" type="hidden" value="">

                @if ($errors->any())
                    <div id="payment-status-container" class="text-danger fs-6 mb-4">{{ $errors->first('message') }}</div>
                @endif
                <button class="invisible btn btn--primary btn-block text-white w-100" id="card-button" type="button">Pay
                    {{ $total }}</button>
            </form>

        </div>
    </div>
@endsection


@push('script')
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
