<!-- GENERAL -->
<script>
    let dataExcel = [];
    let dataSubBudget = [];
    let dataWorks = [];
    let dataProducts = [];
    let dataCurrencies = [];
    let indexSubBudget = null;
    let indexProduct = null;
    let indexWork = null;
    let indexCurrency = null;
    const combinedType = document.getElementById('typeOption');
    const documentTypeRefID = {!! json_encode($documentTypeRefID ?? '') !!};

    function selectType(props) {
        $('#container_table_customer_order_only').hide();
        $('#container_table_budget_only').hide();
        $('#container_table_customer_order_budget').hide();

        if (props.value === "CUSTOMER_ORDER_ONLY") {
            $('#container_table_customer_order_only').show();
            $('[data-type="container_timeline"]').css({
                'display': 'none'
            });
            $('#download_template').attr('href', "{{ route('CustomerOrder.Download') }}?customer_order_type=" + encodeURIComponent('PRODUCT_BASE'));
        } else if (props.value === "BUDGET_ONLY") {
            $('#container_table_budget_only').show();
            $('[data-type="container_timeline"]').css({
                'display': 'block'
            });
            $('#download_template').attr('href', "{{ route('Budget.Download') }}");
        } else if (props.value === "COMBINED_CO_BUDGET") {
            $('#container_table_customer_order_budget').show();
            $('[data-type="container_timeline"]').css({
                'display': 'block'
            });
            $('#download_template').attr('href', "{{ route('CombinedCustomerOrderBudget.Download') }}");
        }

        $("#excel_file").prop("disabled", false);
        $("#uploadFile").css("cursor", "pointer");
        $("#download_template").css({
            "max-width": "fit-content",
            "pointer-events": "auto",
            "opacity": "1"
        });
    }

    function workflowValidate(props) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: 'GET',
            url: '{!! route("Workflow.UserAllowedToSubmit") !!}',
            data: {
                businessDocumentType_RefID: documentTypeRefID,
                combinedBudget_RefID: props.combinedBudgetRefID
            },
            success: function (response) {
                const { status, data } = response;
                
                if (
                    status === 200 &&
                    data &&
                    data[0] &&
                    !data[0].signAccess
                ) {
                    $("#budget_id").val(props.combinedBudgetRefID);
                    $("#budget_code").val(props.combinedBudgetCode);
                    $("#budget_name").val(props.combinedBudgetName);
                    $("#budget_preview").val(`${props.combinedBudgetCode} - ${props.combinedBudgetName}`);
                    $("#budget_preview").css('background-color', '#e9ecef');

                    $("#budget_container").prop("disabled", true);
                    $("#budget_container").css("cursor", "not-allowed");

                    $("#excel_file").prop("disabled", false);
                    $("#uploadFile").css("cursor", "pointer");

                    getCustomSites(props.combinedBudgetRefID);
                } else {
                    Swal.fire("Error", "You are not included in this budget", "error");
                }

                $("#budget_icon").show();
                $("#budget_loading").hide();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log('jqXHR, textStatus, errorThrown', jqXHR, textStatus, errorThrown);

                $("#budget_icon").show();
                $("#budget_loading").hide();
            }
        });
    }

    function findSubBudgetByCode(codeToFind) {
        return dataSubBudget.find(item => item.Code == codeToFind);
    }

    function findWorkByCode(codeToFind) {
        return dataWorks.find(item => item.additionalData.code == codeToFind);
    }

    function findProductByCode(codeToFind) {
        return dataProducts.find(item => item.code == codeToFind);
    }

    function findCurrencyByISOCode(codeToFind) {
        return dataCurrencies.find(item => item.ISOCode == codeToFind);
    }

    function pickSubBudget(index) {
        indexSubBudget = index;
    }

    function pickProduct(index) {
        indexProduct = index;
    }

    function pickWork(index) {
        indexWork = index;
    }

    function pickCurrency(index) {
        indexCurrency = index;
    }

    function addRow() {
        dataExcel.push({
            subBudgetId: null,
            subBudgetCode: null,
            subBudgetName: null,
            workId: null,
            workCode: null,
            workName: null,
            productCOId: null,
            productCOCode: null,
            productCOName: null,
            uomCOId: null,
            uomCOName: null,
            quantityCO: null,
            priceCO: null,
            totalCO: null,
            currencyCOId: null,
            currencyCOCode: null,
            currencyCOName: null,
            productBudgetId: null,
            productBudgetCode: null,
            productBudgetName: null,
            uomBudgetId: null,
            uomBudgetName: null,
            quantityBudget: null,
            priceBudget: null,
            totalBudget: null,
            currencyBudgetId: null,
            currencyBudgetCode: null,
            currencyBudgetName: null
        });

        renderTable();
    }

    function renderTable() {
        const tbody = document.getElementById("table_tbody_customer_order_budget");
        tbody.innerHTML = "";

        dataExcel.forEach((row, index) => {
            const tr = document.createElement("tr");

            if (index === dataExcel.length - 1) {
                tr.innerHTML = `
                    <td style="text-align: center; padding-left: 4px !important;">
                        <div class="d-flex justify-content-center">
                            <!-- ICON PLUS -->
                            <div class="icon-plus d-flex align-items-center justify-content-center" 
                                style="width:20px;height:20px;border-radius:100%;background-color:#4B586A;margin:2px;cursor:pointer;
                                display:${index === dataExcel.length - 1 ? 'flex' : 'none !important'};"
                                onclick="addRow()">
                                <i class="fas fa-plus" style="color:#fff;"></i>
                            </div>
                        </div>
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                `;
            } else {
                tr.innerHTML = `
                    <td style="text-align: center; padding-left: 4px !important;">
                        <div class="d-flex justify-content-center">
                            <!-- ICON MINUS -->
                            <div class="icon-minus d-flex align-items-center justify-content-center" 
                                style="width:20px;height:20px;border-radius:100%;background-color:red;margin:2px;cursor:pointer;display:${index === dataExcel.length - 1 ? 'none !important' : 'flex'};"
                                onclick="removeRow(${index})">
                                <i class="fas fa-minus" style="color:#fff;"></i>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="input-group">
                            <div class="input-group-append">
                                <span class="input-group-text form-control" style="cursor:pointer;">
                                    <a href="javascript:;" data-toggle="modal" data-target="#mySites" onclick="pickSubBudget(${index})" style="color: #000;">
                                        <i class="fas fa-gift"></i>
                                    </a>
                                </span>
                            </div>
                            <input type="text" class="form-control" />
                        </div>
                    </td>
                    <td>
                        <div class="input-group">
                            <div class="input-group-append">
                                <span class="input-group-text form-control" style="cursor:pointer;">
                                    <a href="javascript:;" data-toggle="modal" data-target="#myWorks" onclick="pickWork(${index})" style="color: #000;">
                                        <i class="fas fa-gift"></i>
                                    </a>
                                </span>
                            </div>
                            <input type="text" class="form-control" />
                        </div>
                    </td>
                    <td>
                        <div class="input-group">
                            <div class="input-group-append">
                                <span class="input-group-text form-control" style="cursor:pointer;">
                                    <a href="javascript:;" data-toggle="modal" data-target="#myProductss" onclick="pickProduct(${index})" style="color: #000;">
                                        <i class="fas fa-gift"></i>
                                    </a>
                                </span>
                            </div>
                            <input type="text" class="form-control" />
                        </div>
                    </td>
                    <td>
                        <input type="text" class="form-control number-without-negative" />
                    </td>
                    <td>
                        <input type="text" class="form-control number-without-negative" />
                    </td>
                    <td>
                        <input type="text" class="form-control number-without-negative" readonly />
                    </td>
                    <td>
                        <div class="input-group">
                            <div class="input-group-append">
                                <span class="input-group-text form-control" style="cursor:pointer;">
                                    <a href="javascript:;" data-toggle="modal" data-target="#myCurrencies" onclick="pickCurrency(${index})" style="color: #000;">
                                        <i class="fas fa-gift"></i>
                                    </a>
                                </span>
                            </div>
                            <input type="text" class="form-control" />
                        </div>
                    </td>
                    <td>
                        <div class="input-group">
                            <div class="input-group-append">
                                <span class="input-group-text form-control" style="cursor:pointer;">
                                    <a href="javascript:;" data-toggle="modal" data-target="#myProductss" onclick="pickProduct(${index})" style="color: #000;">
                                        <i class="fas fa-gift"></i>
                                    </a>
                                </span>
                            </div>
                            <input type="text" class="form-control" />
                        </div>
                    </td>
                    <td>
                        <input type="text" class="form-control number-without-negative" />
                    </td>
                    <td>
                        <input type="text" class="form-control number-without-negative" />
                    </td>
                    <td>
                        <input type="text" class="form-control number-without-negative" readonly />
                    </td>
                    <td>
                        <div class="input-group">
                            <div class="input-group-append">
                                <span class="input-group-text form-control" style="cursor:pointer;">
                                    <a href="javascript:;" data-toggle="modal" data-target="#myCurrencies" onclick="pickCurrency(${index})" style="color: #000;">
                                        <i class="fas fa-gift"></i>
                                    </a>
                                </span>
                            </div>
                            <input type="text" class="form-control" />
                        </div>
                    </td>
                `;
            }

            tbody.appendChild(tr);
        });
    }

    function getCustomSites(Project_RefID) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: 'GET',
            url: '{!! route("getNewSite") !!}?project_code=' + Project_RefID,
        })
            .done(function (response) {
                let data = response[0] ? response : [];
                dataSubBudget = data;

                $('#tableSites').DataTable({
                    destroy: true,
                    data: data,
                    deferRender: true,
                    scrollCollapse: true,
                    scroller: true,
                    columns: [
                        {
                            data: null,
                            render: function (data, type, row, meta) {
                                return '<input id="sys_id_site' + (meta.row + 1) + '" value="' + data.Sys_ID + '" data-trigger="sys_id_site" type="hidden">' + (meta.row + 1)
                            }
                        },
                        {
                            data: 'Code',
                            defaultContent: '-',
                            className: "align-middle text-wrap"
                        },
                        {
                            data: 'Name',
                            defaultContent: '-',
                            className: "align-middle text-wrap"
                        }
                    ]
                });
            })
            .fail(function (jqXHR, textStatus, errorThrown) {
                console.error("Error:", errorThrown);
            })
            .always(function (jqXHR, textStatus, errorThrown) {
                $("#loadingSites").hide();
            });
    }

    function getCustomWorks() {
        let table = $('#tableWorks').DataTable({
            processing: true,
            serverSide: true,
            destroy: true,
            info: true,
            paging: true,
            searching: true,
            lengthChange: true,
            pageLength: 10,
            ajax: {
                url: '{!! route("Work.picklist") !!}',
                type: 'GET',
                data: function (d) {
                    // d.combinedBudgetCode = combinedBudgetCode;
                    // d.combinedBudgetSectionCode = combinedBudgetSectionCode;

                    return d;
                },
                dataSrc: function (json) {
                    dataWorks = json.data;

                    // wajib return data untuk DataTable
                    return json.data;
                },
                beforeSend: function () {
                    $('#tableWorks tbody').empty();
                    $("#loadingGetModalWorks").show();
                },
                complete: function () {
                    $("#loadingGetModalWorks").hide();
                },
                error: function (xhr, error, thrown) {
                    $("#loadingGetModalWorks").hide();
                }
            },
            columns: [
                {
                    data: null,
                    render: function (data, type, row, meta) {
                        return '<input id="sys_id_work' + (meta.row + 1) + '" value="' + data.sys_ID + '" data-trigger="sys_id_work" type="hidden">' + (meta.row + 1)
                    }
                },
                {
                    data: null,
                    defaultContent: '-',
                    className: "align-middle text-nowrap",
                    render: function (data, type, row, meta) {
                        return data.additionalData.code
                    }
                },
                {
                    data: 'sys_Text',
                    defaultContent: '-',
                    className: "align-middle text-nowrap"
                }
            ],
            initComplete: function () {
                let api = this.api();

                let $filter = $('#tableWorks_filter');
                let $searchLabel = $filter.find('label');
                let $searchInput = $filter.find('input');

                $searchLabel.css('margin-bottom', '0');
                $searchInput
                    .attr('placeholder', 'Search...')
                    .off('.DT')
                    .on('keypress', function (e) {
                        if (e.which === 13) {
                            api.search(this.value).draw();
                        }
                    });

                if ($('#searchHintWork').length === 0) {
                    $filter.append(
                        '<small id="searchHintWork" class="form-text text-muted" style="margin-bottom: .5rem;">' +
                        'Press <strong>Enter</strong> to start searching.' +
                        '</small>'
                    );
                }
            }
        });
    }

    function getCustomProducts() {
        $(".loadingGetModalProductss").show();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: 'GET',
            url: '{!! route("getProduct") !!}',
        })
            .done(function (response) {
                let data = response.data.data ? response.data.data : [];
                dataProducts = data;

                $('#tableGetProductss').DataTable({
                    destroy: true,
                    data: data,
                    deferRender: true,
                    scrollCollapse: true,
                    scroller: true,
                    columns: [
                        {
                            data: null,
                            render: function (data, type, row, meta) {
                                return '<td class="align-middle text-center">' +
                                    '<input id="sys_id_product' + (meta.row + 1) + '" value="' + data.sys_ID + '" data-trigger="sys_id_product" type="hidden">' +
                                    (meta.row + 1) +
                                    '</td>';
                            }
                        },
                        {
                            data: 'code',
                            defaultContent: '-',
                            className: "align-middle"
                        },
                        {
                            data: 'name',
                            defaultContent: '-',
                            className: "align-middle text-wrap"
                        },
                        {
                            data: 'quantityUnitName',
                            defaultContent: '-',
                            className: "align-middle"
                        }
                    ]
                });
            })
            .fail(function (jqXHR, textStatus, errorThrown) {
                console.error("Error:", errorThrown);
            })
            .always(function (jqXHR, textStatus, errorThrown) {
                $(".loadingGetModalProductss").hide();
            });
    }

    function getCustomCurrencies() {
        $(".loadingCurrencies").show();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: 'GET',
            url: '{!! route("getCurrency") !!}',
        })
            .done(function (response) {
                let data = response.data ? response.data : [];
                dataCurrencies = data;

                $('#tableCurrencies').DataTable({
                    destroy: true,
                    data: data,
                    deferRender: true,
                    scrollCollapse: true,
                    scroller: true,
                    columns: [
                        {
                            data: null,
                            render: function (data, type, row, meta) {
                                return '<td class="align-middle text-center">' +
                                    '<input id="sys_id_currencies' + (meta.row + 1) + '" value="' + data.sys_ID + '" data-trigger="sys_id_currencies" type="hidden">' +
                                    (meta.row + 1) +
                                    '</td>';
                            }
                        },
                        {
                            data: 'ISOCode',
                            defaultContent: '-',
                            className: "align-middle"
                        },
                        {
                            data: 'name',
                            defaultContent: '-',
                            className: "align-middle text-wrap"
                        }
                    ]
                });
            })
            .fail(function (jqXHR, textStatus, errorThrown) {
                console.error("Error:", errorThrown);
            })
            .always(function (jqXHR, textStatus, errorThrown) {
                $(".loadingCurrencies").hide();
            });
    }

    $('#excel_file').on('change', function () {
        let fileName = this.files[0].name;
        $('#excel_name').val(fileName);
        $('#excel_name').css('background-color', '#e9ecef');
    });

    $('#uploadFile input[type=file]').on('change', function () {
        let formData = new FormData();
        formData.append("excel_file", this.files[0]);
        formData.append("_token", "{{ csrf_token() }}");

        $("#excel_name").css("border", "1px solid #ced4da");

        $.ajax({
            type: "POST",
            url: "{{ route('CombinedCustomerOrderBudget.Import') }}",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log('response', response);

                response.rows.slice(2).forEach((row, index) => {
                    const validateSubBudget = findSubBudgetByCode(row[1]);
                    const validateWorkId = row[2] ? findWorkByCode(row[2]) : null;

                    const validateProductCO = row[3] ? findProductByCode(row[3]) : null;
                    const validateCurrencyCO = row[8] ? findCurrencyByISOCode(row[8]) : null;
                    const quantityCO = row[5] && row[5] > 0 ? Utils.parseFloatSafe(row[5]) : Utils.parseFloatSafe(0);
                    const priceCO = row[6] && row[6] > 0 ? Utils.parseFloatSafe(row[6]) : Utils.parseFloatSafe(0);
                    const totalCO = quantityCO * priceCO;

                    const validateProductBudget = row[11] ? findProductByCode(row[11]) : null;
                    const validateCurrencyBudget = row[16] ? findCurrencyByISOCode(row[16]) : null;
                    const quantityBudget = row[13] && row[13] > 0 ? Utils.parseFloatSafe(row[13]) : Utils.parseFloatSafe(0);
                    const priceBudget = row[14] && row[14] > 0 ? Utils.parseFloatSafe(row[14]) : Utils.parseFloatSafe(0);
                    const totalBudget = quantityBudget * priceBudget;

                    if (combinedType.value === "CUSTOMER_ORDER_ONLY") {
                        return;
                    } else if (combinedType.value === "BUDGET_ONLY") {
                        return;
                    } else if (combinedType.value === "COMBINED_CO_BUDGET") {
                        dataExcel.push({
                            subBudgetId: validateSubBudget ? validateSubBudget.Sys_ID : null,
                            subBudgetCode: validateSubBudget ? validateSubBudget.Code : row[1],
                            subBudgetName: validateSubBudget ? validateSubBudget.Name : null,
                            workId: validateWorkId ? validateWorkId.sys_ID : null,
                            workCode: validateWorkId ? validateWorkId.additionalData.code : row[2],
                            workName: validateWorkId ? validateWorkId.sys_Text : null,
                            productCOId: validateProductCO ? validateProductCO.sys_ID : null,
                            productCOCode: validateProductCO ? validateProductCO.code : row[3],
                            productCOName: validateProductCO ? validateProductCO.name : row[4],
                            uomCOId: validateProductCO ? validateProductCO.quantityUnit_RefID : null,
                            uomCOName: validateProductCO ? validateProductCO.quantityUnitName : null,
                            quantityCO: quantityCO,
                            priceCO: priceCO,
                            totalCO: totalCO,
                            currencyCOId: validateCurrencyCO ? validateCurrencyCO.sys_ID : null,
                            currencyCOCode: validateCurrencyCO ? validateCurrencyCO.ISOCode : row[8],
                            currencyCOName: validateCurrencyCO ? validateCurrencyCO.name : null,
                            productBudgetId: validateProductBudget ? validateProductBudget.sys_ID : null,
                            productBudgetCode: validateProductBudget ? validateProductBudget.code : row[11],
                            productBudgetName: validateProductBudget ? validateProductBudget.name : row[12],
                            uomBudgetId: validateProductBudget ? validateProductBudget.quantityUnit_RefID : null,
                            uomBudgetName: validateProductBudget ? validateProductBudget.quantityUnitName : null,
                            quantityBudget: quantityBudget,
                            priceBudget: priceBudget,
                            totalBudget: totalBudget,
                            currencyBudgetId: validateCurrencyBudget ? validateCurrencyBudget.sys_ID : null,
                            currencyBudgetCode: validateCurrencyBudget ? validateCurrencyBudget.ISOCode : row[16],
                            currencyBudgetName: validateCurrencyBudget ? validateCurrencyBudget.name : null
                        });
                    }
                });

                console.log('dataExcel', dataExcel);

                addRow();

                $("#uploadFile").css("cursor", "not-allowed");
                $("#excel_file").prop("disabled", true);
            }
        });
    });
    
    $('#budget_code_list_table').on('click', 'tbody tr', function () {
        const table = $('#budget_code_list_table').DataTable();
        const dataRow = table.row(this).data();

        console.log('combinedType', combinedType.value);

        if (dataRow) {
            const id = dataRow.sys_ID;
            const code = dataRow.code;
            const name = dataRow.name;

            if (combinedType.value !== "SELECT_A_TYPE") {
                selectType({
                    value: combinedType.value
                });
            }
            
            $("#budget_icon").hide();
            $("#budget_loading").show();

            workflowValidate({
                combinedBudgetRefID: id,
                combinedBudgetCode: code,
                combinedBudgetName: name
            });
        }

        $("#budget_code_modal").modal('toggle');
    });

    $(document).ready(function () {
        getCustomWorks();
        getCustomProducts();
        getCustomCurrencies();

        $("#excel_file").prop("disabled", true);
        $("#uploadFile").css("cursor", "not-allowed");
        $("#download_template").css({
            "max-width": "fit-content",
            "pointer-events": "none",
            "opacity": "0.5"
        });
    });
</script>