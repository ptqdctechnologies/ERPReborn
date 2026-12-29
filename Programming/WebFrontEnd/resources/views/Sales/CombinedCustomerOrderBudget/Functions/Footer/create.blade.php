<!-- GENERAL -->
<script>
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
        $("#excel_file").prop("disabled", true);
        $("#uploadFile").css("cursor", "not-allowed");
        $("#download_template").css({
            "max-width": "fit-content",
            "pointer-events": "none",
            "opacity": "0.5"
        });
    });
</script>