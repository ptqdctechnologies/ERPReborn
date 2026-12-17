@extends('Partials.app')
@section('main')
    @include('Partials.navbar')
    @include('Partials.sidebar')
    @include('getFunction.getWarehouses')
    @include('getFunction.getStockOpname')
    @include('Inventory.StockOpname.Functions.PopUp.preview')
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

                                        @include('Inventory.StockOpname.Functions.Header.header')
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-content px-3 pb-4" id="nav-tabContent">
                            <div class="row">
                                <div class="col-12">
                                    @include('Inventory.StockOpname.Functions.Header.card')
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

                                        @include('Inventory.StockOpname.Functions.Header.detail')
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