@extends('Partials.app')
@section('main')
    @include('Partials.navbar')
    @include('Partials.sidebar')
    @include('getFunction.getWarehouses')
    
    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid">
                <!-- TITLE -->
                <div class="row mb-1" style="background-color:#4B586A;">
                    <div class="col-sm-6" style="height:30px;">
                        <label style="font-size:15px;position:relative;top:7px;color:white;">
                            Report Stock Opname Summary
                        </label>
                    </div>
                </div>

                <div class="card">
                    <div class="tab-content p-3" id="nav-tabContent">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row p-1" style="row-gap: 1rem;">
                                            <div class="col-sm-12 col-md-12 col-lg-3">
                                                <!-- TYPE -->
                                                <div class="row align-items-center">
                                                    <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0 text-bold">Type</label>
                                                    <div class="col-sm-9 col-md-8 col-lg-7 d-flex p-0 justify-content-sm-end justify-content-md-end">
                                                        <select type="text" class="form-control" id="stockOpnameType" name="stockOpnameValue" onchange="selectType(this)" style="border-radius:0; width: 186.97px;">
                                                            <option disabled selected value="Select a Type">Select a Type</option>
                                                            <option value="ALL">All</option>
                                                            <option value="WAREHOUSE">Warehouse</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- DATE RANGE -->
                                                <div class="row p-0 align-items-center" style="margin-top: 1rem;">
                                                    <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0 text-bold">Date Range</label>
                                                    <div class="col-sm-9 col-md-8 col-lg-7 d-flex p-0 justify-content-sm-end justify-content-md-end">
                                                        <div>
                                                            <div class="input-group" id="stock_opname_date_range_container">
                                                                <div class="input-group-prepend" style="margin-right: 0px; width: 27.78px;cursor: pointer;height: 21.8px;">
                                                                    <span class="input-group-text" id="stock_opname_date_range_container_icon" style="border-radius: 0;">
                                                                        <i class="far fa-calendar-alt" style="width: 13px; height: 13px;"></i>
                                                                    </span>
                                                                </div>
                                                                <input readonly type="text" class="form-control" style="height: 21.8px;border-radius:0;background-color:white;" id="stock_opname_date_range" name="stock_opname_date_range" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row" id="dateRangeMessage" style="margin-top: .3rem;display: none;">
                                                    <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0"></label>
                                                    <div class="col-sm-9 col-md-8 col-lg-7 d-flex p-0 justify-content-sm-end justify-content-md-end text-red">
                                                        Date Range cannot be empty.
                                                    </div>
                                                </div>
                                            </div>

                                            <div id="warehouseContainer" class="col-sm-12 col-md-12 col-lg-3" style="display: none;">
                                                <div class="row align-items-center">
                                                    <label class="col-sm-3 col-md-4 col-lg-4 col-form-label p-0 text-bold">Warehouse</label>
                                                    <div class="col-sm-9 col-md-8 col-lg-7 d-flex p-0 justify-content-sm-end justify-content-md-end">
                                                        <div>
                                                            <span id="warehouseListModalTrigger" class="input-group-text form-control" data-toggle="modal" data-target="#warehouseListModal" style="border-radius:0;cursor:pointer;">
                                                                <i id="iconWarehouse" class="fas fa-gift"></i>
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <input type="text" id="warehouse_preview" class="form-control" style="border-radius:0; background-color:white;" readonly />
                                                            <input type="hidden" id="warehouse_id" name="warehouse_id" class="form-control" style="border-radius:0;" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 col-md-12 col-lg-3">
                                                <!-- EXPORT -->
                                                <div class="row align-items-center" style="margin-bottom: 1rem; gap: 0.5rem;">
                                                    <div>
                                                        <select name="print_type" id="print_type" class="form-control">
                                                            <option value="PDF">Export PDF</option>
                                                            <option value="EXCEL">Export Excel</option>
                                                        </select>
                                                    </div>
                                                    <button type="button" class="btn btn-default btn-sm" onclick="validateExportButton()">
                                                        <span>
                                                            <img src="{{ asset('AdminLTE-master/dist/img/printer.png') }}" width="17" alt="" />
                                                        </span>
                                                    </button>
                                                </div>

                                                <!-- SUBMIT -->
                                                <div class="row" style="gap: 0.5rem;">
                                                    <button type="button" class="btn btn-default btn-sm" onclick="validateShowButton()" style="margin-top: -5px;">
                                                        <img src="{{ asset('AdminLTE-master/dist/img/backwards.png') }}" width="12" alt="show" title="Show">
                                                        Show
                                                    </button>
                                                    <button type="button" class="btn btn-secondary btn-sm" onclick="resetForm()" style="margin-top: -5px;">
                                                        Reset
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12" id="table_container" style="display: none;">
                                <div class="card">
                                    <div class="card-body p-0">
                                        <table class="table table-head-fixed text-wrap" id="table_summary">
                                            <thead>
                                                <tr>
                                                    <th style="padding-top: 10px;padding-bottom: 10px;border:1px solid #e9ecef;text-align: center;background-color:#4B586A;color:white;width: 10px; vertical-align: middle;">
                                                        No
                                                    </th>
                                                    <th style="padding-top: 10px;padding-bottom: 10px;border:1px solid #e9ecef;text-align: center;background-color:#4B586A;color:white;width: 10px; vertical-align: middle;">
                                                        Stock Opname Number
                                                    </th>
                                                    <th style="padding-top: 10px;padding-bottom: 10px;border:1px solid #e9ecef;text-align: center;background-color:#4B586A;color:white;width: 10px; vertical-align: middle;">
                                                        Date
                                                    </th>
                                                    <th style="padding-top: 10px;padding-bottom: 10px;border:1px solid #e9ecef;text-align: center;background-color:#4B586A;color:white;width: 10px; vertical-align: middle;">
                                                        Warehouse
                                                    </th>
                                                    <th style="padding-top: 10px;padding-bottom: 10px;border:1px solid #e9ecef;text-align: center;background-color:#4B586A;color:white;width: 10px; vertical-align: middle;">
                                                        PIC
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @include('Inventory.StockOpname.Functions.Footer.summary')
    @include('Partials.footer')
@endsection