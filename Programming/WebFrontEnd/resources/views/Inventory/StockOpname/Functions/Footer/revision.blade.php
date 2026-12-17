<script>
    const tbodyTableStockOpname = $('#tableStockOpname tbody');
    const type = document.getElementById('stockOpnameType');
    const warehouseID = document.getElementById('warehouse_id');
    const details = {!! json_encode($details ?? []) !!};

    function selectType(e) {
        $('#total_items').text('0');
        $('#counted_items').text('0');
        $('#shortage_items').text('0');
        $('#reject_units').text('0');
        $('#stockOpnameValue').val(e.value);

        if (e.value == "ALL") {
            $('#containerWarehouseName').hide();
            $('.containerTypeAll').show();
            $('#warehouse_name').val('');
            $('#warehouse_id').val('');
        } else {
            $('#containerWarehouseName').show();
            $('.containerTypeAll').hide();
        }
    }
    
    function calculateStockOpname() {
        let shortageCount = 0;
        let totalReject = 0;
        let countedItems = 0;

        $('#tableStockOpname tbody tr').each(function () {
            let row = $(this);

            let good = parseFloat(String(row.find('.qty-good').val() || 0).replace(/,/g, '')) || 0;

            let reject = parseFloat(String(row.find('.qty-reject').val() || 0).replace(/,/g, '')) || 0;

            let system = parseFloat(String(row.find('[id^="system_"]').text() || 0).replace(/,/g, '')) || 0;

            let total = good + reject;

            row.find('[id^="total_"]').text(Utils.formatCurrency(total));

            if (good && reject && total === system) {
                row.find('[id^="status_"]')
                    .text('Matched')
                    .css({
                        'color': 'green',
                        'font-weight': 'bold'
                    });

                countedItems++;
            } else if (good && reject && total !== system) {
                row.find('[id^="status_"]')
                    .text('Shortage')
                    .css({
                        'color': 'red',
                        'font-weight': 'bold'
                    });

                shortageCount++;
                countedItems++;
            } else {
                row.find('[id^="status_"]')
                    .text('-')
                    .css({
                        'color': 'green',
                        'font-weight': 'bold'
                    });
            }

            totalReject += reject;
        });

        $('#shortage_items').text(Utils.formatCurrency(shortageCount));
        $('#reject_units').text(Utils.formatCurrency(totalReject));
    }

    function showCreateSummary(params) {
        let additionalData = [];
        const sourceTable = document.getElementById('tableStockOpname').getElementsByTagName('tbody')[0];
        const targetTable = document.getElementById('stock_opname_create_modal').getElementsByTagName('tbody')[0];

        additionalData = [];
        targetTable.innerHTML = '';

        const rows = sourceTable.getElementsByTagName('tr');
        
        if (rows.length === 0) {
            targetTable.append(`
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        No data to display.
                    </td>
                </tr>
            `);
        }

        for (let row of rows) {
            const recordRefID = row.querySelector('[data-field="record_RefID"]');
            const quantityUnitRefID = row.querySelector('[data-field="quantityUnit_RefID"]');
            const productRefID = row.querySelector('[data-field="product_RefID"]');
            const productInformation = row.querySelector('[data-field="productInformation"]');
            const uomInformation = row.querySelector('[data-field="uomInformation"]');
            const warehouseRefID = row.querySelector('[data-field="warehouse_RefID"]');
            
            const qtyGoodInput = row.querySelector('[data-field="qty-good"]');
            const qtyRejectInput = row.querySelector('[data-field="qty-reject"]');
            const qtyLossInput = row.querySelector('[data-field="qty-loss"]');
            const remarkInput = row.querySelector('[data-field="remark"]');

            if (
                qtyGoodInput &&
                qtyRejectInput &&
                qtyLossInput &&
                remarkInput &&
                qtyGoodInput.value.trim() !== '' &&
                qtyRejectInput.value.trim() !== '' &&
                qtyLossInput.value.trim() !== '' &&
                remarkInput.value.trim() !== ''
            ) {
                const recordID = recordRefID.value.trim();
                const product = productInformation.value.trim();
                const uom = uomInformation.value.trim();
                const quantityUnitID = quantityUnitRefID.value.trim();
                const productID = productRefID.value.trim();
                const warehouseID = warehouseRefID.value.trim();

                const qtyGood = qtyGoodInput.value.trim();
                const qtyReject = qtyRejectInput.value.trim();
                const qtyLoss = qtyLossInput.value.trim();
                const remark = remarkInput.value.trim();

                const newRow = document.createElement('tr');
                newRow.innerHTML = `
                    <td style="text-wrap: auto;line-height: normal;padding: 0.8rem 0.5rem;">${product}</td>
                    <td style="padding: 0.8rem 0.5rem;">${uom}</td>
                    <td style="text-align: right;padding: 0.8rem 0.5rem;">${qtyGood}</td>
                    <td style="text-align: right;padding: 0.8rem 0.5rem;">${qtyReject}</td>
                    <td style="text-align: right;padding: 0.8rem 0.5rem;">${qtyLoss}</td>
                    <td style="padding: 0.8rem 0.5rem;">${remark}</td>
                `;

                targetTable.appendChild(newRow);

                additionalData.push({
                    recordID: recordID ? parseInt(recordID) : null,
                    entities: {
                        qtyGood: Utils.parseFloatSafe(Utils.removeCommas(qtyGood)),
                        qtyReject: Utils.parseFloatSafe(Utils.removeCommas(qtyReject)),
                        qtyLoss: Utils.parseFloatSafe(Utils.removeCommas(qtyLoss)),
                        quantityUnit_RefID: parseInt(quantityUnitID),
                        product_RefID: parseInt(productID),
                        remarks: remark,
                        warehouse_RefID: parseInt(warehouseID)
                    }
                });
            }
        }

        $("#additional_data").val(JSON.stringify(additionalData));
    }

    function getStockOpnameDetail(warehouseRefID) {
        $("#loadingTableStockOpname").show();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: 'GET',
            url: '{!! route("DeliveryOrder.StockDetail") !!}?combinedBudget_RefID=""&warehouse_RefID=' + warehouseRefID,
            success: async function (data) {
                $("#loadingTableStockOpname").hide();

                if (Array.isArray(data)) {
                    $("#total_items").text(data.length);

                    $.each(data, function (key, value) {
                        let row = null;
                        
                        const findData = details.find((item) => item.product_RefID == value.Product_RefID);

                        if (type.value == "ALL") {
                            row = `
                                <tr>
                                    <input
                                        type="hidden"
                                        id="record_RefID${key}"
                                        data-field="record_RefID"
                                        value="${findData ? findData.sys_id : ''}"
                                    />

                                    <input
                                        type="hidden"
                                        id="quantityUnit_RefID${key}"
                                        data-field="quantityUnit_RefID"
                                        value="${value.QuantityUnit_RefID}"
                                    />

                                    <input
                                        type="hidden"
                                        id="product_RefID${key}"
                                        data-field="product_RefID"
                                        value="${value.Product_RefID}"
                                    />

                                    <input
                                        type="hidden"
                                        id="productInformation${key}"
                                        data-field="productInformation"
                                        value="${value.ProductCode || ''} - ${value.ProductName || ''}"
                                    />

                                    <input
                                        type="hidden"
                                        id="uomInformation${key}"
                                        data-field="uomInformation"
                                        value="${value.QuantityUnitName}"
                                    />

                                    <input
                                        type="hidden"
                                        id="warehouse_RefID${key}"
                                        data-field="warehouse_RefID"
                                        value="${value.Warehouse_RefID}"
                                    />

                                    <td style="text-align: center;">${value.ProductCode}</td>
                                    <td>${value.ProductName}</td>
                                    <td style="text-align: center;">${value.QuantityUnitName}</td>
                                    <td style="text-align: center;" id="system_${key}">${value.QuantityStok}</td>
                                    <td style="text-align: center;">${value.WarehouseCode} - ${value.WarehouseName}</td>
                                    <td>
                                        <input
                                            class="form-control number-only qty-good"
                                            id="qty_good${key}"
                                            data-field="qty-good"
                                            data-row="${key}"
                                            autocomplete="off"
                                            style="border-radius:0px;"
                                            oninput="$('#stockOpnameType').prop('disabled', true)"
                                            value="${findData ? Utils.formatCurrency(findData.qtyGood) : ''}"
                                        />
                                    </td>
                                    <td>
                                        <input
                                            class="form-control number-only qty-reject"
                                            id="qty_reject${key}"
                                            data-field="qty-reject"
                                            data-row="${key}"
                                            autocomplete="off"
                                            style="border-radius:0px;"
                                            oninput="$('#stockOpnameType').prop('disabled', true)"
                                            value="${findData ? Utils.formatCurrency(findData.qtyReject) : ''}"
                                        />
                                    </td>
                                    <td>
                                        <input
                                            class="form-control number-only qty-loss"
                                            id="qty_loss${key}"
                                            data-field="qty-loss"
                                            data-row="${key}"
                                            autocomplete="off"
                                            style="border-radius:0px;"
                                            oninput="$('#stockOpnameType').prop('disabled', true)"
                                            value="${findData ? Utils.formatCurrency(findData.qtyLoss) : ''}"
                                        />
                                    </td>
                                    <td style="text-align: center;" id="total_${key}">0</td>
                                    <td style="text-align: center;" id="status_${key}">-</td>
                                    <td style="text-align: center;">-</td>
                                    <td style="text-align: center;">
                                        <textarea id="remark${key}" data-field="remark" class="form-control">${findData ? findData.remarks : ''}</textarea>
                                    </td>
                                </tr>
                            `;
                        } else {
                            row = `
                                <tr>
                                    <input
                                        type="hidden"
                                        id="record_RefID${key}"
                                        data-field="record_RefID"
                                        value="${findData ? findData.sys_id : ''}"
                                    />

                                    <input
                                        type="hidden"
                                        id="quantityUnit_RefID${key}"
                                        data-field="quantityUnit_RefID"
                                        value="${value.QuantityUnit_RefID}"
                                    />

                                    <input
                                        type="hidden"
                                        id="product_RefID${key}"
                                        data-field="product_RefID"
                                        value="${value.Product_RefID}"
                                    />

                                    <input
                                        type="hidden"
                                        id="productInformation${key}"
                                        data-field="productInformation"
                                        value="${value.ProductCode || ''} - ${value.ProductName || ''}"
                                    />

                                    <input
                                        type="hidden"
                                        id="uomInformation${key}"
                                        data-field="uomInformation"
                                        value="${value.QuantityUnitName}"
                                    />

                                    <input
                                        type="hidden"
                                        id="warehouse_RefID${key}"
                                        data-field="warehouse_RefID"
                                        value="${value.Warehouse_RefID}"
                                    />

                                    <td style="text-align: center;">${value.ProductCode}</td>
                                    <td>${value.ProductName}</td>
                                    <td style="text-align: center;">${value.QuantityUnitName}</td>
                                    <td style="text-align: center;" id="system_${key}">${value.QuantityStok}</td>
                                    <td>
                                        <input
                                            class="form-control number-only qty-good"
                                            id="qty_good${key}"
                                            data-field="qty-good"
                                            data-row="${key}"
                                            autocomplete="off"
                                            style="border-radius:0px;"
                                            oninput="$('#stockOpnameType').prop('disabled', true)"
                                            value="${findData ? Utils.formatCurrency(findData.qtyGood) : ''}"
                                        />
                                    </td>
                                    <td>
                                        <input
                                            class="form-control number-only qty-reject"
                                            id="qty_reject${key}"
                                            data-field="qty-reject"
                                            data-row="${key}"
                                            autocomplete="off"
                                            style="border-radius:0px;"
                                            oninput="$('#stockOpnameType').prop('disabled', true)"
                                            value="${findData ? Utils.formatCurrency(findData.qtyReject) : ''}"
                                        />
                                    </td>
                                    <td>
                                        <input
                                            class="form-control number-only qty-loss"
                                            id="qty_loss${key}"
                                            data-field="qty-loss"
                                            data-row="${key}"
                                            autocomplete="off"
                                            style="border-radius:0px;"
                                            oninput="$('#stockOpnameType').prop('disabled', true)"
                                            value="${findData ? Utils.formatCurrency(findData.qtyLoss) : ''}"
                                        />
                                    </td>
                                    <td style="text-align: center;" id="total_${key}">0</td>
                                    <td style="text-align: center;" id="status_${key}">-</td>
                                    <td style="text-align: center;">-</td>
                                    <td style="text-align: center;">
                                        <textarea id="remark${key}" data-field="remark" class="form-control">${findData ? findData.remarks : ''}</textarea>
                                    </td>
                                </tr>
                            `;
                        }

                        tbodyTableStockOpname.append(row);
                    });
                } else {
                    $("#total_items").text('0');
                }

                calculateStockOpname();
            },
            error: function (textStatus, errorThrown) {
                $("#loadingTableStockOpname").hide();
            }
        });
    }

    function commentWorkflow() {
        const currentComment = document.getElementById('workflow_comment').value || "";

        const swalWithBootstrapButtons = Swal.mixin({
            confirmButtonClass: 'btn btn-success btn-sm',
            cancelButtonClass: 'btn btn-danger btn-sm',
            buttonsStyling: true,
        });

        swalWithBootstrapButtons.fire({
            title: 'Comment',
            text: "Please write your comment here",
            type: 'question',
            input: 'textarea',
            inputValue: currentComment,
            showCloseButton: false,
            showCancelButton: true,
            focusConfirm: false,
            cancelButtonText: '<span style="color:black;"> Cancel </span>',
            confirmButtonText: '<span style="color:black;"> OK </span>',
            cancelButtonColor: '#DDDAD0',
            confirmButtonColor: '#DDDAD0',
            reverseButtons: true
        }).then((result) => {
            if ('value' in result) {
                $("#workflow_comment").val(result.value);

                document.getElementById('stockOpnameForm').requestSubmit();
            }
        });

        $("#stock_opname_create_modal").modal('toggle');
    }

    $('#stockOpnameForm').on('submit', function (e) {
        e.preventDefault();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: 'PUT',
            url: '{!! route("StockOpname.update", $stockOpnameRefID) !!}',
            data: $(this).serialize(),
            beforeSend: function () {
                Utils.showLoading();
            },
            success: function (response) {
                Utils.hideLoading();

                if (response.status == 200) {
                    const swalWithBootstrapButtons = Swal.mixin({
                        confirmButtonClass: 'btn btn-success btn-sm',
                        cancelButtonClass: 'btn btn-danger btn-sm',
                        buttonsStyling: true,
                    });

                    swalWithBootstrapButtons.fire({
                        title: 'Successful !',
                        type: 'success',
                        html: 'Data has been saved. Your transaction number is ' + '<span style="color:#0046FF;font-weight:bold;">' + response.documentNumber + '</span>',
                        showCloseButton: false,
                        showCancelButton: false,
                        focusConfirm: false,
                        confirmButtonText: '<span style="color:black;"> OK </span>',
                        confirmButtonColor: '#4B586A',
                        confirmButtonColor: '#e9ecef',
                        reverseButtons: true
                    }).then((result) => {
                        cancelForm("{{ route('StockOpname.index') }}");
                    });
                } else {
                    ErrorNotif("Revision Stock Opname Failed");
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log(jqXHR.responseJSON);

                Utils.hideLoading();

                if (jqXHR.status === 422) {
                    let errors = jqXHR.responseJSON.errors;

                    // $.each(errors, function (key, value) {
                    //     // console.log(key + ': ' + value[0]);

                    //     if (formList[key]) {
                    //         ErrorHandler.showErrorInputMessage(formList[key].component, formList[key].containerMessageId, formList[key].messageId, value[0]);
                    //     }
                    // });
                }
            }
        });
    });

    $(document).ready(function () {
        selectType(type);
        getStockOpnameDetail(type.value == "ALL" ? '' : warehouseID.value);
    });

    $(document).on('input', '.qty-good, .qty-reject',
        function () {
            calculateStockOpname();
        }
    );
</script>