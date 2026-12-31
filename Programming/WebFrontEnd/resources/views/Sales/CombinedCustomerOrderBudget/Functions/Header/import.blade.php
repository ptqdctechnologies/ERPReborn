<div class="card-body">
  <div class="row pt-3" style="gap: 1rem;">
    <!-- UPLOAD FILE -->
    <div class="col-md-12 col-lg-5">
      <div class="row">
        <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0">Upload File</label>
        <div class="col-5 d-flex">
          <div>
            <span class="input-group-text form-control" style="border-radius: 0;">
              <label id="uploadFile" style="display: block;margin-bottom: 0; cursor: pointer;">
                <i class="fas fa-paperclip"></i>
                <input type="file" id="excel_file" accept=".xls,.xlsx" style="display:none;">
              </label>
            </span>
          </div>
          <div style="flex: 100%;">
            <div class="input-group">
              <input type="text" id="excel_name" class="form-control" readonly
                style="border-radius:0; background-color: white;">
            </div>
          </div>
        </div>
      </div>
      <div class="row" style="margin-top: .3rem;">
        <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0"></label>
        <a id="download_template" class="col">
          Download Template
        </a>
      </div>
    </div>

    <!-- TABLE CO ONLY -->
    <div class="col-12 p-0" id="container_table_customer_order_only" style="display: none;">
      <div class="row">
        <div class="card-body table-responsive p-0" style="height: 230px; border: 1px solid #e9ecef;">
          <table class="table table-head-fixed text-nowrap table-sm" id="table_customer_order_only">
            <thead>
              <tr>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;border-left:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;width: 70px;">
                  Action
                </th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;">
                  Sub Budget
                </th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;">
                  Work ID
                </th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;">
                  Product
                </th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;">
                  UOM
                </th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;">
                  Currency
                </th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;">
                  Qty
                </th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;">
                  Price
                </th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;">
                  Total
                </th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;">
                  Notes
                </th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>

    <!-- TABLE BUDGET ONLY -->
    <div class="col-12 p-0" id="container_table_budget_only" style="display: none;">
      <div class="row">
        <div class="card-body table-responsive p-0" style="height: 230px; border: 1px solid #e9ecef;">
          <table class="table table-head-fixed text-nowrap table-sm" id="table_budget_only">
            <thead>
              <tr>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;border-left:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;width: 70px;">
                  Action
                </th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;">
                  Sub Budget
                </th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;">
                  Work ID
                </th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;">
                  Product
                </th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;">
                  Currency
                </th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;">
                  Qty
                </th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;">
                  Price
                </th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;">
                  Total
                </th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>

    <!-- TABLE COMBINED CUSTOMER & BUDGET -->
    <div class="col-12 p-0" id="container_table_customer_order_budget" style="display: none;">
      <div class="row m-0">
        <div class="card-body table-responsive p-0" style="min-height: 230px; max-height: 500px; border: 1px solid #e9ecef;">
          <table class="table table-head-fixed" id="table_customer_order_budget">
            <thead>
              <tr>
                <th rowspan="2" style="width: 72px; border-left: 1px solid #e9ecef;">
                  Action
                </th>
                <th rowspan="2" style="min-width: 190px;">
                  Sub Budget
                </th>
                <th rowspan="2" style="min-width: 190px;">
                  Work ID
                </th>
                <th colspan="5">
                  Customer Order
                </th>
                <th colspan="6" class="header-budget-group">
                  Budget
                </th>
              </tr>
              <tr>
                <th style="min-width: 220px;">
                  Product
                </th>
                <th style="min-width: 100px;">
                  Qty
                </th>
                <th style="min-width: 140px;">
                  Price
                </th>
                <th style="min-width: 155px;">
                  Total
                </th>
                <th style="min-width: 135px;">
                  Currency
                </th>
                <th class="header-budget-col budget-col-divider" style="width: 68px;">
                  Action
                </th>
                <th class="header-budget-col" style="min-width: 220px;">
                  Product
                </th>
                <th class="header-budget-col" style="min-width: 100px;">
                  Qty
                </th>
                <th class="header-budget-col" style="min-width: 140px;">
                  Price
                </th>
                <th class="header-budget-col" style="min-width: 155px;">
                  Total
                </th>
                <th class="header-budget-col" style="min-width: 135px;">
                  Currency
                </th>
              </tr>
            </thead>
            <tbody id="table_tbody_customer_order_budget"></tbody>
          </table>
        </div>

        <!-- FOOTER -->
        <div class="card-body">
          <div class="row">
            <div class="col">
              <div class="row text-red" id="table_customer_order_budget_message" style="display: none;">
                Please input at least one item.
              </div>
            </div>
            <div class="col" style="margin-right: 20px; font-size: 0.77rem; color: #212529; font-weight: 600;">
              <div class="col text-right" style="margin-bottom: 0.6rem;">
                Total Customer Order: <span id="table_customer_order_total">0.00</span>
              </div>
              <div class="col text-right">
                Total Budget: <span id="table_budget_total">0.00</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>