<!-- CONTENT -->
<div class="row">
    <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0">
        Payment To
    </label>
    <div class="col-5 d-flex">
        <div>
            <span id="payment_to_container" class="input-group-text form-control" data-toggle="modal"
                data-target="<?= isset($payment_to['preview']) ? '' : '#myGetPaymentTransfer'; ?>"
                style="border-radius: 0; cursor: <?= isset($payment_to['preview']) ? 'not-allowed' : 'pointer'; ?>;">
                <i id="payment_to_icon" class="fas fa-gift"></i>

                <div id="payment_to_loading" class="spinner-border spinner-border-sm" role="status" style="display: none;">
                    <span class="sr-only">Loading...</span>
                </div>
            </span>
        </div>
        <div style="flex: 100%;">
            <div class="input-group">
                <input type="text" id="payment_to_preview" class="form-control"
                    value="<?= isset($payment_to['preview']) ? $payment_to['preview'] : ''; ?>"
                    style="border-radius:0; background-color: <?= isset($payment_to['preview']) ? '#e9ecef' : '#fff' ?>;"
                    disabled />
                <input type="hidden" class="form-control" id="payment_to_id" name="payment_to_id"
                    value="<?= isset($payment_to['id']) ? $payment_to['id'] : ''; ?>" />
                <input type="hidden" class="form-control" id="payment_to_name" name="payment_to_name"
                    value="<?= isset($payment_to['name']) ? $payment_to['name'] : ''; ?>" />
                <input type="hidden" class="form-control" id="payment_to_code" name="payment_to_code"
                    value="<?= isset($payment_to['code']) ? $payment_to['code'] : ''; ?>" />
            </div>
        </div>
    </div>
</div>
<div class="row" id="payment_to_message" style="margin-top: .3rem; display: none;">
    <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0"></label>
    <div class="col text-red" id="payment_to_message_text"></div>
</div>