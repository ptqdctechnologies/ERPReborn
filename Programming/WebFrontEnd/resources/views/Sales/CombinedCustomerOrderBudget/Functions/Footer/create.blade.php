<script>
    let dataSubBudget = [];
    let dataProducts = [];
    let dataWorks = [];
    let dataCurrencies = [];
    let dataExcel = [];
    let dataTimelineDate = [];
    let indexSubBudget = null;
    let indexWork = null;
    let indexProduct = null;
    let indexCurrencyCO = null;
    let indexCurrencyBudget = null;
    let indexStartDate = null;
    const budgetID = document.getElementById("budget_id");
    const documentTypeRefID = {!! json_encode($documentTypeRefID ?? '') !!};
    const defaultRow = {
        entities: {
            combinedBudgetSection_RefID: '',
            combinedBudgetSectionCode: '',
            combinedBudgetSectionName: '',
            work_RefID: '',
            workCode: '',
            product_RefID: '',
            productCode: '',
            productName: '',
            quantityUnit_RefID: '',
            qtyCO: '',
            priceCO: '',
            totalCO: '',
            currencyCO_RefID: '',
            currencyCOISOCode: '',
            currencyCOName: '',
            currencyCOExchangeRate: '',
            qtyBudget: '',
            priceBudget: '',
            totalBudget: '',
            currencyBudget_RefID: '',
            currencyBudgetISOCode: '',
            currencyBudgetName: '',
            currencyBudgetExchangeRate: '',
            isDefault: true
        }
    };

    function getDefaultRow() {
        return JSON.parse(JSON.stringify(defaultRow));
    }

    function addRow() {
        dataExcel.push(getDefaultRow());

        renderDetailTable();
    }

    function removeRow(index) {
        dataExcel.splice(index, 1);
        renderDetailTable();
    }

    function updateField(index, field, value) {
        dataExcel[index].entities[field] = value;

        renderTimeline();
        console.log("Updated:", dataExcel); // untuk debugging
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

    function findTimelineDateByCode(codeToFind) {
        return dataTimelineDate.find(item => item && item.code == codeToFind);
    }

    function pickSubBudget(index) {
        indexSubBudget = index;
    }

    function pickWork(index) {
        indexWork = index;
    }

    function pickProduct(index) {
        indexProduct = index;
    }

    function pickCurrencyCO(index) {
        indexCurrencyCO = index;
    }

    function pickCurrencyBudget(index) {
        indexCurrencyBudget = index;
    }

    function getCustomSites(projectRefID) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: 'GET',
            url: '{!! route("getNewSite") !!}?project_code=' + projectRefID,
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

    function workflowValidate(combinedBudgetRefID, combinedBudgetCode, combinedBudgetName) {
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
                combinedBudget_RefID: combinedBudgetRefID
            },
            success: function (response) {
                if (response.status === 200 && !response.data[0].signAccess) {
                    // getBudgetProgress(combinedBudgetRefID, combinedBudgetCode, combinedBudgetName);

                    $("#budget_id").val(combinedBudgetRefID);
                    $("#budget_code").val(combinedBudgetCode);
                    $("#budget_name").val(combinedBudgetName);
                    $("#budget_preview").val(`${combinedBudgetCode} - ${combinedBudgetName}`);
                    $("#budget_preview").css('background-color', '#e9ecef');

                    $("#type_import_from_excel").prop("disabled", false);
                    $("#type_add_manually").prop("disabled", false);

                    $("#myProjectsTrigger").prop("disabled", true);
                    $("#myProjectsTrigger").css("cursor", "not-allowed");

                    $("#excel_file").prop("disabled", false);
                    $("#uploadFile").css("cursor", "pointer");

                    getCustomSites(combinedBudgetRefID);

                    getCustomWorks();
                } else {
                    // $("#budget_icon").show();
                    // $("#budget_loading").hide();

                    Swal.fire("Error", "You are not included in this budget", "error");
                }

                $("#budget_icon").show();
                $("#budget_loading").hide();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log('jqXHR, textStatus, errorThrown', jqXHR, textStatus, errorThrown);
                Swal.fire("Error", "Data Error", "error");

                $("#budget_loading").css({ "display": "none" });
                $("#myProjectSecondTrigger").css({ "display": "block" });
            }
        });
    }

    function renderTimeline() {
        $('#table_timeline tbody').empty();

        // 1. Simpan data timeline sebelumnya agar tanggal tidak hilang
        const previousTimeline = new Map();

        dataTimelineDate.forEach(item => {
            const key = `${item.entities.combinedSubBudget_RefID}_${item.entities.workStructure_RefID}`;

            previousTimeline.set(key, {
                startDateTimeTZ: item.entities.scheduleItemList[0].entities.startDateTimeTZ,
                finishDateTimeTZ: item.entities.scheduleItemList[0].entities.finishDateTimeTZ
            });
        });

        // 2. Grouping data berdasarkan kombinasi Sub-Budget dan Work
        const groupingDataExcelByWork = dataExcel.reduce((acc, currentItem) => {
            const subBudgetCode = currentItem.entities.combinedBudgetSectionCode;
            const workCode = currentItem.entities.workCode;

            const validateSubBudget = findSubBudgetByCode(subBudgetCode);
            const validateWork = findWorkByCode(workCode);

            const key = `${currentItem.entities.combinedBudgetSection_RefID}_${currentItem.entities.work_RefID}`;

            const isExist = acc.some(item => item.key === key);

            if (!isExist && validateSubBudget && validateWork) {
                acc.push({
                    key,
                    row: currentItem
                });
            }

            return acc;
        }, []);

        // 3. Bangun ulang dataTimelineDate
        dataTimelineDate = groupingDataExcelByWork.map((group, index) => {
            const row = group.row;

            const filterData = dataExcel.filter(val =>
                val.entities.combinedBudgetSection_RefID == row.entities.combinedBudgetSection_RefID &&
                val.entities.work_RefID == row.entities.work_RefID
            );

            const previousDate = previousTimeline.get(group.key);

            return {
                index: index + 1,
                entities: {
                    combinedSubBudget_RefID: Number(row.entities.combinedBudgetSection_RefID),
                    workStructure_RefID: Number(row.entities.work_RefID),

                    productItemList: filterData.map((item, productIndex) => ({
                        index: productIndex + 1,
                        recordID: Number(item.entities.product_RefID),
                        entities: {
                            productName: item.entities.productName,
                            customerOrder: {
                                recordID: null,
                                entities: {
                                    customerProductName: null,
                                    quantityUnit_RefID: item.entities.quantityUnit_RefID,
                                    quantity: item.entities.qtyCO,
                                    productUnitPriceCurrency_RefID: item.entities.currencyCO_RefID,
                                    productUnitPriceCurrencyValue: item.entities.priceCO,
                                    productUnitPriceCurrencyExchangeRate: item.entities.currencyCOExchangeRate
                                }
                            },
                            budget: {
                                recordID: null,
                                entities: {
                                    quantityUnit_RefID: item.entities.quantityUnit_RefID,
                                    quantity: item.entities.qtyBudget,
                                    productUnitPriceCurrency_RefID: item.entities.currencyBudget_RefID,
                                    productUnitPriceCurrencyValue: item.entities.priceBudget,
                                    productUnitPriceCurrencyExchangeRate: item.entities.currencyBudgetExchangeRate
                                }
                            }
                        }
                    })),

                    scheduleItemList: [
                        {
                            index: 1,
                            entities: {
                                startDateTimeTZ: previousDate?.startDateTimeTZ ?? null,
                                finishDateTimeTZ: previousDate?.finishDateTimeTZ ?? null
                            }
                        }
                    ]
                }
            };
        });

        // 4. Render timeline
        dataTimelineDate.forEach((timeline, index) => {
            const row = groupingDataExcelByWork[index].row;

            const startDate = timeline.entities.scheduleItemList[0].entities.startDateTimeTZ;
            const endDate = timeline.entities.scheduleItemList[0].entities.finishDateTimeTZ;

            const componentStartDate = `
                <input
                    type="text"
                    class="form-control datetimepicker-input"
                    name="data_timeline[${index}][startDate]"
                    id="dateStart${index}"
                    onkeydown="return false"
                    data-target="#dateTimelineStart${index}"
                    value="${startDate ?? ''}"
                    autocomplete="off"
                    style="border-radius: unset; ${startDate ? 'background-color: #E9ECEF;' : ''}"
                />
            `;

            const componentEndDate = `
                <input
                    type="text"
                    class="form-control datetimepicker-input"
                    name="data_timeline[${index}][endDate]"
                    id="dateEnd${index}"
                    onkeydown="return false"
                    data-target="#dateTimelineEnd${index}"
                    value="${endDate ?? ''}"
                    autocomplete="off"
                    style="border-radius: unset; ${endDate ? 'background-color: #E9ECEF;' : ''}"
                />
            `;

            $('#table_timeline tbody').append(`
                <tr>
                    <input
                        type="hidden"
                        name="data_timeline[${index}][projectSectionItemRefID]"
                        value="${row.entities.combinedBudgetSection_RefID}"
                    />

                    <input
                        type="hidden"
                        name="data_timeline[${index}][workStructureRefID]"
                        value="${row.entities.work_RefID}"
                    />

                    <td style="padding: 5px;">
                        <input
                            type="text"
                            class="form-control"
                            readonly
                            value="${row.entities.combinedBudgetSectionCode} - ${row.entities.combinedBudgetSectionName}"
                        />
                    </td>

                    <td style="padding: 5px;">
                        <input
                            type="text"
                            class="form-control"
                            readonly
                            value="${row.entities.workCode} - ${row.entities.workName}"
                        />
                    </td>

                    <td style="padding: 5px;">
                        <div class="input-group date" id="dateTimelineStart${index}" data-target-input="nearest">
                            <div class="input-group-append" data-target="#dateTimelineStart${index}" data-toggle="datetimepicker">
                                <div class="input-group-text">
                                    <i class="fa fa-calendar"></i>
                                </div>
                            </div>
                            ${componentStartDate}
                        </div>
                    </td>

                    <td style="padding: 5px;">
                        <div class="input-group date" id="dateTimelineEnd${index}" data-target-input="nearest">
                            <div class="input-group-append" data-target="#dateTimelineEnd${index}" data-toggle="datetimepicker">
                                <div class="input-group-text">
                                    <i class="fa fa-calendar"></i>
                                </div>
                            </div>
                            ${componentEndDate}
                        </div>
                    </td>
                </tr>
            `);

            // 5. Initialize Start Date picker
            $(`#dateTimelineStart${index}`).datetimepicker({
                format: 'L',
                widgetPositioning: {
                    horizontal: 'auto',
                    vertical: 'bottom'
                }
            });

            $(`#dateTimelineStart${index}`).on('change.datetimepicker', function () {
                const value = $(`#dateStart${index}`).val();

                dataTimelineDate[index].entities.scheduleItemList[0].entities.startDateTimeTZ = value || null;

                if (value) {
                    $(`#dateStart${index}`).css({
                        "background-color": "#e9ecef",
                        "border": "1px solid #ced4da"
                    });
                }
            });

            // 6. Initialize End Date picker
            $(`#dateTimelineEnd${index}`).datetimepicker({
                format: 'L',
                widgetPositioning: {
                    horizontal: 'auto',
                    vertical: 'bottom'
                }
            });

            $(`#dateTimelineEnd${index}`).on('change.datetimepicker', function () {
                const value = $(`#dateEnd${index}`).val();

                dataTimelineDate[index].entities.scheduleItemList[0].entities.finishDateTimeTZ = value || null;

                if (value) {
                    $(`#dateEnd${index}`).css({
                        "background-color": "#e9ecef",
                        "border": "1px solid #ced4da"
                    });
                }
            });
        });
    }

    function renderDetailTable() {
        const tbody = document.getElementById("tbody_table_import_from_excel");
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
                    <td style="padding: 5px;">
                        <div class="input-group">
                            <div class="input-group-append">
                                <span style="border-radius:0;cursor:pointer;" class="input-group-text form-control" data-toggle="modal" data-target="#mySites" onclick="pickSubBudget(${index})">
                                    <img src="{{ asset('AdminLTE-master/dist/img/box.png') }}" width="13" alt="box${index}">
                                </span>
                            </div>
                            <input 
                                type="hidden" 
                                id="combinedBudgetSection_RefID${index}" 
                                value="${row.entities.combinedBudgetSection_RefID}">
                            <input 
                                type="text" 
                                id="combinedBudgetSectionName${index}" 
                                class="form-control" 
                                readonly 
                                value="${row.entities.combinedBudgetSectionCode || '-'}${row.entities.combinedBudgetSectionName ? ' - ' + row.entities.combinedBudgetSectionName : ''}" 
                                onchange="updateField(${index}, 'combinedBudgetSectionName', this.value)" 
                                style="background-color: ${row.entities.combinedBudgetSectionName ? '#e9ecef' : 'white'}; border: ${row.entities.combinedBudgetSection_RefID ? '1px solid #ced4da' : '1px solid red'}">
                        </div>
                    </td>
                    <td style="padding: 5px;">
                        <div class="input-group">
                            <div class="input-group-append">
                                <span style="border-radius:0;cursor:pointer;" class="input-group-text form-control" data-toggle="modal" data-target="#myWorks" onclick="pickWork(${index})">
                                    <img src="{{ asset('AdminLTE-master/dist/img/box.png') }}" width="13" alt="box${index}">
                                </span>
                            </div>
                            <input 
                                type="hidden" 
                                id="work_RefID${index}" 
                                value="${row.entities.work_RefID}">
                            <input 
                                type="text" 
                                id="workName${index}" 
                                class="form-control" 
                                readonly 
                                value="${row.entities.workCode || '-'}${row.entities.workName ? ' - ' + row.entities.workName : ''}" 
                                onchange="updateField(${index}, 'workName', this.value)" 
                                style="background-color: ${row.entities.workName ? '#e9ecef' : 'white'}; border: ${row.entities.work_RefID ? '1px solid #ced4da' : '1px solid red'}">
                        </div>
                    </td>
                    <td style="padding: 5px;">
                        <div class="input-group">
                            <div class="input-group-append">
                                <span style="border-radius:0;cursor:pointer;" class="input-group-text form-control" data-toggle="modal" data-target="#myProductss" onclick="pickProduct(${index})">
                                    <img src="{{ asset('AdminLTE-master/dist/img/box.png') }}" width="13" alt="box${index}">
                                </span>
                            </div>
                            <input 
                                type="hidden" 
                                id="product_RefID${index}" 
                                value="${row.entities.product_RefID}">
                            <input 
                                type="text" 
                                id="productName${index}" 
                                class="form-control" 
                                readonly 
                                value="${row.entities.productCode || '-'}${row.entities.productName ? ' - ' + row.entities.productName : ''}" 
                                onchange="updateField(${index}, 'productName', this.value)" 
                                style="background-color: ${row.entities.productName ? '#e9ecef' : 'white'}; border: ${row.entities.product_RefID ? '1px solid #ced4da' : '1px solid red'}">
                        </div>
                    </td>
                    <td style="padding: 5px;">
                        <div class="input-group">
                            <input
                                class="form-control number-without-negative"
                                id="qtyCO${index}"
                                autocomplete="off"
                                style="border-radius:0px;"
                                value="${Utils.formatCurrency(row.entities.qtyCO)}"
                                onchange="updateField(${index}, 'qtyCO', Utils.removeCommas(this.value))"
                            />
                        </div>
                    </td>
                    <td style="padding: 5px;">
                        <div class="input-group">
                            <input
                                class="form-control number-without-negative"
                                id="priceCO${index}"
                                autocomplete="off"
                                style="border-radius:0px;"
                                value="${Utils.formatCurrency(row.entities.priceCO)}"
                                onchange="updateField(${index}, 'priceCO', Utils.removeCommas(this.value))"
                            />
                        </div>
                    </td>
                    <td style="padding: 5px;">
                        <div class="input-group">
                            <input
                                class="form-control number-without-negative"
                                id="totalCO${index}"
                                autocomplete="off"
                                readonly
                                style="border-radius:0px;"
                                value="${Utils.formatCurrency(row.entities.totalCO)}"
                                onchange="updateField(${index}, 'totalCO', Utils.removeCommas(this.value))"
                            />
                        </div>
                    </td>
                    <td style="padding: 5px;">
                        <div class="input-group">
                            <div class="input-group-append">
                                <span style="border-radius:0;cursor:pointer;" class="input-group-text form-control" data-toggle="modal" data-target="#myCurrencies" onclick="pickCurrencyCO(${index})">
                                    <img src="{{ asset('AdminLTE-master/dist/img/box.png') }}" width="13" alt="box${index}">
                                </span>
                            </div>
                            <input 
                                type="hidden" 
                                id="currencyCO_RefID${index}" 
                                value="${row.entities.currencyCO_RefID}">
                            <input 
                                type="text" 
                                id="currencyCOName${index}" 
                                class="form-control" 
                                readonly 
                                value="${row.entities.currencyCOISOCode || '-'}${row.entities.currencyCOName ? ' - ' + row.entities.currencyCOName : ''}" 
                                onchange="updateField(${index}, 'currencyCOName', this.value)" 
                                style="background-color: ${row.entities.currencyCOName ? '#e9ecef' : 'white'}; border: ${row.entities.currencyCO_RefID ? '1px solid #ced4da' : '1px solid red'}">
                        </div>
                    </td>
                    <td style="padding: 5px;">
                        <div class="input-group">
                            <input
                                class="form-control number-without-negative"
                                id="qtyBudget${index}"
                                autocomplete="off"
                                style="border-radius:0px;"
                                value="${Utils.formatCurrency(row.entities.qtyBudget)}"
                                onchange="updateField(${index}, 'qtyBudget', Utils.removeCommas(this.value))"
                            />
                        </div>
                    </td>
                    <td style="padding: 5px;">
                        <div class="input-group">
                            <input
                                class="form-control number-without-negative"
                                id="priceBudget${index}"
                                autocomplete="off"
                                style="border-radius:0px;"
                                value="${Utils.formatCurrency(row.entities.priceBudget)}"
                                onchange="updateField(${index}, 'priceBudget', Utils.removeCommas(this.value))"
                            />
                        </div>
                    </td>
                    <td style="padding: 5px;">
                        <div class="input-group">
                            <input
                                class="form-control number-without-negative"
                                id="totalBudget${index}"
                                autocomplete="off"
                                readonly
                                style="border-radius:0px;"
                                value="${Utils.formatCurrency(row.entities.totalBudget)}"
                                onchange="updateField(${index}, 'totalBudget', Utils.removeCommas(this.value))"
                            />
                        </div>
                    </td>
                    <td style="padding: 5px;">
                        <div class="input-group">
                            <div class="input-group-append">
                                <span style="border-radius:0;cursor:pointer;" class="input-group-text form-control" data-toggle="modal" data-target="#myCurrencies" onclick="pickCurrencyBudget(${index})">
                                    <img src="{{ asset('AdminLTE-master/dist/img/box.png') }}" width="13" alt="box${index}">
                                </span>
                            </div>
                            <input 
                                type="hidden" 
                                id="currencyBudget_RefID${index}" 
                                value="${row.entities.currencyBudget_RefID}">
                            <input 
                                type="text" 
                                id="currencyBudgetName${index}" 
                                class="form-control" 
                                readonly 
                                value="${row.entities.currencyBudgetISOCode || '-'}${row.entities.currencyBudgetName ? ' - ' + row.entities.currencyBudgetName : ''}" 
                                onchange="updateField(${index}, 'currencyBudgetName', this.value)" 
                                style="background-color: ${row.entities.currencyBudgetName ? '#e9ecef' : 'white'}; border: ${row.entities.currencyBudget_RefID ? '1px solid #ced4da' : '1px solid red'}">
                        </div>
                    </td>
                `;
            }

            tbody.appendChild(tr);

            $(`#qtyCO${index}`).on('keyup', function () {
                const value = $(this).val().replace(/,/g, '');
                const priceValue = $(`#priceCO${index}`).val().replace(/,/g, '');
                const total = parseFloat(value || 0) * parseFloat(priceValue || 0);

                $(`#totalCO${index}`).val(Utils.formatCurrency(total));
                updateField(index, 'totalCO', Number(total.toFixed(2)));
            });

            $(`#priceCO${index}`).on('keyup', function () {
                const value = $(this).val().replace(/,/g, '');
                const qtyValue = $(`#qtyCO${index}`).val().replace(/,/g, '');
                const total = parseFloat(value || 0) * parseFloat(qtyValue || 0);

                $(`#totalCO${index}`).val(Utils.formatCurrency(total));
                updateField(index, 'totalCO', Number(total.toFixed(2)));
            });

            $(`#qtyBudget${index}`).on('keyup', function () {
                const value = $(this).val().replace(/,/g, '');
                const priceValue = $(`#priceBudget${index}`).val().replace(/,/g, '');
                const total = parseFloat(value || 0) * parseFloat(priceValue || 0);

                $(`#totalBudget${index}`).val(Utils.formatCurrency(total));
                updateField(index, 'totalBudget', Number(total.toFixed(2)));
            });

            $(`#priceBudget${index}`).on('keyup', function () {
                const value = $(this).val().replace(/,/g, '');
                const qtyValue = $(`#qtyBudget${index}`).val().replace(/,/g, '');
                const total = parseFloat(value || 0) * parseFloat(qtyValue || 0);

                $(`#totalBudget${index}`).val(Utils.formatCurrency(total));
                updateField(index, 'totalBudget', Number(total.toFixed(2)));
            });
        });

        renderTimeline();
    }

    $('#uploadFile input[type=file]').on('change', function () {
        let files = this.files[0];
        let formData = new FormData();
        formData.append("excel_file", files);
        formData.append("_token", "{{ csrf_token() }}");

        dataExcel = [];

        $.ajax({
            url: "{{ route('CombinedCustomerOrderBudget.Import') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                $('#table_import_from_excel tbody').empty();

                if (res.rows[0].length != 13) {
                    $("#excel_file").val("");

                    Swal.fire("Error", "The Excel file format is invalid. Please check the file format.", "error");
                } else {
                    res.rows.slice(1).forEach((row, index) => {
                        const validateSubBudget = findSubBudgetByCode(row[1]);
                        const validateWork = findWorkByCode(row[2]);
                        const validateProduct = findProductByCode(row[3]);
                        const validateCurrencyCO = findCurrencyByISOCode(row[8]);
                        const validateCurrencyBudget = findCurrencyByISOCode(row[12]);

                        dataExcel.push({
                            entities: {
                                combinedBudgetSection_RefID: validateSubBudget ? validateSubBudget.Sys_ID : '',
                                combinedBudgetSectionCode: validateSubBudget ? validateSubBudget.Code : row[1],
                                combinedBudgetSectionName: validateSubBudget ? validateSubBudget.Name : row[2],
                                work_RefID: validateWork ? validateWork.sys_ID : '',
                                workCode: validateWork ? validateWork.additionalData.code : row[2],
                                workName: validateWork ? validateWork.sys_Text : '',
                                product_RefID: validateProduct ? validateProduct.sys_ID : '',
                                productCode: validateProduct ? validateProduct.code : row[3],
                                productName: validateProduct ? validateProduct.name : row[4],
                                quantityUnit_RefID: validateProduct ? validateProduct.quantityUnit_RefID : '',
                                qtyCO: row[5] > 0 ? Utils.parseFloatSafe(row[5]) : Utils.parseFloatSafe(0),
                                priceCO: row[6] > 0 ? Utils.parseFloatSafe(row[6]) : Utils.parseFloatSafe(0),
                                totalCO: row[7] > 0 ? Utils.parseFloatSafe(row[7]) : Utils.parseFloatSafe(0),
                                currencyCO_RefID: validateCurrencyCO ? validateCurrencyCO.sys_ID : '',
                                currencyCOISOCode: validateCurrencyCO ? validateCurrencyCO.ISOCode : row[8],
                                currencyCOName: validateCurrencyCO ? validateCurrencyCO.name : '',
                                currencyCOExchangeRate: validateCurrencyCO ? validateCurrencyCO.exchangeRate : 0,
                                qtyBudget: row[9] > 0 ? Utils.parseFloatSafe(row[9]) : Utils.parseFloatSafe(0),
                                priceBudget: row[10] > 0 ? Utils.parseFloatSafe(row[10]) : Utils.parseFloatSafe(0),
                                totalBudget: row[11] > 0 ? Utils.parseFloatSafe(row[11]) : Utils.parseFloatSafe(0),
                                currencyBudget_RefID: validateCurrencyBudget ? validateCurrencyBudget.sys_ID : '',
                                currencyBudgetISOCode: validateCurrencyBudget ? validateCurrencyBudget.ISOCode : row[8],
                                currencyBudgetName: validateCurrencyBudget ? validateCurrencyBudget.name : '',
                                currencyBudgetExchangeRate: validateCurrencyBudget ? validateCurrencyBudget.exchangeRate : 0,
                                isDefault: false
                            }
                        });
                    });

                    dataExcel.push(getDefaultRow());

                    renderDetailTable();

                    $('#excel_name').val(files.name);
                    $('#excel_name').css('background-color', '#e9ecef');
                    $("#excel_file").prop("disabled", true);
                    $("#uploadFile").css("cursor", "not-allowed");
                }
            }
        });
    });

    $('#budget_code_list_table').on('click', 'tbody tr', function () {
        const table = $('#budget_code_list_table').DataTable();
        const dataRow = table.row(this).data();

        if (dataRow) {
            const id = dataRow.sys_ID;
            const code = dataRow.code;
            const name = dataRow.name;

            $("#budget_icon").hide();
            $("#budget_loading").show();

            getCustomCurrencies();

            workflowValidate(id, code, name);
        }

        $("#budget_code_modal").modal('toggle');
    });

    $('#tableSites').on('click', 'tbody tr', function () {
        if (indexSubBudget === null) return;

        const sysId = $(this).find('input[data-trigger="sys_id_site"]').val();
        const siteCode = $(this).find('td:nth-child(2)').text();
        const siteName = $(this).find('td:nth-child(3)').text();

        $(`#combinedBudgetSection_RefID${indexSubBudget}`).val(sysId);
        $(`#combinedBudgetSectionName${indexSubBudget}`).val(`${siteCode} - ${siteName}`);
        $(`#combinedBudgetSectionName${indexSubBudget}`).css({ "background-color": "#e9ecef", "border": "1px solid #ced4da" });

        updateField(indexSubBudget, 'combinedBudgetSection_RefID', sysId);
        updateField(indexSubBudget, 'combinedBudgetSectionCode', siteCode);
        updateField(indexSubBudget, 'combinedBudgetSectionName', siteName);

        renderDetailTable();

        $('#mySites').modal('toggle');
    });

    $('#tableWorks tbody').on('click', 'tr', function () {
        if (indexWork === null) return;

        const table = $('#tableWorks').DataTable();
        const dataRow = table.row(this).data();

        if (dataRow) {
            $("#myWorks").modal('toggle');

            const workRefID = dataRow.sys_ID;
            const workCode = dataRow.additionalData.code;
            const workName = dataRow.sys_Text;

            $(`#work_RefID${indexWork}`).val(workRefID);
            $(`#workName${indexWork}`).val(`${workCode ?? ''} - ${workName ?? ''}`);
            $(`#workName${indexWork}`).css({ "background-color": "#e9ecef", "border": "1px solid #ced4da" });

            updateField(indexWork, 'work_RefID', workRefID);
            updateField(indexWork, 'workCode', workCode);
            updateField(indexWork, 'workName', workName);

            renderDetailTable();
        }
    });

    $('#tableGetProductss tbody').on('click', 'tr', function () {
        if (indexProduct === null) return;

        const table = $('#tableGetProductss').DataTable();
        const dataRow = table.row(this).data();

        if (dataRow) {
            $("#myProductss").modal('toggle');

            const productRefID = dataRow.sys_ID;
            const productCode = dataRow.code;
            const productName = dataRow.name;
            const quantityUnitRefID = dataRow.quantityUnit_RefID;

            $(`#product_RefID${indexProduct}`).val(productRefID);
            $(`#productName${indexProduct}`).val(`${productCode ?? ''} - ${productName ?? ''}`);
            $(`#productName${indexProduct}`).css({ "background-color": "#e9ecef", "border": "1px solid #ced4da" });

            updateField(indexProduct, 'quantityUnit_RefID', quantityUnitRefID);
            updateField(indexProduct, 'product_RefID', productRefID);
            updateField(indexProduct, 'productCode', productCode);
            updateField(indexProduct, 'productName', productName);

            renderDetailTable();
        }
    });

    $('#tableCurrencies tbody').on('click', 'tr', function () {
        if (indexCurrencyCO === null && indexCurrencyBudget === null) return;

        const table = $('#tableCurrencies').DataTable();
        const dataRow = table.row(this).data();

        if (dataRow) {
            const currencyRefID = dataRow.sys_ID;
            const currencyISOCode = dataRow.ISOCode;
            const currencyName = dataRow.name;
            const currencyExchangeRate = dataRow.exchangeRate || 0;

            if (currencyISOCode != "USD" && currencyISOCode != "IDR" && currencyISOCode != "EUR") {
                Swal.fire("Error", "Please Call Accounting Staffs to Input Current Exchange Rate. Thank You.", "error");

                return;
            } else {
                if (indexCurrencyCO) {
                    $(`#currencyCO_RefID${indexCurrencyCO}`).val(currencyRefID);
                    $(`#currencyCOName${indexCurrencyCO}`).val(`${currencyISOCode ?? ''} - ${currencyName ?? ''}`);
                    $(`#currencyCOName${indexCurrencyCO}`).css({ "background-color": "#e9ecef", "border": "1px solid #ced4da" });

                    updateField(indexCurrencyCO, 'currencyCO_RefID', currencyRefID);
                    updateField(indexCurrencyCO, 'currencyCOISOCode', currencyISOCode);
                    updateField(indexCurrencyCO, 'currencyCOName', currencyName);
                    updateField(indexCurrencyCO, 'currencyCOExchangeRate', currencyExchangeRate);

                    indexCurrencyCO = null;
                } else {
                    $(`#currencyBudget_RefID${indexCurrencyBudget}`).val(currencyRefID);
                    $(`#currencyBudgetName${indexCurrencyBudget}`).val(`${currencyISOCode ?? ''} - ${currencyName ?? ''}`);
                    $(`#currencyBudgetName${indexCurrencyBudget}`).css({ "background-color": "#e9ecef", "border": "1px solid #ced4da" });

                    updateField(indexCurrencyBudget, 'currencyBudget_RefID', currencyRefID);
                    updateField(indexCurrencyBudget, 'currencyBudgetISOCode', currencyISOCode);
                    updateField(indexCurrencyBudget, 'currencyBudgetName', currencyName);
                    updateField(indexCurrencyBudget, 'currencyBudgetExchangeRate', currencyExchangeRate);

                    indexCurrencyBudget = null;
                }
            }

            renderDetailTable();
            $("#myCurrencies").modal('toggle');
        }
    });

    $(document).ready(function () {
        $("#excel_file").prop("disabled", true);
        $("#uploadFile").css("cursor", "not-allowed");

        getCustomProducts();
    });
</script>