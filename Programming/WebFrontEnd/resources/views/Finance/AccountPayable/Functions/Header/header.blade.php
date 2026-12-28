<div class="card-body">
    <div class="row py-3" style="gap: 2rem;">
        <!-- LEFT -->
        <div class="col-md-12 col-lg-5" style="display: flex; flex-direction: column; gap: 1rem;">
            <!-- SUPPLIER INVOICE NUMBER -->
            <span>
                @include('Components.Forms.supplierInvoiceNumber')
            </span>

            <!-- PAYMENT TO -->
            <span>
                @include('Components.Forms.paymentTo')
            </span>

            <!-- RECEIPT/INVOICE ORIGIN -->
            <span>
                @include('Components.Forms.receiptInvoiceOrigin')
            </span>

            <!-- CONTRACT PO SIGNED -->
            <span>
                @include('Components.Forms.contractPoSigned')
            </span>
        </div>
        
        <!-- RIGHT -->
        <div class="col-md-12 col-lg-5" style="display: flex; flex-direction: column; gap: 1rem;">
            <!-- VAT ORIGIN -->
            <span>
                @include('Components.Forms.vatOrigin')
            </span>

            <!-- VAT NUMBER -->
            <span class="vat-components" style="display: none;">
                @include('Components.Forms.vatNumber')
            </span>

            <!-- FAT/PAT/DO ORIGIN -->
            <span>
                @include('Components.Forms.fatPatDoOrigin')
            </span>

            <!-- NOTES -->
            <span>
                @include('Components.Forms.notes')
            </span>
        </div>
    </div>
</div>