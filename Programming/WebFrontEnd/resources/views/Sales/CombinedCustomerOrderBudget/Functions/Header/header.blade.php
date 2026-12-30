<div class="card-body">
  <div class="row py-3" style="gap: 1rem;">
    <!-- LEFT SIDE -->
    <div class="col-md-12 col-lg-5">
      <!-- BUDGET CODE -->
      @include('Components.Forms.budgetCode')

      <!-- TYPE -->
      <div class="row" style="margin-top: 1rem; display: flex;">
        <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0">Type</label>
        <div class="col-5">
          <div>
            <select class="form-control" id="typeOption" name="typeValue" onchange="selectType(this)"
              style="border-radius:0;">
              <option disabled selected value="SELECT_A_TYPE">Select a Type</option>
              <option value="CUSTOMER_ORDER_ONLY">Customer Order Only</option>
              <option value="BUDGET_ONLY">Budget Only</option>
              <option value="COMBINED_CO_BUDGET">Combined Customer Order & Budget</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="col-md-12 col-lg-5">
    </div>
  </div>
</div>