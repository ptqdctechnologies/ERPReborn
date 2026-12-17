<!-- CONTENT -->
<div class="row">
    <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0">
        FAT/PAT/DO Origin
    </label>
    <div class="col-5 d-flex">
        <div class="form-group d-flex" style="gap: 10%;">
            <div class="custom-control custom-radio">
                <input class="custom-control-input" type="radio" id="basft_origin_no" value="no" name="basft_origin" onclick="fatPatDOValue(this)">
                <label for="basft_origin_no" class="custom-control-label" style="padding-top: 35%;">No</label>
            </div>
            <div class="custom-control custom-radio">
                <input class="custom-control-input" type="radio" id="basft_origin_yes" value="yes" name="basft_origin" onclick="fatPatDOValue(this)">
                <label for="basft_origin_yes" class="custom-control-label" style="padding-top: 28%;">Yes</label>
            </div>
        </div>
    </div>
</div>
<div class="row" id="basft_origin_message" style="margin-top: .3rem; display: none;">
    <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0"></label>
    <div class="col-sm-9 col-md-8 col-lg-7 d-flex p-0">
        <div class="text-red"></div>
    </div>
</div>