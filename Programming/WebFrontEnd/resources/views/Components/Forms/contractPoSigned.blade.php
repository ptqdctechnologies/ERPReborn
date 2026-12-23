<!-- CONTENT -->
<div class="row">
    <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0">
        Contract PO Signed
    </label>
    <div class="col-5 d-flex">
        <div class="form-group d-flex" style="gap: 10%;">
            <div class="custom-control custom-radio">
                <input class="custom-control-input" type="radio" id="contract_signed_no" value="no" name="contract_signed" onclick="contractSignedValue(this)">
                <label for="contract_signed_no" class="custom-control-label" style="padding-top: 35%;">No</label>
            </div>
            <div class="custom-control custom-radio">
                <input class="custom-control-input" type="radio" id="contract_signed_yes" value="yes" name="contract_signed" onclick="contractSignedValue(this)">
                <label for="contract_signed_yes" class="custom-control-label" style="padding-top: 28%;">Yes</label>
            </div>
        </div>
    </div>
</div>
<div class="row" id="contract_signed_message" style="margin-top: .3rem; display: none;">
    <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0"></label>
    <div class="col-sm-9 col-md-8 col-lg-7 d-flex p-0">
        <div class="text-red"></div>
    </div>
</div>