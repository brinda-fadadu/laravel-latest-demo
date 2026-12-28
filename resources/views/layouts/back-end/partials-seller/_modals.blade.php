<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{ translate('ready_to_Leave') . '?' }}</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                {{ translate('select_Logout_below_if_you_are_ready_to_end_your_current_session') . '.' }}</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">{{ translate('cancel') }}</button>
                <a class="btn btn--primary" href="{{ route('vendor.auth.logout') }}">{{ translate('logout') }}</a>
            </div>
        </div>
    </div>
</div>

<div class="modal" id="popup-modal">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <div class="text-center">
                            <h2 class="__color-8a8a8a">
                                <i class="tio-shopping-cart-outlined"></i>
                                {{ translate('you_have_new order') . ',' . translate('check_Please') }}.
                            </h2>
                            <hr>
                            <button
                                    class="btn btn-warning ignore-check-order">{{ translate('Ignore_this_now') }}</button>
                            <button
                                    class="btn btn--primary check-order">{{ translate('ok') . ',' . translate('let_me_check') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal" id="order-paid-modal">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <div class="">
                            <h2 class="__color-8a8a8a text-center" id="headerOrderPopup">
                                <i class="tio-money:before"></i>
                                {{ translate('The following order has been successfully paid by the buyer') }}.
                            </h2>
                            <hr>
                            <button class="btn btn-warning ignore-paid-order">{{ translate('Ignore_this_now') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="NotificationModal" tabindex="-1" aria-labelledby="shiftNotificationModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg" id="NotificationModalContent">
        </div>
    </div>
</div>

{{-- @TODO: use modal component later --}}
<div class="modal" id="refund-requests-modal">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <div class="text-center">
                            <h2 class="__color-8a8a8a">
                                <i class="tio-shopping-cart-outlined"></i>
                                {{ translate('you_have_a_new_refund_request') .'. '. translate('please_check') }}.
                            </h2>
                            <hr>
                            <button class="btn btn-warning ignore-refund-request">{{ translate('Ignore_this_now') }}</button>
                            <button class="btn btn--primary" id="check-refund-request-btn" data-refund-request-url="{{route('vendor.refund.index', ['status' => 'pending'])}}">{{ translate('ok') . ',' . translate('let_me_check') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
