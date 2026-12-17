<div class="row">
    <label for="notes" class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0">
        Notes
    </label>
    <div class="col-5 d-flex">
        <div class="input-group">
            <textarea id="notes" class="form-control" rows="3"
                name="notes"><?= isset($notes) ? $notes : ''; ?></textarea>
        </div>
    </div>
</div>
<div class="row" id="notes_message" style="margin-top: .3rem; display: none;">
    <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0"></label>
    <div class="col text-red" id="notes_message_text"></div>
</div>