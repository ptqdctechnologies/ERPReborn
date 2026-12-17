<div class="card-body">
    <div class="row py-3" style="gap: 2rem;">
        <!-- LEFT -->
        <div class="col-md-12 col-lg-5" style="display: flex; flex-direction: column; gap: 1rem;">
            <!-- PURCHASE ORDER -->
            <span>
                @include('Components.purchaseOrder')
            </span>

            <!-- SUPPLIER -->
            <span>
                @include('Components.supplier')
            </span>

            <!-- CURRENCY -->
            <span>
                @include('Components.Forms.currency')
            </span>

            <!-- EXCHANGE RATE -->
            <span>
                @include('Components.exchangeRate')
            </span>

            <!-- PAYMENT TERM -->
            <span>
                @include('Components.termOfPayment')
            </span>
        </div>
        
        <!-- RIGHT -->
        <div class="col-md-12 col-lg-5" style="display: flex; flex-direction: column; gap: 1rem;">
            <!-- DELIVERY FROM -->
            <span>
                @include('Components.deliveryFrom')
            </span>

            <!-- DELIVERY TO -->
            <span>
                @include('Components.deliveryTo')
            </span>
        </div>
    </div>
</div>