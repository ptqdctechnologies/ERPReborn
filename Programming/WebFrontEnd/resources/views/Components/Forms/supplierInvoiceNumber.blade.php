<div class="row">
    <label for="supplier_invoice_number" class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0">
        Supplier Invoice Number
    </label>
    <div class="col-5 d-flex">
        <div class="input-group">
            <input type="text" id="supplier_invoice_number" name="supplier_invoice_number" autocomplete="off"
                class="form-control" style="border-radius:0;"
                value="<?= isset($supplier_invoice_number) ? $supplier_invoice_number : ''; ?>" />
        </div>
    </div>
</div>
<div class="row" id="supplier_invoice_number_message" style="margin-top: .3rem; display: none;">
    <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0"></label>
    <div class="col text-red" id="supplier_invoice_number_message_text"></div>
</div>