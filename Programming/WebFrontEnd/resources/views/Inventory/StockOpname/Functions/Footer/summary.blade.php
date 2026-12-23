<style>
    /*
   * Fixed-height, sticky-header, vertical-scroll-only table.
   *
   * The height math: 10 body rows x 41px (row height incl. borders) = 410px.
   * We pin every header/body cell to that same 41px so the "±10 rows"
   * viewport stays true no matter which page-length (10/20/50/100/All)
   * is selected. Only the numbers below need to change if the table's
   * font-size/padding is redesigned later.
   */
    #table_summary_wrapper {
        /* prevents any stray horizontal scrollbar from the wrapper itself */
        overflow-x: hidden;
    }

    #table_summary thead th,
    #table_summary tbody td {
        height: 41px;
        /* box-sizing: border-box;
        padding-top: 8px;
        padding-bottom: 8px; */
    }

    /* DataTables' scrollY feature clones the header into its own table
     inside .dataTables_scrollHead, and wraps the real <tbody> in
     .dataTables_scrollBody. Constrain + isolate scrolling there: */
    #table_summary_wrapper .dataTables_scrollHead,
    #table_summary_wrapper .dataTables_scrollHeadInner,
    #table_summary_wrapper .dataTables_scrollHeadInner table {
        width: 100% !important;
    }

    #table_summary_wrapper .dataTables_scrollBody {
        /* only vertical scrolling is allowed inside the table body */
        overflow-x: hidden !important;
        overflow-y: auto !important;
    }

    #table_summary_wrapper .dataTables_scrollBody table {
        width: 100% !important;
    }

    /* Pagination + "Showing x of y" info live in the DataTables footer,
     which sits outside .dataTables_scroll and therefore never scrolls
     with the body -- no extra CSS is needed to "pin" it, this comment
     just documents why. */
</style>

<script>
    let dataReport = [];
    const stockOpnameType = document.getElementById("stockOpnameType");
    const warehouseID = document.getElementById("warehouse_id");
    const stockOpnameDate = document.getElementById("stock_opname_date_range");
    const TABLE_ROW_HEIGHT_PX = 41;
    const TABLE_VISIBLE_ROWS = 10;
    const TABLE_SCROLL_Y_PX = TABLE_ROW_HEIGHT_PX * TABLE_VISIBLE_ROWS; // 410px

    function selectType(e) {
        if (e.value == "ALL") {
            $('#warehouseContainer').hide();
        } else {
            $('#warehouseContainer').show();
        }
    }

    function resetForm() {
        dataReport = [];

        $('#table_container').hide();
        $('#warehouseContainer').hide();

        $(`#stockOpnameType`).val("Select a Type");

        $("#warehouse_preview").css('background-color', '#fff');
        $(`#warehouse_preview`).val("");
        $(`#warehouse_id`).val("");

        $("#stock_opname_date_range").css('background-color', '#fff');
        $(`#stock_opname_date_range`).val("");
    }

    function getDataReport() {
        console.log('stockOpnameType', stockOpnameType.value);
        console.log('warehouseID', warehouseID.value);
        console.log('stockOpnameDate', stockOpnameDate.value);
        
        $('#table_summary').DataTable({
            destroy: true,
            processing: true,
            serverSide: true,
            searching: false,
            ordering: false,
            lengthMenu: [
                [10, 20, 50, 100, -1],
                [10, 20, 50, 100, "All"]
            ],
            pageLength: 10,
            scrollY: `${TABLE_SCROLL_Y_PX}px`,
            scrollCollapse: true,
            scrollX: false,
            ajax: {
                type: 'POST',
                url: '{!! route("StockOpname.reports.summaryStore") !!}',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: function (d) {
                    d.type = stockOpnameType.value;
                    d.warehouse_RefID = warehouseID.value;
                    d.stockOpnameDate = stockOpnameDate.value;

                    return d;
                },
                dataSrc: function (json) {
                    // simpan seluruh response
                    dataReport = json.data;

                    return json.data;
                },
                beforeSend: function () {
                    Utils.showLoading();

                    $('#table_summary tbody').empty();
                    $('#table_container').css("display", "none");
                },
                complete: function () {
                    Utils.hideLoading();

                    $('#table_summary').css("width", "100%");
                    $('#table_container').css("display", "block");

                    $('#table_summary').DataTable().columns.adjust();
                }
            },
            columns: [
                {
                    data: null,
                    className: "text-center",
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: 'stockOpnameNumber',
                    defaultContent: '-',
                    className: "text-wrap"
                },
                {
                    data: 'stockOpnameDate',
                    defaultContent: '-',
                    className: "text-wrap text-center"
                },
                {
                    data: null,
                    defaultContent: '-',
                    className: "text-wrap text-center",
                    render: function (data, type, row, meta) {
                        if (stockOpnameType.value != "WAREHOUSE") {
                            return "-";
                        } else {
                            return `${data.warehouseCode} - ${data.warehouseName}`;
                        }
                    }
                },
                {
                    data: 'requesterWorkerName',
                    defaultContent: '-',
                    className: "text-wrap text-center"
                }
            ]
        });
    }

    function validateShowButton() {
        getDataReport();
    }

    $('#warehouseListTable').on('click', 'tbody tr', function () {
        const table = $('#warehouseListTable').DataTable();
        const dataRow = table.row(this).data();

        if (dataRow) {
            const id = dataRow.sys_ID;
            const code = dataRow.additionalData.code;
            const name = dataRow.sys_Text;

            $("#warehouse_preview").val(code + " - " + name);
            $('#warehouse_preview').css("background-color", "#e9ecef");
            $("#warehouse_id").val(id);
        }

        $("#warehouseListModal").modal('toggle');
    });

    $(document).ready(function () {
        getWarehouseList();

        $('#stock_opname_date_range').daterangepicker({
            autoUpdateInput: false,
            maxDate: moment(),
            locale: {
                cancelLabel: 'Clear'
            }
        });

        $('#stock_opname_date_range').on('apply.daterangepicker', function (ev, picker) {
            $("#stock_opname_date_range").css('background-color', '#e9ecef');
            $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
            ErrorHandler.hideErrorInputMessage("#stock_opname_date_range", "#dateRangeMessage");
        });

        $('#stock_opname_date_range').on('cancel.daterangepicker', function (ev, picker) {
            $("#stock_opname_date_range").css('background-color', '#fff');
            $(this).val('');
        });

        $('#stock_opname_date_range_container_icon').on('click', function () {
            $('#stock_opname_date_range').trigger('click');
        });
    });
</script>