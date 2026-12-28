<div class="card-body text-center">
    <h2 class="card-title py-3">{{ translate('you_have_not_added_a_credit_card!') }}</h2>
    <p class="card-text">{{ translate('please_add_a_credit_card_to_continue.') }}</p>
    <div class="py-2">
        <a href="{{ route('vendor.profile.index') }}" class="btn btn--primary">{{ translate('add_Credit_Card') }}</a>
    </div>
</div>
