<div class="card-body">
    <div class="row py-3" style="gap: 2rem;">
        <!-- LEFT -->
        <div class="col-md-12 col-lg-5" style="display: flex; flex-direction: column; gap: 1rem;">
            <!-- PURCHASE ORDER -->
            <span>
                @include('Components.purchaseOrder')
            </span>

            <!-- SUPPLIER -->
            <span>
                @include('Components.supplier')
            </span>

            <!-- CURRENCY -->
            <span>
                @include('Components.Forms.currency')
            </span>

            <!-- EXCHANGE RATE -->
            <span>
                @include('Components.exchangeRate')
            </span>

            <!-- PAYMENT TERM -->
            <span>
                <div class="row">
                    <label for="payment_term" class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0">
                        Payment Term
                    </label>
                    <div class="col-5 d-flex">
                        <div class="input-group">
                            <input type="text" id="payment_term" autocomplete="off"
                                class="form-control number-only" style="border-radius:0;"
                                value="<?= isset($payment_term) ? number_format($payment_term, 2, '.', ',') : ''; ?>" />
                        </div>
                    </div>
                </div>
                <div class="row" id="payment_term_message" style="margin-top: .3rem; display: none;">
                    <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0"></label>
                    <div class="col text-red" id="payment_term_message_text"></div>
                </div>
            </span>
        </div>
        
        <!-- RIGHT -->
        <div class="col-md-12 col-lg-5" style="display: flex; flex-direction: column; gap: 1rem;">
            <!-- DELIVERY FROM -->
            <span>
                @include('Components.deliveryFrom')
            </span>

            <!-- DELIVERY TO -->
            <span>
                @include('Components.deliveryTo')
            </span>
        </div>
    </div>
</div>