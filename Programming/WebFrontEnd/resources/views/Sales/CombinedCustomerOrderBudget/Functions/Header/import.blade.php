<div class="card-body">
  <div class="row py-3" style="gap: 1rem;">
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
      <div class="row">
        <div class="card-body table-responsive p-0" style="height: 230px; border: 1px solid #e9ecef;">
          <table class="table table-head-fixed" id="table_customer_order_budget">
            <thead>
              <tr>
                <th rowspan="2" style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;border-left:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;vertical-align:middle;width: 70px;">
                  Action
                </th>
                <th rowspan="2" style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;border-left:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;vertical-align:middle;">
                  Sub Budget
                </th>
                <th rowspan="2" style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;border-left:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;vertical-align:middle;">
                  Work ID
                </th>
                <th colspan="5" style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;border-left:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;vertical-align:middle;">
                  Customer Order
                </th>
                <th colspan="5" style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;border-left:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;vertical-align:middle;">
                  Budget
                </th>
              </tr>
              <tr style="position: sticky; top: 32px; z-index: 10;">
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;">
                  Product ID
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
                  Currency
                </th>
                <th style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;background-color: #4B586A;color: #fff;">
                  Product ID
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
                  Currency
                </th>
              </tr>
            </thead>
            <tbody id="table_tbody_customer_order_budget"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>