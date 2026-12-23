<div class="row">
    <label for="delivery_from" class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0">
        Delivery From
    </label>
    <div class="col-5 d-flex">
        <div class="input-group">
            <textarea id="delivery_from" class="form-control" rows="3"
                name="delivery_from"><?= isset($delivery_from) ? $delivery_from : ''; ?></textarea>
        </div>
    </div>
</div>
<div class="row" id="delivery_from_message" style="margin-top: .3rem; display: none;">
    <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0"></label>
    <div class="col text-red" id="delivery_from_message_text"></div>
</div>