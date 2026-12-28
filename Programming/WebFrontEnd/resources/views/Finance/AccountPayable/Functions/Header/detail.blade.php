<!-- BODY -->
<div class="wrapper-budget card-body table-responsive p-0" style="height: 230px;">
    <table class="table table-head-fixed text-nowrap table-sm" id="account_payable_table">
        <thead>
            <tr>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;">Work</th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;">Product</th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;">Qty PO</th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;">Qty Avail</th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;">Price PO</th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;">UOM</th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;">Total PO</th>
                <th style="padding-top: 10px;padding-bottom: 10px;background-color:#4B586A;border-right:1px solid #fff;text-align: center;color: white;width: 125px;">Qty AP</th>
                <th style="padding-top: 10px;padding-bottom: 10px;background-color:#4B586A;border-right:1px solid #fff;text-align: center;color: white;width: 125px;">Total AP</th>
                <th style="padding-top: 10px;padding-bottom: 10px;background-color:#4B586A;border-right:1px solid #fff;text-align: center;color: white;width: 125px;">WHT (%)</th>
                <th style="padding-top: 10px;padding-bottom: 10px;background-color:#4B586A;border-right:1px solid #fff;text-align: center;color: white;width: 70px;">Asset</th>
                <th style="padding-top: 10px;padding-bottom: 10px;background-color:#4B586A;border-right:1px solid #fff;text-align: center;color: white;width: 100px;padding-right: 0 !important;">COA</th>
            </tr>
        </thead>
        <tbody></tbody>
        <tfoot>
            <tr id="account_payable_loading_table" style="display: none;">
                <td colspan="11" class="p-0" style="border: 0px; height: 150px;">
                    <div class="d-flex flex-column justify-content-center align-items-center py-3">
                        <div class="spinner-border" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <div class="mt-3" style="font-size: 0.75rem; font-weight: 700;">
                            Loading...
                        </div>
                    </div>
                </td>
            </tr>
        </tfoot>
    </table>
</div>

<!-- FOOTER -->
<div class="card-body">
    <div class="row">
        <div class="col">
            <div class="row text-red" id="account_payable_details_message" style="display: none; margin-bottom: 1rem;">
                Please input at least one item.
            </div>
            <div class="row">
                <label class="col-sm-3 col-md-4 col-lg-2 col-form-label p-0">Deduction</label>
                <div class="col-sm-9 col-md-8 col-lg-7 d-flex p-0">
                    <div>
                        <div class="input-group">
                            <input id="account_payable_deduction" name="account_payable_deduction" class="form-control number-without-negative" autocomplete="off" style="border-radius:0;">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row" id="account_payable_details_deduction_message" style="margin-top: .3rem; display: none;">
                <label class="col-sm-3 col-md-4 col-lg-2 col-form-label p-0"></label>
                <div class="col-sm-9 col-md-8 col-lg-7 d-flex p-0">
                    <div class="text-red">
                        Deduction cannot be empty.
                    </div>
                </div>
            </div>
        </div>
        <div class="col" style="margin-right: 20px; font-size: 0.77rem; color: #212529; font-weight: 600;">
            <div class="col text-right" style="margin-bottom: 0.6rem;">
                Total Tax Based: <span id="account_payable_details_total">0.00</span>
            </div>
            <div class="col text-right" style="margin-bottom: 0.6rem;">
                Total VAT: <span id="account_payable_details_total_vat">0.00</span>
            </div>
            <div class="col text-right" style="margin-bottom: 0.6rem;">
                Total WHT: <span id="account_payable_details_total_wht">0.00</span>
            </div>
            <div class="col text-right" style="margin-bottom: 0.6rem;">
                Total Deduction: <span id="account_payable_details_total_deduction">0.00</span>
            </div>
        </div>
    </div>

    <hr class="m-0" />

    <div class="row">
        <div class="col"></div>
        <div class="col" style="margin-right: 20px; font-size: 0.77rem; color: #212529; font-weight: 600;">
            <div class="col text-right" style="margin-top: 0.6rem;">
                Grand Total: <span id="account_payable_details_grand_total">0.00</span>
            </div>
        </div>
    </div>
</div>