<div class="modal fade" id="add-fee" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ translate('update_fee') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="title-color">{{ translate('fee_amount') }} <small class="text-muted">({{ translate('positive_for_charges_negative_for_discounts') }})</small></label>
                    <input type="number" id="fee_amount_input" class="form-control" name="fee_amount" placeholder="Ex: 10.00 (charge) or -5.00 (discount)" step="0.01">
                </div>
                <div class="form-group">
                    <button class="btn btn--primary action-fee-amount" data-error-message="{{translate('please_enter_fee_amount')}}">
                        {{ translate('submit') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
