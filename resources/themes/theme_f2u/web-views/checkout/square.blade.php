@extends('payment.layouts.master')

@section('title', translate('Checkout for Square'))

<div class="row justify-content-center h-100">
    <div class="col-sm-12 col-md-6 col-lg-4 my-auto">

        <form id="payment-form-square" class="card p-5 vw-50"
              action="{{ route('checkout.square.store', $paymentRequest) }}"
              method="POST">
            @csrf

            <div id="card-container-square"></div>
            <input id="source-id-square" name="source_id_square" type="hidden" value="">

            @if ($errors->any())
                <div id="payment-status-container" class="text-danger fs-6 mb-4">{{ $errors->first('message') }}</div>
            @endif
            <button class="invisible btn btn--primary btn-block text-white w-100" id="card-button" type="button">Pay
                {{ $paymentRequest->currency_code . ' ' . $total }}</button>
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
@endpush
