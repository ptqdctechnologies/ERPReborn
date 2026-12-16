<div class="modal fade" id="stockOpnameRevisionModal" tabindex="-1"
    aria-labelledby="stockOpnameRevisionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="stockOpnameRevisionModalLabel"
                    style="font-size: 15px; font-weight:bold; text-align: center;">
                    STOCK OPNAME REVISION
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body d-flex justify-content-center">
                <form id="editForm" method="GET" action="{{ url('StockOpname') }}">
                    <div class="card mb-0" style="width: fit-content;">
                        <div class="card-body d-flex align-items-center justify-content-center" style="gap: 1rem;">
                            <label class="p-0 m-0">Revision Number</label>
                            <div class="form-group d-flex">
                                <div>
                                    <span id="modal_stock_opname_document_number_icon"
                                        class="input-group-text form-control" data-toggle="modal"
                                        data-target="#stockOpnameListModal" style="cursor:pointer; border-radius: 0;">
                                        <i class="fas fa-gift"></i>
                                    </span>
                                </div>
                                <div>
                                    <input id="modal_stock_opname_document_number" class="form-control"
                                        style="border-radius:0; background-color: white;" readonly />
                                    <input id="modal_stock_opname_id" class="form-control"
                                        style="border-radius:0; background-color: white;" hidden />
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" id="btn-cancel" class="btn btn-sm" data-dismiss="modal"
                    style="background-color: #e9ecef; border:1px solid #ced4da;">
                    <img src="{{ asset('AdminLTE-master/dist/img/cancel.png') }}" width="13" alt="" title="Cancel" />
                    Cancel
                </button>
                <button type="button" id="btn-edit" class="btn btn-sm"
                    style="background-color:#e9ecef;border:1px solid #ced4da;">
                    <img src="{{ asset('AdminLTE-master/dist/img/edit.png') }}" width="13" alt="" title="Edit" />
                    Edit
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    $('#btn-edit').on('click', function () {
        const stockOpnameRefID = $('#modal_stock_opname_id').val();

        if (!stockOpnameRefID) {
            $('#modal_stock_opname_document_number').focus();
            $('#modal_stock_opname_document_number').css("border", "1px solid red");
            return;
        }

        const url = "{{ url('StockOpname') }}/" + stockOpnameRefID + "/edit";

        $('#editForm').attr('action', url);
        $('#modal_stock_opname_document_number').css('border', '');

        ShowLoading();

        $('#editForm').submit();
    });

    $('#btn-cancel').on('click', function () {
        $('#modal_stock_opname_id').val('');
        $('#modal_stock_opname_document_number').val('');
        $('#modal_stock_opname_document_number').css('border', '');
    });

    $('#stockOpnameRevisionModal').on('hidden.bs.modal', function () {
        $('#modal_stock_opname_id').val('');
        $('#modal_stock_opname_document_number').val('');
        $('#modal_stock_opname_document_number').css('border', '');
    });
</script>