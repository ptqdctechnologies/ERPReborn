@extends('Partials.app')
@section('main')
    @include('Partials.navbar')
    @include('Partials.sidebar')
    @include('getFunction.getWarehouses')
    @include('getFunction.getStockOpname')
    @include('Inventory.StockOpname.Functions.PopUp.create')
    @include('Inventory.StockOpname.Functions.PopUp.revision')

    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid">
                <!-- TITLE -->
                <div class="row mb-1" style="background-color:#4B586A;">
                    <div class="col-sm-6" style="height:30px;">
                        <label style="font-size:15px;position:relative;top:7px;color:white;">
                            Create Stock Opname
                        </label>
                    </div>
                </div>

                @include('Inventory.StockOpname.Functions.Menu.index')

                <form id="stockOpnameForm">
                    @csrf

                    <input type="hidden" id="workflow_path_id" name="workflow_path_id" />
                    <input type="hidden" id="workflow_comment" name="workflow_comment" />
                    <input type="hidden" id="additional_data" name="additional_data" />
                    <input type="hidden" id="stockOpnameValue" name="stockOpnameValue" />

                    <div class="card">
                        <div class="tab-content px-3 pt-4 pb-2" id="nav-tabContent">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <!-- HEADER -->
                                        <div class="card-header">
                                            <label class="card-title">
                                                Header
                                            </label>
                                            <div class="card-tools">
                                                <button type="button" class="btn btn-tool" data-card-widget="collapse"
                                                    aria-label="Collapse Section Budget Information">
                                                    <i class="fas fa-angle-down btn-sm" style="color:black;"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="card-body">
                                            <div class="row py-3" style="gap: 2rem;">
                                                <div class="col-2">
                                                    <div class="row">
                                                        <div class="col-4">
                                                            <label class="p-0 text-bold">Type</label>
                                                        </div>
                                                        <div class="col">
                                                            <select type="text" class="form-control"
                                                                id="stockOpnameType" onchange="selectType(this)"
                                                                style="border-radius:0;">
                                                                <option disabled selected value="Select a Type">Select a Type
                                                                </option>
                                                                <option value="ALL">All</option>
                                                                <option value="WAREHOUSE">Warehouse</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="containerWarehouseName" class="col-3" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-4">
                                                            <label class="p-0 text-bold">Warehouse Name</label>
                                                        </div>
                                                        <div class="col-6 d-flex">
                                                            <div>
                                                                <span id="warehouseListModalTrigger" data-toggle="modal"
                                                                    data-target="#warehouseListModal"
                                                                    class="input-group-text form-control"
                                                                    style="border-radius:0;cursor:pointer;">
                                                                    <i class="fas fa-gift"></i>
                                                                </span>
                                                            </div>
                                                            <div style="flex: auto;">
                                                                <input type="text" id="warehouse_name" class="form-control"
                                                                    style="border-radius:0;background-color:white;" readonly />
                                                                <input type="hidden" id="warehouse_id" name="warehouse_id"
                                                                    class="form-control"
                                                                    style="border-radius:0;background-color:white;" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-content px-3 pb-4" id="nav-tabContent">
                            <div class="row">
                                <div class="col-12">
                                    <div class="row m-0" style="gap: 1rem;">
                                        <!-- TOTAL ITEMS -->
                                        <div class="col"
                                            style="border: 1px solid #E6EDFF; padding: 10.5px 20px; border-radius: 12px;">
                                            <div class="row">
                                                <div class="col p-0">
                                                    <p id="total_items" class="text-bold mb-0"
                                                        style="font-size: 28px; line-height: 150%;">0
                                                    </p>
                                                    <p class="mb-0" style="font-size: 16px;">Total Items</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- COUNTED -->
                                        <div class="col"
                                            style="border: 1px solid #E6EDFF; padding: 10.5px 20px; border-radius: 12px;">
                                            <div class="row">
                                                <div class="col p-0">
                                                    <p id="counted_items" class="text-bold mb-0"
                                                        style="font-size: 28px; color: green; line-height: 150%;">0
                                                    </p>
                                                    <p class="mb-0" style="font-size: 16px;">Counted</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- SHORTAGE -->
                                        <div class="col"
                                            style="border: 1px solid #E6EDFF; padding: 10.5px 20px; border-radius: 12px;">
                                            <div class="row">
                                                <div class="col p-0">
                                                    <p id="shortage_items" class="text-bold mb-0"
                                                        style="font-size: 28px; color: red; line-height: 150%;">0
                                                    </p>
                                                    <p class="mb-0" style="font-size: 16px;">Shortage</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- REJECT UNITS -->
                                        <div class="col"
                                            style="border: 1px solid #E6EDFF; padding: 10.5px 20px; border-radius: 12px;">
                                            <div class="row">
                                                <div class="col p-0">
                                                    <p id="reject_units" class="text-bold mb-0"
                                                        style="font-size: 28px; color: brown; line-height: 150%;">0
                                                    </p>
                                                    <p class="mb-0" style="font-size: 16px;">Reject Units</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-content px-3 pb-2" id="nav-tabContent">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <!-- HEADER -->
                                        <div class="card-header">
                                            <label class="card-title">
                                                Detail
                                            </label>
                                            <div class="card-tools">
                                                <button type="button" class="btn btn-tool" data-card-widget="collapse"
                                                    aria-label="Collapse Section Budget Information">
                                                    <i class="fas fa-angle-down btn-sm" style="color:black;"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="card-body py-0 px-1">
                                            <div class="row justify-content-between" style="margin: 1rem 0rem;">
                                                <div class="col d-flex align-items-center" style="gap: .5rem;">
                                                    <p style="min-width: fit-content; margin: 0;">Product Status: </p>
                                                    <select class="form-control" id="legal_entity" name="legal_entity_value"
                                                        style="border-radius:4px; max-width: 15%;" type="text">
                                                        <option value="" disabled selected>Select a Status</option>
                                                    </select>
                                                </div>
                                                <div class="col d-flex align-items-center justify-content-end"
                                                    style="gap: .5rem;">
                                                    <p style="min-width: fit-content; margin: 0;">Search Product: </p>
                                                    <input type="text" id="warehouse_name" class="form-control"
                                                        placeholder="Search..." autocomplete="off"
                                                        style="border-radius: 4px; max-width: 17%;" />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-12">
                                                <div class="wrapper-budget table-responsive" style="height: 350px;">
                                                    <table class="table table-head-fixed text-nowrap table-sm"
                                                        id="tableStockOpname">
                                                        <thead>
                                                            <tr>
                                                                <th
                                                                    style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;">
                                                                    Code</th>
                                                                <th
                                                                    style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;">
                                                                    Name</th>
                                                                <th
                                                                    style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;">
                                                                    Unit</th>
                                                                <th
                                                                    style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;">
                                                                    System</th>
                                                                <th class="containerTypeAll"
                                                                    style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center; display: none;">
                                                                    Warehouse</th>
                                                                <th
                                                                    style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center; width: 115px;">
                                                                    Good</th>
                                                                <th
                                                                    style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center; width: 115px;">
                                                                    Reject</th>
                                                                <th
                                                                    style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center; width: 115px;">
                                                                    Loss</th>
                                                                <th
                                                                    style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;">
                                                                    Total</th>
                                                                <th
                                                                    style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;">
                                                                    Status</th>
                                                                <th
                                                                    style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center;">
                                                                    Owner</th>
                                                                <th
                                                                    style="padding-top: 10px;padding-bottom: 10px;border-right:1px solid #e9ecef;text-align: center; width: 250px;">
                                                                    Note</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody></tbody>
                                                        <tfoot>
                                                            <tr id="loadingTableStockOpname" style="display: none;">
                                                                <td colspan="11" class="p-0"
                                                                    style="border: 0px; height: 150px;">
                                                                    <div
                                                                        class="d-flex flex-column justify-content-center align-items-center py-3">
                                                                        <div class="spinner-border" role="status">
                                                                            <span class="sr-only">Loading...</span>
                                                                        </div>
                                                                        <div class="mt-3"
                                                                            style="font-size: 0.75rem; font-weight: 700;">
                                                                            Loading...
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-content px-3 pb-2" id="nav-tabContent">
                            <div class="row">
                                <div class="col">
                                    <button type="button" id="stock_opname_submit_button" class="btn btn-default btn-sm float-right" data-toggle="modal" data-target="#stock_opname_create_modal" onclick="showCreateSummary()"
                                        style="margin-left: 5px;background-color:#e9ecef;border:1px solid #ced4da;">
                                        <img src="{{ asset('AdminLTE-master/dist/img/save.png') }}" width="13" alt=""
                                            title="Submit to Stock Opname"> Submit
                                    </button>
                                    <button type="button" id="stock_opname_cancel_button" class="btn btn-default btn-sm float-right"
                                        onclick="cancelForm('{{ route('StockOpname.index') }}')"
                                        style="background-color:#e9ecef;border:1px solid #ced4da;">
                                        <img src="{{ asset('AdminLTE-master/dist/img/cancel.png') }}" width="13" alt=""
                                            title="Cancel to Stock Opname"> Cancel
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </div>

    @include('Partials.footer')
    @include('Inventory.StockOpname.Functions.Footer.create')
    @include('Inventory.StockOpname.Functions.Footer.index')
@endsection