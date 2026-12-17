<script>
    function selectTypeIndex(e) {
        if (e.value == "ALL") {
            $('#containerWarehouseName').hide();
        } else {
            getWarehouseList();

            $('#containerWarehouseName').show();
            $("#containerWarehouseName").css('display', 'flex');
        }
    }

    $('#warehouseListTable').on('click', 'tbody tr', function () {
        const sysId = $(this).find('input[data-trigger="sys_id_modal_warehouse"]').val();
        const name = $(this).find('td:nth-child(2)').text();
        const address = $(this).find('td:nth-child(3)').text();

        $("#warehouse_id").val(sysId);
        $("#warehouse_name").val(`${name} - ${address}`);
        $("#warehouse_name").css('background-color', '#e9ecef');
        $('#stockOpnameType').prop("disabled", true);

        $('#warehouseListModal').modal('toggle');
    });

    $('#stockOpnameListTable').on('click', 'tbody tr', function () {
        const table = $('#stockOpnameListTable').DataTable();
        const dataRow = table.row(this).data();

        if (dataRow) {
            const id = dataRow.sys_ID;
            const trano = dataRow.documentNumber;

            $("#modal_stock_opname_id").val(id);
            $("#modal_stock_opname_document_number").val(trano);
            $("#modal_stock_opname_document_number").css('background-color', '#e9ecef');
        }

        $('#stockOpnameListModal').modal('toggle');
        $('#stockOpnameRevisionModal').modal('toggle');
    });

    $('#modal_stock_opname_document_number_icon').on('click', function () {
        getStockOpnameList();

        $('#stockOpnameRevisionModal').modal('toggle');
        $('#stockOpnameListModal').modal('toggle');
    });

    $(document).ready(function () {
        $('#stockOpnameRevisionModal').on('hide.bs.modal', function () {
            if (document.activeElement && this.contains(document.activeElement)) {
                document.activeElement.blur();
            }
        });
    });
</script>