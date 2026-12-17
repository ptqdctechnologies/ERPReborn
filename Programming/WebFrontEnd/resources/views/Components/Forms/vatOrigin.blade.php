<!-- CONTENT -->
<div class="row">
    <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0">
        VAT Origin
    </label>
    <div class="col-5 d-flex">
        <div class="form-group d-flex" style="gap: 10%;">
            <div class="custom-control custom-radio">
                <input class="custom-control-input" type="radio" id="vat_origin_no" name="vat_origin" value="no" onclick="vatValue(this)">
                <label for="vat_origin_no" class="custom-control-label" style="padding-top: 35%;">No</label>
            </div>
            <div class="custom-control custom-radio">
                <input class="custom-control-input" type="radio" id="vat_origin_yes" name="vat_origin" value="yes" onclick="vatValue(this)">
                <label for="vat_origin_yes" class="custom-control-label" style="padding-top: 28%;">Yes</label>
            </div>
            <div>
                <select type="text" id="ppn" class="form-control vat-components" name="ppn" onchange="onChangeVAT(this)" style="border-radius:0;width:auto;display:none;"></select>
            </div>
        </div>
    </div>
</div>
<div class="row" id="vat_origin_message" style="margin-top: .3rem; display: none;">
    <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0"></label>
    <div class="col-sm-9 col-md-8 col-lg-7 d-flex p-0">
        <div class="text-red" id="vat_origin_text_message"></div>
    </div>
</div>