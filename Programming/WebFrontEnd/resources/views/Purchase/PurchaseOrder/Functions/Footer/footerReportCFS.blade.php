<style>
    /* Parent row hover effect */
    .cfs-parent-row:hover > th {
        filter: brightness(0.95);
    }

    /* Chevron animation */
    .cfs-chevron {
        display: inline-block;
        transition: transform 0.25s ease;
        font-size: 0.75em;
        vertical-align: middle;
        color: #4B586A;
    }

    .cfs-parent-row.cfs-collapsed .cfs-chevron {
        transform: rotate(-90deg);
    }

    /* Hidden child rows */
    .cfs-child-row.cfs-hidden {
        display: none;
    }

    /* Smooth row appearance */
    .cfs-child-row {
        transition: opacity 0.2s ease;
    }
</style>

<script>
    (function () {
        'use strict';

        /**
         * Toggle expand/collapse for a given parent group.
         * @param {string} groupId - e.g. "group-1000"
         */
        function toggleGroup(groupId) {
            var parentRow   = document.querySelector('.cfs-parent-row[data-group="' + groupId + '"]');
            var childRows   = document.querySelectorAll('.cfs-child-row[data-parent="' + groupId + '"]');

            if (!parentRow) return;

            var isCollapsed = parentRow.classList.contains('cfs-collapsed');

            if (isCollapsed) {
                // Expand: show all children
                childRows.forEach(function (row) {
                    row.classList.remove('cfs-hidden');
                });
                parentRow.classList.remove('cfs-collapsed');
            } else {
                // Collapse: hide all children
                childRows.forEach(function (row) {
                    row.classList.add('cfs-hidden');
                });
                parentRow.classList.add('cfs-collapsed');
            }
        }

        /**
         * Attach click handlers to all parent rows.
         */
        function initExpandCollapse() {
            var parentRows = document.querySelectorAll('.cfs-parent-row');

            parentRows.forEach(function (row) {
                var groupId = row.getAttribute('data-group');
                if (!groupId) return;

                row.addEventListener('click', function (e) {
                    // Prevent toggling when clicking a link/button inside the row
                    if (e.target.closest('a, button, [data-toggle]')) return;
                    toggleGroup(groupId);
                });
            });
        }

        // Init after DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initExpandCollapse);
        } else {
            initExpandCollapse();
        }
    })();
</script>

{{-- ===== CFS Expand/Collapse Feature ===== --}}

<script>
    $('#budget_code_list_table').on('click', 'tbody tr', function () {
        const table = $('#budget_code_list_table').DataTable();
        const dataRow = table.row(this).data();

        if (dataRow) {
            const id = dataRow.sys_ID;
            const code = dataRow.code;
            const name = dataRow.name;

            $("#budget_information").text(`${code} - ${name}`);
            $("#budget_preview").val(`${code} - ${name}`);
            $("#budget_id").val(id);
            $("#budget_name").val(name);
            $("#budget_code").val(code);

            $("#budget_preview").css("background-color", "#e9ecef");
            $("#sub_budget_container").css({ "cursor": "pointer" });

            $('#sub_budget_container').attr({
                'data-toggle': 'modal',
                'data-target': '#sub_budget_code_modal'
            });

            getSiteCode(id);

            ErrorHandler.hideErrorInputMessage("#budget_preview", "#budget_message");
        }

        $("#budget_code_modal").modal('toggle');
    });

    $('#sub_budget_code_list_table').on('click', 'tbody tr', function () {
        const table = $('#sub_budget_code_list_table').DataTable();
        const dataRow = table.row(this).data();

        if (dataRow) {
            const id = dataRow.Sys_ID;
            const code = dataRow.Code;
            const name = dataRow.Name;

            $("#sub_budget_preview").val(`${code} - ${name}`);
            $("#sub_budget_id").val(id);
            $("#sub_budget_name").val(name);
            $("#sub_budget_code").val(code);

            $("#sub_budget_preview").css("background-color", "#e9ecef");

            ErrorHandler.hideErrorInputMessage("#sub_budget_preview", "#sub_budget_message");
        }

        $("#sub_budget_code_modal").modal('toggle');
    });
</script>