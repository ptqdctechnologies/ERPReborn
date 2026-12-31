<!-- CSS COMBINED CO & BUDGET -->
<style>
    #table_customer_order_budget {
        border-collapse: separate;
        border-spacing: 0;
        min-width: 2050px;
        margin-bottom: 0;
    }

    #table_customer_order_budget thead th {
        color: #fff;
        text-align: center;
        vertical-align: middle;
        border-top: 0;
        border-left: 0;
        border-right: 1px solid #e9ecef;
        border-bottom: 1px solid #e9ecef;
        padding: 6px 8px;
        white-space: nowrap;
        font-size: 0.78rem;
    }

    #table_customer_order_budget thead tr:first-child th {
        position: sticky;
        top: 0;
        z-index: 12;
        height: 36px;
        background-color: #4B586A;
        box-shadow: none;
    }

    #table_customer_order_budget thead tr:first-child th.header-budget-group {
        background-color: #4B586A;
        border-left: 2px solid #fff;
    }

    #table_customer_order_budget thead tr:nth-child(2) th {
        position: sticky;
        top: 36px;
        z-index: 11;
        height: 34px;
        background-color: #4B586A;
    }

    #table_customer_order_budget thead tr:nth-child(2) th.header-budget-col {
        background-color: #4B586A;
    }

    #table_customer_order_budget thead tr:nth-child(2) th.budget-col-divider {
        border-left: 2px solid #fff;
    }

    #table_customer_order_budget tbody td {
        padding: 6px 5px;
        vertical-align: top;
        border-top: 0;
        border-left: 0;
        border-right: 1px solid #dee2e6;
        border-bottom: 1px solid #dee2e6;
    }

    #table_customer_order_budget tbody tr.co-group-alt td {
        background-color: #f7f9fb;
    }

    #table_customer_order_budget tbody tr.co-group-even td {
        background-color: #ffffff;
    }

    #table_customer_order_budget tbody tr.co-group-start:not(:first-child) td {
        border-top: 2px solid #8c98a4;
    }

    #table_customer_order_budget tbody td.budget-col-divider {
        border-left: 2px solid #4B586A;
    }

    #table_customer_order_budget tbody tr.co-add-row td {
        background-color: #f8f9fa;
        border-top: 2px solid #dee2e6;
        vertical-align: middle;
        padding: 8px 5px;
    }

    #table_customer_order_budget .input-group-text,
    #table_customer_order_budget .form-control {
        border-radius: 0;
        font-size: 0.78rem;
    }

    #table_customer_order_budget .action-btn-circle {
        width: 22px;
        height: 22px;
        border-radius: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: 0;
        padding: 0;
        font-size: 0.65rem;
        color: #fff;
    }

    #table_customer_order_budget .action-btn-plus {
        background-color: #4B586A;
    }

    #table_customer_order_budget .action-btn-minus {
        background-color: #dc3545;
    }

    #table_customer_order_budget .co-number-label {
        font-size: 0.75rem;
        font-weight: 700;
        color: #4B586A;
        line-height: 1;
    }

    #table_customer_order_budget .co-budget-count {
        font-size: 0.68rem;
        color: #6c757d;
        line-height: 1.2;
        white-space: nowrap;
    }

    #table_customer_order_budget .co-budget-summary {
        margin-top: 6px;
        font-size: 0.7rem;
        color: #6c757d;
        line-height: 1.3;
        text-align: right;
    }

    #table_customer_order_budget .co-budget-summary strong {
        color: #4B586A;
    }
</style>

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

    function escapeHtml(value) {
        if (value === null || value === undefined) return '';
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function hasExcelValue(value) {
        return value !== null && value !== undefined && String(value).trim() !== '';
    }

    function toNumberOrNull(value) {
        if (!hasExcelValue(value)) return null;
        const parsed = parseFloat(String(value).replace(/,/g, ''));
        return Number.isNaN(parsed) ? 0 : parsed;
    }

    function formatDisplayLabel(code, name) {
        if (code && name) return `${code} - ${name}`;
        return code || name || '';
    }

    function formatDisplayNumber(value) {
        if (value === null || value === undefined || value === '') return '';
        return Utils.formatCurrency(value);
    }

    function getInputValidationStyle(hasId, hasLabel) {
        const backgroundColor = hasId && hasLabel ? '#e9ecef' : '#fff';
        const borderColor = hasId ? '#ced4da' : (hasLabel ? '#dc3545' : '#ced4da');
        return `background-color: ${backgroundColor}; border-color: ${borderColor};`;
    }

    function findSubBudgetByCode(codeToFind) {
        if (!hasExcelValue(codeToFind)) return null;
        return dataSubBudget.find(item => item.Code == codeToFind) || null;
    }

    function findWorkByCode(codeToFind) {
        if (!hasExcelValue(codeToFind)) return null;
        return dataWorks.find(item => item.additionalData.code == codeToFind) || null;
    }

    function findProductByCode(codeToFind) {
        if (!hasExcelValue(codeToFind)) return null;
        return dataProducts.find(item => item.code == codeToFind) || null;
    }

    function findCurrencyByISOCode(codeToFind) {
        if (!hasExcelValue(codeToFind)) return null;
        return dataCurrencies.find(item => item.ISOCode == codeToFind) || null;
    }

    function pickSubBudget(coIndex) {
        indexSubBudget = coIndex;
    }

    function pickWork(coIndex) {
        indexWork = coIndex;
    }

    function pickProduct(coIndex, target = 'CO', budgetIndex = null) {
        indexProduct = { coIndex, target, budgetIndex };
    }

    function pickCurrency(coIndex, target = 'CO', budgetIndex = null) {
        indexCurrency = { coIndex, target, budgetIndex };
    }

    function createEmptyBudget() {
        return {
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
            currencyBudgetName: null,
            currencyBudgetExchangeRate: null
        };
    }

    function createEmptyCustomerOrder() {
        return {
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
            currencyCOExchangeRate: null,
            budgets: [createEmptyBudget()]
        };
    }

    function addCustomerOrderRow() {
        dataExcel.push(createEmptyCustomerOrder());
        renderTable();
    }

    function removeCustomerOrderRow(coIndex) {
        dataExcel.splice(coIndex, 1);
        renderTable();
    }

    function addBudgetRow(coIndex) {
        if (!dataExcel[coIndex]) return;
        dataExcel[coIndex].budgets.push(createEmptyBudget());
        renderTable();

        console.log('dataExcel', dataExcel);
    }

    function removeBudgetRow(coIndex, budgetIndex) {
        if (!dataExcel[coIndex] || dataExcel[coIndex].budgets.length <= 1) return;
        dataExcel[coIndex].budgets.splice(budgetIndex, 1);
        renderTable();
    }

    function buildBudgetSummaryHtml(budgets) {
        const totalsByCurrency = {};
        let hasAnyTotal = false;

        budgets.forEach(budget => {
            if (budget.totalBudget === null || budget.totalBudget === undefined) return;
            hasAnyTotal = true;
            const key = budget.currencyBudgetCode || 'TOTAL';
            totalsByCurrency[key] = (totalsByCurrency[key] || 0) + Number(budget.totalBudget);
        });

        if (!hasAnyTotal) {
            return `Total Budget (${budgets.length}):<br><strong>0.00</strong>`;
        }

        const lines = Object.keys(totalsByCurrency).map(currency => {
            const label = currency === 'TOTAL' ? '' : `${escapeHtml(currency)} `;
            return `<strong>${label}${Utils.formatCurrency(totalsByCurrency[currency])}</strong>`;
        });

        return `Total Budget (${budgets.length}):<br>${lines.join('<br>')}`;
    }

    function calculateCustomerOrderTotal() {
        let total = 0;

        dataExcel.forEach((row, coIndex) => {
            // if (!hasExcelValue(row.productCOId)) return;

            const totalEl = document.getElementById(`co_total_${coIndex}`);
            const value = totalEl ? toNumberOrNull(totalEl.value) : null;
            if (value !== null) {
                total += value;
            }
        });

        const footerTotalEl = document.getElementById('table_customer_order_total');
        if (footerTotalEl) {
            footerTotalEl.textContent = Utils.formatCurrency(Number(total.toFixed(2)));
        }
    }

    function calculateBudgetTotal() {
        let total = 0;

        dataExcel.forEach((row, coIndex) => {
            if (!Array.isArray(row.budgets)) return;

            row.budgets.forEach((budget, budgetIndex) => {
                if (!hasExcelValue(budget.productBudgetId)) return;

                const totalEl = document.getElementById(`budget_total_${coIndex}_${budgetIndex}`);
                const value = totalEl ? toNumberOrNull(totalEl.value) : null;
                if (value !== null) {
                    total += value;
                }
            });
        });

        const footerTotalEl = document.getElementById('table_budget_total');
        if (footerTotalEl) {
            footerTotalEl.textContent = Utils.formatCurrency(Number(total.toFixed(2)));
        }
    }

    function updateCONumber(coIndex, field, rawValue, inputEl) {
        const row = dataExcel[coIndex];
        if (!row) return;

        const parsed = toNumberOrNull(rawValue);
        row[field] = parsed;

        const qty = row.quantityCO || 0;
        const price = row.priceCO || 0;
        row.totalCO = (row.quantityCO !== null || row.priceCO !== null) ? Number((qty * price).toFixed(2)) : null;

        const totalEl = document.getElementById(`co_total_${coIndex}`);
        if (totalEl) {
            totalEl.value = formatDisplayNumber(row.totalCO);
        }

        if (inputEl && parsed !== null) {
            inputEl.value = Utils.formatCurrency(parsed);
        }

        calculateCustomerOrderTotal();
    }

    function previewCONumber(coIndex, field, rawValue) {
        const row = dataExcel[coIndex];
        if (!row) return;

        row[field] = toNumberOrNull(rawValue);
        const qty = row.quantityCO || 0;
        const price = row.priceCO || 0;
        row.totalCO = (row.quantityCO !== null || row.priceCO !== null) ? Number((qty * price).toFixed(2)) : null;

        const totalEl = document.getElementById(`co_total_${coIndex}`);
        if (totalEl) {
            totalEl.value = formatDisplayNumber(row.totalCO);
        }

        calculateCustomerOrderTotal();
    }

    function updateBudgetNumber(coIndex, budgetIndex, field, rawValue, inputEl) {
        const budget = dataExcel[coIndex] && dataExcel[coIndex].budgets[budgetIndex];
        if (!budget) return;

        const parsed = toNumberOrNull(rawValue);
        budget[field] = parsed;

        const qty = budget.quantityBudget || 0;
        const price = budget.priceBudget || 0;
        budget.totalBudget = (budget.quantityBudget !== null || budget.priceBudget !== null) ? Number((qty * price).toFixed(2)) : null;

        const totalEl = document.getElementById(`budget_total_${coIndex}_${budgetIndex}`);
        if (totalEl) {
            totalEl.value = formatDisplayNumber(budget.totalBudget);
        }

        const summaryEl = document.getElementById(`co_budget_summary_${coIndex}`);
        if (summaryEl) {
            summaryEl.innerHTML = buildBudgetSummaryHtml(dataExcel[coIndex].budgets);
        }

        if (inputEl && parsed !== null) {
            inputEl.value = Utils.formatCurrency(parsed);
        }

        calculateBudgetTotal();
    }

    function previewBudgetNumber(coIndex, budgetIndex, field, rawValue) {
        const budget = dataExcel[coIndex] && dataExcel[coIndex].budgets[budgetIndex];
        if (!budget) return;

        budget[field] = toNumberOrNull(rawValue);
        const qty = budget.quantityBudget || 0;
        const price = budget.priceBudget || 0;
        budget.totalBudget = (budget.quantityBudget !== null || budget.priceBudget !== null) ? Number((qty * price).toFixed(2)) : null;

        const totalEl = document.getElementById(`budget_total_${coIndex}_${budgetIndex}`);
        if (totalEl) {
            totalEl.value = formatDisplayNumber(budget.totalBudget);
        }

        const summaryEl = document.getElementById(`co_budget_summary_${coIndex}`);
        if (summaryEl) {
            summaryEl.innerHTML = buildBudgetSummaryHtml(dataExcel[coIndex].budgets);
        }

        calculateBudgetTotal();
    }

    function renderTable() {
        const tbody = document.getElementById("table_tbody_customer_order_budget");
        if (!tbody) return;
        tbody.innerHTML = "";

        dataExcel.forEach((row, coIndex) => {
            if (!Array.isArray(row.budgets) || row.budgets.length === 0) {
                row.budgets = [createEmptyBudget()];
            }

            const budgetCount = row.budgets.length;
            const groupClass = coIndex % 2 === 0 ? 'co-group-even' : 'co-group-alt';

            const subBudgetDisplay = formatDisplayLabel(row.subBudgetCode, row.subBudgetName);
            const workDisplay = formatDisplayLabel(row.workCode, row.workName);
            const productCODisplay = formatDisplayLabel(row.productCOCode, row.productCOName);
            const currencyCODisplay = formatDisplayLabel(row.currencyCOCode, row.currencyCOName);

            row.budgets.forEach((budget, budgetIndex) => {
                const tr = document.createElement("tr");
                tr.className = `${groupClass}${budgetIndex === 0 ? ' co-group-start' : ''}`;

                let coCellsHtml = '';
                if (budgetIndex === 0) {
                    coCellsHtml = `
                        <td rowspan="${budgetCount}" style="text-align: center; padding-left: 4px !important;">
                            <div class="d-flex flex-column align-items-center" style="gap: 4px;">
                                <span class="co-number-label d-none">${coIndex + 1}</span>
                                <button type="button"
                                    class="action-btn-circle action-btn-minus"
                                    title="Remove Customer Order"
                                    onclick="removeCustomerOrderRow(${coIndex})">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span class="co-budget-count d-none">${budgetCount} budget</span>
                            </div>
                        </td>
                        <td rowspan="${budgetCount}">
                            <div class="input-group flex-nowrap">
                                <div class="input-group-prepend">
                                    <span class="input-group-text form-control" style="cursor:pointer;"
                                        data-toggle="modal" data-target="#mySites"
                                        onclick="pickSubBudget(${coIndex})" title="Choose Sub Budget">
                                        <i class="fas fa-gift" style="color: #000;"></i>
                                    </span>
                                </div>
                                <input type="text" id="co_sub_budget_${coIndex}" class="form-control" readonly
                                    value="${escapeHtml(subBudgetDisplay)}"
                                    title="${escapeHtml(subBudgetDisplay)}"
                                    style="${getInputValidationStyle(row.subBudgetId, subBudgetDisplay)}" />
                            </div>
                        </td>
                        <td rowspan="${budgetCount}">
                            <div class="input-group flex-nowrap">
                                <div class="input-group-prepend">
                                    <span class="input-group-text form-control" style="cursor:pointer;"
                                        data-toggle="modal" data-target="#myWorks"
                                        onclick="pickWork(${coIndex})" title="Choose Work">
                                        <i class="fas fa-gift" style="color: #000;"></i>
                                    </span>
                                </div>
                                <input type="text" id="co_work_${coIndex}" class="form-control" readonly
                                    value="${escapeHtml(workDisplay)}"
                                    title="${escapeHtml(workDisplay)}"
                                    style="${getInputValidationStyle(row.workId, workDisplay)}" />
                            </div>
                        </td>
                        <td rowspan="${budgetCount}">
                            <div class="input-group flex-nowrap">
                                <div class="input-group-prepend">
                                    <span class="input-group-text form-control" style="cursor:pointer;"
                                        data-toggle="modal" data-target="#myProductss"
                                        onclick="pickProduct(${coIndex}, 'CO')" title="Choose CO Product">
                                        <i class="fas fa-gift" style="color: #000;"></i>
                                    </span>
                                </div>
                                <input type="text" id="co_product_${coIndex}" class="form-control" readonly
                                    value="${escapeHtml(productCODisplay)}"
                                    title="${escapeHtml(productCODisplay)}"
                                    style="${getInputValidationStyle(row.productCOId, productCODisplay)}" />
                            </div>
                        </td>
                        <td rowspan="${budgetCount}">
                            <input type="text" id="co_qty_${coIndex}" class="form-control number-without-negative text-right"
                                value="${escapeHtml(formatDisplayNumber(row.quantityCO))}"
                                oninput="previewCONumber(${coIndex}, 'quantityCO', this.value)"
                                onchange="updateCONumber(${coIndex}, 'quantityCO', this.value, this)" />
                        </td>
                        <td rowspan="${budgetCount}">
                            <input type="text" id="co_price_${coIndex}" class="form-control number-without-negative text-right"
                                value="${escapeHtml(formatDisplayNumber(row.priceCO))}"
                                oninput="previewCONumber(${coIndex}, 'priceCO', this.value)"
                                onchange="updateCONumber(${coIndex}, 'priceCO', this.value, this)" />
                        </td>
                        <td rowspan="${budgetCount}">
                            <input type="text" id="co_total_${coIndex}" class="form-control number-without-negative text-right"
                                value="${escapeHtml(formatDisplayNumber(row.totalCO))}" readonly
                                style="background-color: #e9ecef;" />
                            <div class="co-budget-summary" id="co_budget_summary_${coIndex}">
                                ${buildBudgetSummaryHtml(row.budgets)}
                            </div>
                        </td>
                        <td rowspan="${budgetCount}">
                            <div class="input-group flex-nowrap">
                                <div class="input-group-prepend">
                                    <span class="input-group-text form-control" style="cursor:pointer;"
                                        data-toggle="modal" data-target="#myCurrencies"
                                        onclick="pickCurrency(${coIndex}, 'CO')" title="Choose CO Currency">
                                        <i class="fas fa-gift" style="color: #000;"></i>
                                    </span>
                                </div>
                                <input type="text" id="co_currency_${coIndex}" class="form-control" readonly
                                    value="${escapeHtml(currencyCODisplay)}"
                                    title="${escapeHtml(currencyCODisplay)}"
                                    style="${getInputValidationStyle(row.currencyCOId, currencyCODisplay)}" />
                            </div>
                        </td>
                    `;
                }

                const productBudgetDisplay = formatDisplayLabel(budget.productBudgetCode, budget.productBudgetName);
                const currencyBudgetDisplay = formatDisplayLabel(budget.currencyBudgetCode, budget.currencyBudgetName);
                const isLastBudget = budgetIndex === budgetCount - 1;
                const canRemoveBudget = budgetCount > 1;

                const budgetActionHtml = `
                    <div class="d-flex align-items-center justify-content-center" style="gap: 4px; min-height: 31px;">
                        ${canRemoveBudget ? `
                            <button type="button"
                                class="action-btn-circle action-btn-minus"
                                title="Remove Budget"
                                onclick="removeBudgetRow(${coIndex}, ${budgetIndex})">
                                <i class="fas fa-minus"></i>
                            </button>
                        ` : ''}
                        ${isLastBudget ? `
                            <button type="button"
                                class="action-btn-circle action-btn-plus"
                                title="Add Budget"
                                onclick="addBudgetRow(${coIndex})">
                                <i class="fas fa-plus"></i>
                            </button>
                        ` : ''}
                    </div>
                `;

                tr.innerHTML = `
                    ${coCellsHtml}
                    <td class="budget-col-divider" style="text-align: center;">
                        ${budgetActionHtml}
                    </td>
                    <td>
                        <div class="input-group flex-nowrap">
                            <div class="input-group-prepend">
                                <span class="input-group-text form-control" style="cursor:pointer;"
                                    data-toggle="modal" data-target="#myProductss"
                                    onclick="pickProduct(${coIndex}, 'BUDGET', ${budgetIndex})" title="Choose Budget Product">
                                    <i class="fas fa-gift" style="color: #000;"></i>
                                </span>
                            </div>
                            <input type="text" id="budget_product_${coIndex}_${budgetIndex}" class="form-control" readonly
                                value="${escapeHtml(productBudgetDisplay)}"
                                title="${escapeHtml(productBudgetDisplay)}"
                                style="${getInputValidationStyle(budget.productBudgetId, productBudgetDisplay)}" />
                        </div>
                    </td>
                    <td>
                        <input type="text" id="budget_qty_${coIndex}_${budgetIndex}" class="form-control number-without-negative text-right"
                            value="${escapeHtml(formatDisplayNumber(budget.quantityBudget))}"
                            oninput="previewBudgetNumber(${coIndex}, ${budgetIndex}, 'quantityBudget', this.value)"
                            onchange="updateBudgetNumber(${coIndex}, ${budgetIndex}, 'quantityBudget', this.value, this)" />
                    </td>
                    <td>
                        <input type="text" id="budget_price_${coIndex}_${budgetIndex}" class="form-control number-without-negative text-right"
                            value="${escapeHtml(formatDisplayNumber(budget.priceBudget))}"
                            oninput="previewBudgetNumber(${coIndex}, ${budgetIndex}, 'priceBudget', this.value)"
                            onchange="updateBudgetNumber(${coIndex}, ${budgetIndex}, 'priceBudget', this.value, this)" />
                    </td>
                    <td>
                        <input type="text" id="budget_total_${coIndex}_${budgetIndex}" class="form-control number-without-negative text-right"
                            value="${escapeHtml(formatDisplayNumber(budget.totalBudget))}" readonly
                            style="background-color: #e9ecef;" />
                    </td>
                    <td>
                        <div class="input-group flex-nowrap">
                            <div class="input-group-prepend">
                                <span class="input-group-text form-control" style="cursor:pointer;"
                                    data-toggle="modal" data-target="#myCurrencies"
                                    onclick="pickCurrency(${coIndex}, 'BUDGET', ${budgetIndex})" title="Choose Budget Currency">
                                    <i class="fas fa-gift" style="color: #000;"></i>
                                </span>
                            </div>
                            <input type="text" id="budget_currency_${coIndex}_${budgetIndex}" class="form-control" readonly
                                value="${escapeHtml(currencyBudgetDisplay)}"
                                title="${escapeHtml(currencyBudgetDisplay)}"
                                style="${getInputValidationStyle(budget.currencyBudgetId, currencyBudgetDisplay)}" />
                        </div>
                    </td>
                `;

                tbody.appendChild(tr);
            });
        });

        const addRowTr = document.createElement("tr");
        addRowTr.className = "co-add-row";
        addRowTr.innerHTML = `
            <td style="text-align: center; padding-left: 4px !important;">
                <button type="button"
                    class="action-btn-circle action-btn-plus"
                    title="Add Customer Order"
                    onclick="addCustomerOrderRow()">
                    <i class="fas fa-plus"></i>
                </button>
            </td>
            <td colspan="13" style="cursor: pointer; color: #6c757d; font-size: 0.78rem; font-style: italic;"
                onclick="addCustomerOrderRow()">
                <!-- + Add Customer Order -->
            </td>
        `;
        tbody.appendChild(addRowTr);

        calculateCustomerOrderTotal();
        calculateBudgetTotal();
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

    function showSummary() {
        let dataStore = [];
        const targetTable = document.getElementById('co_budget_summary_table').getElementsByTagName('tbody')[0];

        targetTable.innerHTML = '';

        for (let i = 0; i < dataExcel.length; i++) {
            if (
                dataExcel[i].subBudgetId &&
                dataExcel[i].workId &&
                dataExcel[i].productCOId &&
                dataExcel[i].currencyCOId &&
                dataExcel[i].quantityCO > 0 &&
                dataExcel[i].priceCO > 0
            ) {
                for (let k = 0; k < dataExcel[i].budgets.length; k++) {
                    if (
                        dataExcel[i].budgets[k].productBudgetId &&
                        dataExcel[i].budgets[k].currencyBudgetId &&
                        dataExcel[i].budgets[k].quantityBudget > 0 &&
                        dataExcel[i].budgets[k].priceBudget > 0 
                    ) {
                        dataStore.push({
                            entities: {
                                underlyingDetail_RefID: null,
                                projectSectionItem_RefID: parseInt(dataExcel[i].subBudgetId),
                                workStructure_RefID: parseInt(dataExcel[i].workId),
                                CO_Name: null, // OPTIONAL
                                CO_Product_RefID: parseInt(dataExcel[i].productCOId),
                                CO_CustomerProductName: null, // OPTIONAL
                                CO_Quantity: dataExcel[i].quantityCO,
                                CO_QuantityUnit_RefID: dataExcel[i].uomCOId,
                                CO_CustomerQuantityUnitName: null, // OPTIONAL
                                CO_ProductUnitPriceCurrency_RefID: dataExcel[i].currencyCOId,
                                CO_ProductUnitPriceCurrencyValue: dataExcel[i].priceCO,
                                CO_ProductUnitPriceCurrencyExchangeRate: Utils.parseFloatSafe(dataExcel[i].currencyCOExchangeRate),
                                CO_Remarks: null,
                                BOQ_Product_RefID: dataExcel[i].budgets[k].productBudgetId,
                                BOQ_Quantity: dataExcel[i].budgets[k].quantityBudget,
                                BOQ_QuantityUnit_RefID: dataExcel[i].budgets[k].uomBudgetId,
                                BOQ_ProductUnitPriceCurrency_RefID: dataExcel[i].budgets[k].currencyBudgetId,
                                BOQ_ProductUnitPriceCurrencyValue: dataExcel[i].budgets[k].priceBudget,
                                BOQ_ProductUnitPriceCurrencyExchangeRate: Utils.parseFloatSafe(dataExcel[i].budgets[k].currencyBudgetExchangeRate),
                                BOQ_Remarks: null
                            }
                        });   
                    }
                }

                const totalBudgetPriceCurrencyValue = dataExcel[i].budgets.reduce((total, budget) => total + (budget.priceBudget * budget.quantityBudget), 0);
                const newRow = document.createElement('tr');
                newRow.innerHTML = `
                    <td style="text-wrap: auto;line-height: normal; padding: 0.8rem 0.5rem;">${dataExcel[i].subBudgetCode} - ${dataExcel[i].subBudgetName}</td>
                    <td style="text-wrap: auto;line-height: normal; padding: 0.8rem 0.5rem;">${dataExcel[i].workCode} - ${dataExcel[i].workName}</td>
                    <td style="padding: 0.8rem 0.5rem;">${Utils.formatCurrency(dataExcel[i].totalCO)}</td>
                    <td style="padding: 0.8rem 0.5rem;">${Utils.formatCurrency(totalBudgetPriceCurrencyValue)}</td>
                `;

                targetTable.appendChild(newRow);
            }
        }

        $('#data_store').val(JSON.stringify(dataStore));
    }

    function commentWorkflow() {
        $('#co_budget_summary_modal').modal('toggle');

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

                document.getElementById('combinedCoBudgetForm').requestSubmit();
            }
        });
    }

    function validateForm() {
        showSummary();
        $('#co_budget_summary_modal').modal('toggle');
    }

    $('#combinedCoBudgetForm').on('submit', function (e) {
        e.preventDefault();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: 'POST',
            url: '{!! route("CombinedCustomerOrderBudget.store") !!}',
            data: $(this).serialize(),
            beforeSend: function () {
                Utils.showLoading();
            },
            success: function (response) {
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
                        cancelForm("{{ route('CombinedCustomerOrderBudget.index') }}");
                    });
                } else {
                    ErrorNotif("Create Combined Customer Order & Budget Failed");
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log(jqXHR.responseJSON);

                Utils.hideLoading();

                // if (jqXHR.status === 422) {
                //     let errors = jqXHR.responseJSON.errors;

                //     $.each(errors, function (key, value) {
                //         // console.log(key + ': ' + value[0]);

                //         if (formList[key]) {
                //             ErrorHandler.showErrorInputMessage(formList[key].component, formList[key].containerMessageId, formList[key].messageId, value[0]);
                //         }
                //     });
                // }
            },
            complete: function (jqXHR, textStatus) {
                Utils.hideLoading();
            }
        });
    });

    $('#excel_file').on('change', function () {
        if (!this.files || !this.files[0]) return;
        let fileName = this.files[0].name;
        $('#excel_name').val(fileName);
        $('#excel_name').css('background-color', '#e9ecef');
    });

    $('#uploadFile input[type=file]').on('change', function () {
        if (!this.files || !this.files[0]) return;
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

                if (combinedType.value === "CUSTOMER_ORDER_ONLY") {
                    return;
                } else if (combinedType.value === "BUDGET_ONLY") {
                    return;
                } else if (combinedType.value === "COMBINED_CO_BUDGET") {
                    dataExcel = [];
                    let currentCO = null;

                    (response.rows || []).slice(2).forEach((row) => {
                        if (!row) return;

                        const hasCOData = [row[0], row[1], row[2], row[3], row[4], row[5], row[6], row[8]].some(hasExcelValue);
                        const hasBudgetData = [row[11], row[12], row[13], row[14], row[15], row[16]].some(hasExcelValue);

                        if (!hasCOData && !hasBudgetData) return;

                        const buildBudgetItem = () => {
                            const validateProductBudget = findProductByCode(row[11]);
                            const validateCurrencyBudget = findCurrencyByISOCode(row[16]);
                            const quantityBudget = toNumberOrNull(row[13]);
                            const priceBudget = toNumberOrNull(row[14]);
                            const totalBudget = (quantityBudget !== null && priceBudget !== null)
                                ? Number((quantityBudget * priceBudget).toFixed(2))
                                : toNumberOrNull(row[15]);

                            return {
                                productBudgetId: validateProductBudget ? validateProductBudget.sys_ID : null,
                                productBudgetCode: validateProductBudget ? validateProductBudget.code : (hasExcelValue(row[11]) ? row[11] : null),
                                productBudgetName: validateProductBudget ? validateProductBudget.name : (hasExcelValue(row[12]) ? row[12] : null),
                                uomBudgetId: validateProductBudget ? validateProductBudget.quantityUnit_RefID : null,
                                uomBudgetName: validateProductBudget ? validateProductBudget.quantityUnitName : null,
                                quantityBudget: quantityBudget,
                                priceBudget: priceBudget,
                                totalBudget: totalBudget,
                                currencyBudgetId: validateCurrencyBudget ? validateCurrencyBudget.sys_ID : null,
                                currencyBudgetCode: validateCurrencyBudget ? validateCurrencyBudget.ISOCode : (hasExcelValue(row[16]) ? row[16] : null),
                                currencyBudgetName: validateCurrencyBudget ? validateCurrencyBudget.name : null,
                                currencyBudgetExchangeRate: validateCurrencyBudget ? validateCurrencyBudget.exchangeRate : null
                            };
                        };

                        if (hasCOData) {
                            const validateSubBudget = findSubBudgetByCode(row[1]);
                            const validateWork = findWorkByCode(row[2]);
                            const validateProductCO = findProductByCode(row[3]);
                            const validateCurrencyCO = findCurrencyByISOCode(row[8]);
                            const quantityCO = toNumberOrNull(row[5]);
                            const priceCO = toNumberOrNull(row[6]);
                            const totalCO = (quantityCO !== null && priceCO !== null)
                                ? Number((quantityCO * priceCO).toFixed(2))
                                : toNumberOrNull(row[7]);

                            currentCO = {
                                subBudgetId: validateSubBudget ? validateSubBudget.Sys_ID : null,
                                subBudgetCode: validateSubBudget ? validateSubBudget.Code : (hasExcelValue(row[1]) ? row[1] : null),
                                subBudgetName: validateSubBudget ? validateSubBudget.Name : null,
                                workId: validateWork ? validateWork.sys_ID : null,
                                workCode: validateWork ? validateWork.additionalData.code : (hasExcelValue(row[2]) ? row[2] : null),
                                workName: validateWork ? validateWork.sys_Text : null,
                                productCOId: validateProductCO ? validateProductCO.sys_ID : null,
                                productCOCode: validateProductCO ? validateProductCO.code : (hasExcelValue(row[3]) ? row[3] : null),
                                productCOName: validateProductCO ? validateProductCO.name : (hasExcelValue(row[4]) ? row[4] : null),
                                uomCOId: validateProductCO ? validateProductCO.quantityUnit_RefID : null,
                                uomCOName: validateProductCO ? validateProductCO.quantityUnitName : null,
                                quantityCO: quantityCO,
                                priceCO: priceCO,
                                totalCO: totalCO,
                                currencyCOId: validateCurrencyCO ? validateCurrencyCO.sys_ID : null,
                                currencyCOCode: validateCurrencyCO ? validateCurrencyCO.ISOCode : (hasExcelValue(row[8]) ? row[8] : null),
                                currencyCOName: validateCurrencyCO ? validateCurrencyCO.name : null,
                                currencyCOExchangeRate: validateCurrencyCO ? validateCurrencyCO.exchangeRate : null,
                                budgets: hasBudgetData ? [buildBudgetItem()] : [createEmptyBudget()]
                            };

                            dataExcel.push(currentCO);
                        } else if (hasBudgetData) {
                            if (!currentCO) {
                                currentCO = createEmptyCustomerOrder();
                                currentCO.budgets = [];
                                dataExcel.push(currentCO);
                            }

                            currentCO.budgets.push(buildBudgetItem());
                        }
                    });
                }

                renderTable();

                $("#uploadFile").css("cursor", "not-allowed");
                $("#excel_file").prop("disabled", true);
                $("#typeOption").prop("disabled", true);
            }
        });
    });

    $('#tableSites').on('click', 'tbody tr', function () {
        if (indexSubBudget === null || !dataExcel[indexSubBudget]) return;

        const sysId = $(this).find('input[data-trigger="sys_id_site"]').val();
        const siteCode = $(this).find('td:nth-child(2)').text();
        const siteName = $(this).find('td:nth-child(3)').text();

        if (!sysId) return;

        const row = dataExcel[indexSubBudget];
        row.subBudgetId = sysId;
        row.subBudgetCode = siteCode;
        row.subBudgetName = siteName;

        const label = formatDisplayLabel(siteCode, siteName);
        $(`#co_sub_budget_${indexSubBudget}`)
            .val(label)
            .attr('title', label)
            .css({ 'background-color': '#e9ecef', 'border-color': '#ced4da' });

        indexSubBudget = null;
        $('#mySites').modal('toggle');
    });

    $('#tableWorks tbody').on('click', 'tr', function () {
        if (indexWork === null || !dataExcel[indexWork]) return;

        const table = $('#tableWorks').DataTable();
        const dataRow = table.row(this).data();

        if (dataRow) {
            const row = dataExcel[indexWork];
            row.workId = dataRow.sys_ID;
            row.workCode = dataRow.additionalData.code;
            row.workName = dataRow.sys_Text;

            const label = formatDisplayLabel(row.workCode, row.workName);
            $(`#co_work_${indexWork}`)
                .val(label)
                .attr('title', label)
                .css({ 'background-color': '#e9ecef', 'border-color': '#ced4da' });

            indexWork = null;
            $('#myWorks').modal('toggle');
        }
    });

    $('#tableGetProductss tbody').on('click', 'tr', function () {
        if (!indexProduct || !dataExcel[indexProduct.coIndex]) return;

        const table = $('#tableGetProductss').DataTable();
        const dataRow = table.row(this).data();

        if (dataRow) {
            const { coIndex, target, budgetIndex } = indexProduct;
            const label = formatDisplayLabel(dataRow.code, dataRow.name);

            if (target === 'BUDGET' && budgetIndex !== null && dataExcel[coIndex].budgets[budgetIndex]) {
                const budget = dataExcel[coIndex].budgets[budgetIndex];
                budget.productBudgetId = dataRow.sys_ID;
                budget.productBudgetCode = dataRow.code;
                budget.productBudgetName = dataRow.name;
                budget.uomBudgetId = dataRow.quantityUnit_RefID;
                budget.uomBudgetName = dataRow.quantityUnitName;

                $(`#budget_product_${coIndex}_${budgetIndex}`)
                    .val(label)
                    .attr('title', label)
                    .css({ 'background-color': '#e9ecef', 'border-color': '#ced4da' });

                calculateBudgetTotal();
            } else {
                const row = dataExcel[coIndex];
                row.productCOId = dataRow.sys_ID;
                row.productCOCode = dataRow.code;
                row.productCOName = dataRow.name;
                row.uomCOId = dataRow.quantityUnit_RefID;
                row.uomCOName = dataRow.quantityUnitName;

                $(`#co_product_${coIndex}`)
                    .val(label)
                    .attr('title', label)
                    .css({ 'background-color': '#e9ecef', 'border-color': '#ced4da' });

                calculateCustomerOrderTotal();
            }

            indexProduct = null;
            $('#myProductss').modal('toggle');
        }
    });

    $('#tableCurrencies tbody').on('click', 'tr', function () {
        if (!indexCurrency || !dataExcel[indexCurrency.coIndex]) return;

        const table = $('#tableCurrencies').DataTable();
        const dataRow = table.row(this).data();

        if (dataRow) {
            const { coIndex, target, budgetIndex } = indexCurrency;
            const label = formatDisplayLabel(dataRow.ISOCode, dataRow.name);

            if (target === 'BUDGET' && budgetIndex !== null && dataExcel[coIndex].budgets[budgetIndex]) {
                const budget = dataExcel[coIndex].budgets[budgetIndex];
                budget.currencyBudgetId = dataRow.sys_ID;
                budget.currencyBudgetCode = dataRow.ISOCode;
                budget.currencyBudgetName = dataRow.name;
                budget.currencyBudgetExchangeRate = dataRow.exchangeRate;

                $(`#budget_currency_${coIndex}_${budgetIndex}`)
                    .val(label)
                    .attr('title', label)
                    .css({ 'background-color': '#e9ecef', 'border-color': '#ced4da' });

                const summaryEl = document.getElementById(`co_budget_summary_${coIndex}`);
                if (summaryEl) {
                    summaryEl.innerHTML = buildBudgetSummaryHtml(dataExcel[coIndex].budgets);
                }
            } else {
                const row = dataExcel[coIndex];
                row.currencyCOId = dataRow.sys_ID;
                row.currencyCOCode = dataRow.ISOCode;
                row.currencyCOName = dataRow.name;
                row.currencyCOExchangeRate = dataRow.exchangeRate;

                $(`#co_currency_${coIndex}`)
                    .val(label)
                    .attr('title', label)
                    .css({ 'background-color': '#e9ecef', 'border-color': '#ced4da' });
            }

            indexCurrency = null;
            $('#myCurrencies').modal('toggle');
        }
    });
    
    $('#budget_code_list_table').on('click', 'tbody tr', function () {
        const table = $('#budget_code_list_table').DataTable();
        const dataRow = table.row(this).data();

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