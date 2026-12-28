<script>
    let totalTaxBased = 0;
    let totalVAT = 0;
    let totalWHT = 0;
    let currentIndexPickCOA = null;
    const documentTypeRefID = document.getElementById('document_type_id');
    const valueVAT = document.getElementById('ppn');

    $('#supplier_container').hide();
    $('#supplier_preview').prop("readonly", true);
    $('#supplier_preview').css("background-color", "#e9ecef");

    $('#delivery_from').prop("readonly", true);
    $('#delivery_from').css("background-color", "#e9ecef");
    $('#delivery_to').prop("readonly", true);
    $('#delivery_to').css("background-color", "#e9ecef");

    $('#payment_term').prop("readonly", true);
    $('#payment_term').css("background-color", "#e9ecef");

    function vatValue(params) {
        if (params.value == "no") {
            totalVAT = 0;
            $("#vat_number").val("");
            $(".vat-components").css("display", "none");
            $("#account_payable_details_total_vat").text(Utils.formatCurrency(0));
        } else {
            $(".vat-components").css("display", "block");
        }

        $("#vat_origin_message").hide();
    }

    function receiptOriginValue(params) {
        $("#receipt_origin_message").hide();
    }

    function contractSignedValue(params) {
        $("#contract_signed_message").hide();
    }

    function fatPatDOValue(params) {
        $("#basft_origin_message").hide();
    }

    function pickCOA(index) {
        currentIndexPickCOA = index;
    }

    function onChangeVAT(params) {
        totalVAT = (totalTaxBased * params.value) / 100;
        $("#ppn").css("border", "1px solid #ced4da");
        $("#vat_origin_message").hide();
        document.getElementById('account_payable_details_total_vat').textContent = decimalFormat(totalVAT);
    }

    function calculateTotal() {
        let total = 0;
        let valueVatFix = isNaN(valueVAT.value) ? 0 : valueVAT.value;

        document.querySelectorAll('input[data-field="totalAccountPayable"]').forEach(function (input) {
            let value = parseFloat(input.value.replace(/,/g, ''));

            if (!isNaN(value)) {
                total += value;
            }
        });

        totalTaxBased = total;
        totalVAT = (total * valueVatFix) / 100;

        document.getElementById('account_payable_details_total').textContent = decimalFormat(total);
        document.getElementById('account_payable_details_total_vat').textContent = decimalFormat(totalVAT);
    }

    function calculateTotalLine(index) {
        const getValue = (field) =>
            Utils.parseFloatSafe(Utils.removeCommas($(`#${field}${index}`).val()));

        const qty = Math.floor(getValue('quantityAccountPayable') * 100) / 100;
        const qtyAvailable = getValue('quantityAvailable');
        const pricePurchaseOrder = getValue('pricePurchaseOrder');
        const totalAccountPayable = getValue('totalAccountPayable');
        const whtAccountPayable = getValue('whtAccountPayable');

        if (qty > qtyAvailable) {
            $(`#quantityAccountPayable${index}`).val('');
            $(`#totalAccountPayable${index}`).val('');
            ErrorNotif("Qty AP is over!");

            return;
        } else {
            if (isNaN(qty)) {
                $(`#totalAccountPayable${index}`).val(Utils.formatCurrency(0));
            } else {
                const total = qty * pricePurchaseOrder;
                
                $(`#totalAccountPayable${index}`).val(Utils.formatCurrency(total));
                
                if (whtAccountPayable) {
                    let result = (total * whtAccountPayable) / 100;
                    totalWHT = result;
                    
                    document.getElementById('account_payable_details_total_wht').textContent = currencyTotal(result);
                }
            }
        }

        calculateTotal();
    }

    function calculateWHTLine(index) {
        const getValue = (field) =>
            Utils.parseFloatSafe(Utils.removeCommas($(`#${field}${index}`).val()));

        const whtAccountPayable = getValue('whtAccountPayable');
        const totalAccountPayable = getValue('totalAccountPayable');

        if (whtAccountPayable && parseInt(whtAccountPayable) > 100) {
            $(`#whtAccountPayable${index}`).val('');
            ErrorNotif("WHT is over!");

            return;
        } else {
            if (isNaN(whtAccountPayable)) {
                $(`#totalAccountPayable${index}`).val(Utils.formatCurrency(0));
            } else {
                if (totalAccountPayable) {
                    let result = (totalAccountPayable * whtAccountPayable) / 100;
                    totalWHT = result;

                    document.getElementById('account_payable_details_total_wht').textContent = currencyTotal(result);
                }
            }
        }

        calculateTotal();
    }

    function getVAT() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: 'GET',
            url: '{!! route("getVAT") !!}',
            success: function (response) {
                if (response && Array.isArray(response)) {
                    $('#ppn').empty();
                    $('#ppn').append('<option disabled selected value="Sel..">Sel..</option>');

                    response.forEach(function (project) {
                        $('#ppn').append('<option value="' + project.tariffFixRate + '">' + project.tariffFixRate + '</option>');
                    });
                } else {
                    Swal.fire("Error", "Failed to get VAT rate", "error");
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
            }
        });
    }

    function getPurchaseOrderDetail(purchaseOrderRefID) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: 'GET',
            url: '{{ url("PurchaseOrder") }}/' + purchaseOrderRefID,
            success: function (response) {
                if (
                    response.metadata.HTTPStatusCode === 200 && 
                    response.data && 
                    response.data.length > 0
                ) {
                    console.log('response PO', response);

                    const { data } = response;

                    // SUPPLIER
                    $("#supplier_preview").val(`${data[0].supplierCode} - ${data[0].supplierName}`);
                    $("#supplier_id").val(data[0].supplier_RefID);
                    $("#supplier_name").val(data[0].supplierName);
                    $("#supplier_code").val(data[0].supplierCode);
                    $("#supplier_address").val(data[0].supplierAddress);

                    // CURRENCY
                    $('#currency_preview').css("background-color", "#e9ecef");
                    $("#currency_preview").val(`${data[0].currencyCode} - ${data[0].currencyName}`);
                    $("#currency_id").val(data[0].currency_RefID);
                    $("#currency_name").val(data[0].currencyName);
                    $("#currency_code").val(data[0].currencyCode);

                    // EXCHANGE RATE
                    $("#exchange_rate").val(Utils.formatCurrency(data[0].exchangeRateValue));

                    // PAYMENT TERM
                    $("#payment_term").val(data[0].termOfPaymentName);

                    // DELIVERY FROM
                    $("#delivery_from").val(`(${data[0].supplierCode}) ${data[0].supplierName} - ${data[0].supplierAddress}`);

                    // DELIVERY TO
                    $("#delivery_to").val(data[0].deliveryTo_NonRefID.Address);

                    getPaymentTransfer(data[0].supplier_RefID);

                    $.each(data, function (key, value) {
                        let row = `
                            <tr>
                                <input
                                    type="hidden"
                                    id="quantityAvailable${key}"
                                    value="${value.qtyAvail}"
                                />

                                <input
                                    type="hidden"
                                    id="pricePurchaseOrder${key}"
                                    value="${value.productUnitPriceBaseCurrencyValue}"
                                />

                                <td style="text-align: center;">
                                    ${value.workCode} - ${value.workName}
                                </td>
                                <td style="text-align: left; text-wrap: auto; line-height: normal;">
                                    ${value.productCode} - ${value.productName}
                                </td>
                                <td style="text-align: center;">
                                    ${Utils.formatCurrency(value.quantity)}
                                </td>
                                <td style="text-align: center;">
                                    ${Utils.formatCurrency(value.qtyAvail)}
                                </td>
                                <td style="text-align: center;">
                                    ${Utils.formatCurrency(value.productUnitPriceBaseCurrencyValue)}
                                </td>
                                <td style="text-align: center;">
                                    ${value.quantityUnitName}
                                </td>
                                <td style="text-align: center;">
                                    ${Utils.formatCurrency(value.quantity * value.productUnitPriceBaseCurrencyValue)}
                                </td>
                                <td style="border:1px solid #e9ecef; background-color: white;">
                                    <input 
                                        id="quantityAccountPayable${key}" 
                                        class="form-control number-without-negative" 
                                        autocomplete="off" 
                                        style="border-radius:0px;"
                                        oninput="calculateTotalLine(${key})"
                                    />
                                </td>
                                <td style="border:1px solid #e9ecef; background-color: white;">
                                    <input 
                                        id="totalAccountPayable${key}"
                                        data-field="totalAccountPayable"
                                        class="form-control number-without-negative"
                                        autocomplete="off"
                                        style="border-radius:0px;"
                                        readonly
                                    />
                                </td>
                                <td style="border:1px solid #e9ecef; background-color: white;">
                                    <input 
                                        id="whtAccountPayable${key}" 
                                        class="form-control number-without-negative" 
                                        autocomplete="off" 
                                        style="border-radius:0px;" 
                                        oninput="calculateWHTLine(${key})"
                                    />
                                </td>
                                <td style="border:1px solid #e9ecef; background-color: white;">
                                    <select class="form-control" id="asset${key}">
                                        <option value="0" ${value.asset == '0' && 'selected'}>No</option>
                                        <option value="1" ${value.asset == '1' && 'selected'}>Yes</option>
                                    </select>
                                </td>
                                <td style="border:1px solid #e9ecef; background-color: white; padding-right: .15rem !important;">
                                    <div class="input-group">
                                        <div class="input-group-append">
                                            <span style="border-radius:0;cursor:pointer;" class="input-group-text form-control">
                                                <a data-toggle="modal" data-target="#myGetChartOfAccount" onclick="pickCOA(${key})">
                                                    <img src="{{ asset('AdminLTE-master/dist/img/box.png') }}" width="13" alt="">
                                                </a>
                                            </span>
                                        </div>
                                        <input 
                                            id="coa_id${key}" 
                                            style="border-radius: 0; background-color: white;" 
                                            class="form-control" 
                                            hidden 
                                        />
                                        <input 
                                            id="coa_name${key}" 
                                            style="border-radius: 0; background-color: white;" 
                                            class="form-control" 
                                            readonly 
                                        />
                                    </div>
                                </td>
                            </tr>
                        `;

                        $('#account_payable_table tbody').append(row);
                    });
                } else {
                    Swal.fire("Error", "Failed to get purchase order detail", "error");
                }

                $("#account_payable_loading_table").hide();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                $("#account_payable_loading_table").hide();
            }
        });
    }

    function getBudgetProgress(params) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: 'GET',
            url: '{!! route("BudgetProgress.lastWeekAvailable") !!}',
            data: {
                record_id: params.budgetID
            },
            success: function (response) {
                console.log('response budget progress', response);

                if (response.status &&
                    response.status === 200 && 
                    !response.isAvailable
                ) {
                    getPurchaseOrderDetail(params.purchaseOrderID);

                    $("#account_payable_loading_table").show();
                    $("#purchase_order_preview").val(params.purchaseOrderNumber);
                    $("#purchase_order_preview").css({ 'background-color': '#e9ecef', 'border': '1px solid #ced4da' });
                    $("#purchase_order_id").val(params.purchaseOrderID);
                } else {
                    Swal.fire("Error", "Budget progress from last week has not been entered yet", "error");
                }

                $("#purchase_order_loading").hide();
                $("#purchase_order_icon").show();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log(jqXHR.responseJSON);
                
                $("#purchase_order_loading").hide();
                $("#purchase_order_icon").show();
            }
        });
    }

    function getWorkflow(params) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: 'GET',
            url: '{!! route("Workflow.UserAllowedToSubmit") !!}',
            data: {
                businessDocumentType_RefID: documentTypeRefID.value,
                combinedBudget_RefID: params.budgetID
            },
            success: function (response) {
                if (response.status &&
                    response.status === 200 && 
                    response.data &&
                    response.data.length > 0 &&
                    !response.data[0].signAccess
                ) {
                    getBudgetProgress(params);
                } else {
                    Swal.fire("Error", "You don't have access", "error");

                    $("#purchase_order_loading").hide();
                    $("#purchase_order_icon").show();
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log('jqXHR, textStatus, errorThrown', jqXHR, textStatus, errorThrown);
                Swal.fire("Error", "Workflow Error", "error");

                $("#purchase_order_loading").hide();
                $("#purchase_order_icon").show();
            }
        });
    }

    $('#TableSearchPORevision tbody').on('click', 'tr', function () {
        const table = $('#TableSearchPORevision').DataTable();
        const dataRow = table.row(this).data();

        if (dataRow) {
            const id = dataRow.sys_ID;
            const trano = dataRow.sys_Text;
            const combinedBudgetId = dataRow.additionalData.combinedBudget_RefID;
            const combinedBudgetCode = dataRow.additionalData.combinedBudgetCode;
            const combinedBudgetName = dataRow.additionalData.combinedBudgetName;
            const status = dataRow.additionalData.latestWorkFlowStatus;

            // if (status !== "Final Approval") {
            //     Swal.fire(
            //         CONFIG.MESSAGE.nextTransaction.title,
            //         CONFIG.MESSAGE.nextTransaction.description,
            //         "error"
            //     );
            //     return;
            // }
            
            $("#purchase_order_loading").show();
            $("#purchase_order_icon").hide();

            getWorkflow({
                budgetID: combinedBudgetId,
                budgetCode: combinedBudgetCode,
                budgetName: combinedBudgetName,
                purchaseOrderID: id,
                purchaseOrderNumber: trano,
            });
        }

        $("#mySearchPO").modal('toggle');
    });

    $('#tableCurrencies tbody').on('click', 'tr', function () {
        const table = $('#tableCurrencies').DataTable();
        const dataRow = table.row(this).data();

        if (dataRow) {
            const currencyRefID = dataRow.sys_ID;
            const currencyExchangeRate = dataRow.exchangeRate;
            const currencyISOCode = dataRow.ISOCode;
            const currencyName = dataRow.name;

            if (!currencyExchangeRate) {
                Swal.fire("Error", "Please Call Accounting Staffs to Input Current Exchange Rate. Thank You.", "error");

                return;
            }

            $("#currency_preview").val(`${currencyISOCode} - ${currencyName}`);
            $("#currency_preview").css('background-color', '#e9ecef');
            $("#currency_id").val(currencyRefID);
            $("#currency_name").val(currencyName);
            $("#currency_code").val(currencyISOCode);

            $("#exchange_rate").val(Utils.formatCurrency(currencyExchangeRate));
        }

        $("#myCurrencies").modal('toggle');
    });

    $('#tableGetPaymentTransfer').on('click', 'tbody tr', async function () {
        const table = $('#tableGetPaymentTransfer').DataTable();
        const dataRow = table.row(this).data();

        if (dataRow) {
            const id = dataRow.sys_ID;
            const code = dataRow.code;
            const name = dataRow.name;
            const address = dataRow.address;
            
            if (name === "Others") {
                $(`#payment_to_preview`).removeAttr("disabled");
                $(`#payment_to_preview`).val("");
                $(`#payment_to_preview`).css({ 'background-color': '#fff' });
                $("#payment_to_id").val("");
                $("#payment_to_name").val("");
                $("#payment_to_code").val("");
            } else {
                $(`#payment_to_preview`).val(`${code} - ${name}`);
                $(`#payment_to_preview`).css({ 'background-color': '#e9ecef', 'border': '1px solid #ced4da' });
                $("#payment_to_id").val(id);
                $("#payment_to_name").val(name);
                $("#payment_to_code").val(code);
            }
        }

        $("#payment_to_message").hide();

        $('#myGetPaymentTransfer').modal('toggle');
    });

    $('#tableGetChartOfAccount').on('click', 'tbody tr', async function () {
        const table = $('#tableGetChartOfAccount').DataTable();
        const dataRow = table.row(this).data();

        if (dataRow) {
            const id = dataRow.sys_ID;
            const preview = dataRow.sys_Text;

            $(`#coa_id${currentIndexPickCOA}`).val(id);
            $(`#coa_name${currentIndexPickCOA}`).val(preview);
            $(`#coa_name${currentIndexPickCOA}`).css({ "background-color": "#e9ecef" });

            currentIndexPickCOA = null;
        }

        $('#myGetChartOfAccount').modal('toggle');
    });

    $(document).ready(function () {
        getVAT();
        getModalPurchaseOrder();
    });
</script>