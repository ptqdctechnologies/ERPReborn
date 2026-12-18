<script>
    const documentTypeRefID = document.getElementById('document_type_id');

    $('#supplier_container').hide();
    $('#supplier_preview').prop("readonly", true);
    $('#supplier_preview').css("background-color", "#e9ecef");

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
                if (response.metadata.HTTPStatusCode === 200 && response.data.length > 0) {
                    console.log('response PO', response);
                } else {

                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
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

    $(document).ready(function () {
        getModalPurchaseOrder();
    });
</script>