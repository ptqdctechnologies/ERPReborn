@extends('Partials.app')
@section('main')
    @include('Partials.navbar')
    @include('Partials.sidebar')
    @include('getFunction.getBudgetCode')
    @include('getFunction.getSiteCode')

    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid">
                <!-- TITLE -->
                <div class="row mb-1" style="background-color:#4B586A;">
                    <div class="col-sm-6" style="height:30px;">
                        <label style="font-size:15px;position:relative;top:7px;color:white;">
                            CFS Report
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
                                            <div class="col-sm-12 col-md-12 col-lg-3"
                                                style="display: flex; flex-direction: column; gap: 1rem;">
                                                <span>
                                                    <!-- BUDGET -->
                                                    @include('Components.Reports.budgetCode')
                                                </span>

                                                <span>
                                                    <!-- SUB BUDGET CODE -->
                                                    @include('Components.Reports.subBudgetCode')
                                                </span>
                                            </div>

                                            <div class="col-sm-12 col-md-12 col-lg-3">
                                                <!-- EXPORT -->
                                                <div class="row align-items-center"
                                                    style="margin-bottom: 1rem; gap: 0.5rem;">
                                                    <div>
                                                        <select name="print_type" id="print_type" class="form-control">
                                                            <option value="PDF">Export PDF</option>
                                                            <option value="EXCEL">Export Excel</option>
                                                        </select>
                                                    </div>
                                                    <button type="button" class="btn btn-default btn-sm"
                                                        onclick="validateExportButton()">
                                                        <span>
                                                            <img src="{{ asset('AdminLTE-master/dist/img/printer.png') }}"
                                                                width="17" alt="" />
                                                        </span>
                                                    </button>
                                                </div>

                                                <!-- SUBMIT -->
                                                <div class="row" style="gap: 0.5rem;">
                                                    <button type="button" class="btn btn-default btn-sm"
                                                        onclick="validateShowButton()" style="margin-top: -5px;">
                                                        <img src="{{ asset('AdminLTE-master/dist/img/backwards.png') }}"
                                                            width="12" alt="show" title="Show">
                                                        Show
                                                    </button>
                                                    <button type="button" class="btn btn-secondary btn-sm"
                                                        onclick="resetForm()" style="margin-top: -5px;">
                                                        Reset
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h3 class="text-center text-bold">COST ANALYSIS REPORT</h3>
                                        <h4 id="budget_information" class="text-center text-bold"></h4>
                                        <h4 class="text-center text-bold">13 Mar - 29 Jan 2024</h4>

                                        <div class="card-body table-responsive p-0">
                                            <table class="table table-head-fixed text-nowrap">
                                                <thead>
                                                    <tr>
                                                        <th rowspan="2"
                                                            style="padding-top: 10px;padding-bottom: 10px;border:1px solid #e9ecef;text-align: center;background-color:#4B586A;color:white;vertical-align:middle;">
                                                            Sub Budget
                                                        </th>
                                                        <th rowspan="2"
                                                            style="padding-top: 10px;padding-bottom: 10px;border:1px solid #e9ecef;text-align: center;background-color:#4B586A;color:white;vertical-align:middle;">
                                                            Work ID
                                                        </th>
                                                        <th rowspan="2"
                                                            style="padding-top: 10px;padding-bottom: 10px;border:1px solid #e9ecef;text-align: center;background-color:#4B586A;color:white;vertical-align:middle;">
                                                            Product ID
                                                        </th>
                                                        <th colspan="3"
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Customer Order
                                                        </th>
                                                        <th colspan="2"
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Progress
                                                        </th>
                                                        <th colspan="2"
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Billing
                                                        </th>
                                                        <th colspan="3"
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Budget
                                                        </th>
                                                        <th colspan="6"
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Cost
                                                        </th>
                                                        <th colspan="1"
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Forecast
                                                        </th>
                                                        <th rowspan="2"
                                                            style="padding-top: 10px;padding-bottom: 10px;border:1px solid #e9ecef;text-align: center;background-color:#4B586A;color:white;vertical-align:middle;">
                                                            Current Margin
                                                        </th>
                                                        <th colspan="3"
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Final Margin
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Origin CO
                                                        </th>
                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Variations
                                                        </th>
                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Revised CO
                                                        </th>

                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            % Complete
                                                        </th>
                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Amount
                                                        </th>

                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Invoiced Without VAT
                                                        </th>
                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Received
                                                        </th>
                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Origin Budget
                                                        </th>
                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Variations
                                                        </th>
                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Revised Budget
                                                        </th>

                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Committed Cost
                                                        </th>
                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Previous Month Cost to Date
                                                        </th>
                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Movement this Month Cost
                                                        </th>
                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Current Cost
                                                        </th>
                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Paid Cost
                                                        </th>
                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Paid VAT
                                                        </th>

                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Estimated Cost to Complete
                                                        </th>

                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;">
                                                            Final Margin
                                                        </th>
                                                        <th
                                                            style="text-align: center;background-color:#4B586A;color:white;border-right:1px solid #e9ecef;padding-right:.70rem !important;">
                                                            Final %
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr class="cfs-parent-row" data-group="group-1000" style="cursor:pointer; user-select:none;" title="Click to expand/collapse">
                                                        <th colspan="23" style="background-color: #F3F6FA;">
                                                            <span class="cfs-chevron" style="margin-right:6px; display:inline-block; transition:transform 0.2s;">&#9660;</span>
                                                            1000 OVERHEADS
                                                        </th>
                                                        <tr class="cfs-child-row" data-parent="group-1000" style="background-color: #E6F0DC;">
                                                            <th>1001 - Overhead</th>
                                                            <th>W-07 - Pondasi</th>
                                                            <th>1003481 - Bimetalic Clamp</th>
                                                            <th>850,000,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                850,000,000.00
                                                            </th>
                                                            <th rowspan="8" style="text-decoration: underline; color: blue;">
                                                                <span data-toggle="modal" data-target="#budget_summary_modal"
                                                                    style="cursor: pointer;">
                                                                    72.00 <!-- HERE -->
                                                                </span>
                                                            </th>
                                                            <th rowspan="8" style="text-decoration: underline; color: blue;">
                                                                <span data-toggle="modal" data-target="#budget_summary_modal"
                                                                    style="cursor: pointer;">
                                                                    612,000,000.00 <!-- HERE -->
                                                                </span>
                                                            </th>
                                                            <th rowspan="8" style="text-decoration: underline; color: blue;">
                                                                <span data-toggle="modal" data-target="#budget_summary_modal"
                                                                    style="cursor: pointer;">
                                                                    559,980,000.00 <!-- HERE -->
                                                                </span>
                                                            </th>
                                                            <th rowspan="8" style="text-decoration: underline; color: blue;">
                                                                <span data-toggle="modal" data-target="#budget_summary_modal"
                                                                    style="cursor: pointer;">
                                                                    503,982,000.00 <!-- HERE -->
                                                                </span>
                                                            </th>
                                                            <th>680,000,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                680,000,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                578,000,000.00
                                                            </th>
                                                            <th>455,600,000.00</th>
                                                            <th>34,000,000.00</th>
                                                            <th>489,600,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                416,160,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                45,777,600.00
                                                            </th>
                                                            <th>680,000,000.00</th>
                                                            <th>122,400,000.00</th>
                                                            <th>170,000,000.00</th>
                                                            <th>20.00%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-1000" style="background-color: #E6F0DC;">
                                                            <th>1002 - Capex</th>
                                                            <th>W-09 - Atap</th>
                                                            <th>111307-0000 - Circuit Breakers</th>
                                                            <th>11,056,882,563.86</th>
                                                            <th>1,380,000,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                12,436,882,563.86
                                                            </th>
                                                            <th>9,515,561,362.72</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                9,515,561,362.72
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                8,218,004,381.57
                                                            </th>
                                                            <th>7,493,536,249.29</th>
                                                            <th>320,812,329.00</th>
                                                            <th>7,814,348,578.29</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                7,030,000,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                773,300,000.00
                                                            </th>
                                                            <th>9,515,561,362.72</th>
                                                            <th>1,886,419,821.52</th>
                                                            <th>2,921,321,201.14</th>
                                                            <th>23.49%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-1000" style="background-color: #E6F0DC;">
                                                            <th>1003 - Overhead TE Indorama</th>
                                                            <th>W-09 - Atap</th>
                                                            <th>211277-0000 - Clamp Sling</th>
                                                            <th>420,000,000.00</th>
                                                            <th>35,000,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                455,000,000.00
                                                            </th>
                                                            <th>336,000,000.00</th>
                                                            <th>28,000,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                364,000,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                273,000,000.00
                                                            </th>
                                                            <th>203,112,000.00</th>
                                                            <th>21,840,000.00</th>
                                                            <th>224,952,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                179,961,600.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                19,795,776.00
                                                            </th>
                                                            <th>374,920,000.00</th>
                                                            <th>48,048,000.00</th>
                                                            <th>80,080,000.00</th>
                                                            <th>17.60%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-1000" style="background-color: #E6F0DC;">
                                                            <th>1004 - Site Office</th>
                                                            <th>W-01 - Persiapan</th>
                                                            <th>1002210 - Container Office 20 ft</th>
                                                            <th>640,000,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                640,000,000.00
                                                            </th>
                                                            <th>512,000,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                512,000,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                460,800,000.00
                                                            </th>
                                                            <th>409,600,000.00</th>
                                                            <th>25,600,000.00</th>
                                                            <th>435,200,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                391,680,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                43,084,800.00
                                                            </th>
                                                            <th>496,640,000.00</th>
                                                            <th>108,800,000.00</th>
                                                            <th>143,360,000.00</th>
                                                            <th>22.40%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-1000" style="background-color: #E6F0DC;">
                                                            <th>1005 - Mobilisasi & Demobilisasi</th>
                                                            <th>W-01 - Persiapan</th>
                                                            <th>1002305 - Sewa Truk Crane</th>
                                                            <th>375,000,000.00</th>
                                                            <th>25,000,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                400,000,000.00
                                                            </th>
                                                            <th>300,000,000.00</th>
                                                            <th>20,000,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                320,000,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                320,000,000.00
                                                            </th>
                                                            <th>144,000,000.00</th>
                                                            <th>16,000,000.00</th>
                                                            <th>160,000,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                128,000,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                14,080,000.00
                                                            </th>
                                                            <th>320,000,000.00</th>
                                                            <th>40,000,000.00</th>
                                                            <th>80,000,000.00</th>
                                                            <th>20.00%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-1000" style="background-color: #E6F0DC;">
                                                            <th>1006 - K3 & Safety</th>
                                                            <th>W-01 - Persiapan</th>
                                                            <th>1002418 - APD Set</th>
                                                            <th>180,000,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                180,000,000.00
                                                            </th>
                                                            <th>144,000,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                144,000,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                129,600,000.00
                                                            </th>
                                                            <th>100,800,000.00</th>
                                                            <th>7,200,000.00</th>
                                                            <th>108,000,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                97,200,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                10,692,000.00
                                                            </th>
                                                            <th>151,200,000.00</th>
                                                            <th>18,000,000.00</th>
                                                            <th>28,800,000.00</th>
                                                            <th>16.00%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-1000" style="background-color: #E6F0DC;">
                                                            <th>1007 - Komunikasi & IT</th>
                                                            <th>W-01 - Persiapan</th>
                                                            <th>1002611 - Modem & Paket Data</th>
                                                            <th>96,000,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                96,000,000.00
                                                            </th>
                                                            <th>76,800,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                76,800,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                76,800,000.00
                                                            </th>
                                                            <th>51,200,000.00</th>
                                                            <th>6,400,000.00</th>
                                                            <th>57,600,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                51,840,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                5,702,400.00
                                                            </th>
                                                            <th>78,336,000.00</th>
                                                            <th>14,400,000.00</th>
                                                            <th>17,664,000.00</th>
                                                            <th>18.40%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-1000" style="background-color: #FDF3C4;">
                                                            <th colspan="2"></th>
                                                            <th style="border-bottom: 1px solid #dee2e6;">Total 1000</th>
                                                            <th>13,617,882,563.86</th>
                                                            <th>1,440,000,000.00</th>
                                                            <th>15,057,882,563.86</th>
                                                            <th>11,564,361,362.72</th>
                                                            <th>48,000,000.00</th>
                                                            <th>11,612,361,362.72</th>
                                                            <th>10,056,204,381.57</th>
                                                            <th>8,857,848,249.29</th>
                                                            <th>431,852,329.00</th>
                                                            <th>9,289,700,578.29</th>
                                                            <th>8,294,841,600.00</th>
                                                            <th>912,432,576.00</th>
                                                            <th>11,616,657,362.72</th>
                                                            <th>2,238,067,821.52</th>
                                                            <th>3,441,225,201.14</th>
                                                            <th>22.85%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-1000">
                                                            <td colspan="24" style="border-bottom: 1px solid #dee2e6;"></td>
                                                        </tr>

                                                        <tr class="cfs-parent-row" data-group="group-2000" style="cursor:pointer; user-select:none;" title="Click to expand/collapse">
                                                            <th colspan="24" style="background-color: #F3F6FA;">
                                                                <span class="cfs-chevron" style="margin-right:6px; display:inline-block; transition:transform 0.2s;">&#9660;</span>
                                                                2000 MATERIALS
                                                            </th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-2000" style="background-color: #E6F0DC;">
                                                            <th>2001 Tower T1 – T7</th>
                                                            <th>W-03 - Plumbing dan Sanitasi</th>
                                                            <th>1000463 - Fan Processor</th>
                                                            <th>2,437,654,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                2,437,654,000.00
                                                            </th>
                                                            <th rowspan="6" style="text-decoration: underline; color: blue;">
                                                                <span data-toggle="modal" data-target="#budget_summary_modal"
                                                                    style="cursor: pointer;">
                                                                    79.03 <!-- HERE -->
                                                                </span>
                                                            </th>
                                                            <th rowspan="6" style="text-decoration: underline; color: blue;">
                                                                <span data-toggle="modal" data-target="#budget_summary_modal"
                                                                    style="cursor: pointer;">
                                                                    5,649,495,800.00 <!-- HERE -->
                                                                </span>
                                                            </th>
                                                            <th rowspan="6" style="text-decoration: underline; color: blue;">
                                                                <span data-toggle="modal" data-target="#budget_summary_modal"
                                                                    style="cursor: pointer;">
                                                                    5,416,919,620.00 <!-- HERE -->
                                                                </span>
                                                            </th>
                                                            <th rowspan="6" style="text-decoration: underline; color: blue;">
                                                                <span data-toggle="modal" data-target="#budget_summary_modal"
                                                                    style="cursor: pointer;">
                                                                    5,004,910,358.00 <!-- HERE -->
                                                                </span>
                                                            </th>
                                                            <th>1,864,805,310.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                1,864,805,310.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                1,864,805,310.00
                                                            </th>
                                                            <th>1,864,805,310.00</th>
                                                            <th>0.00</th>
                                                            <th>1,864,805,310.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                1,715,620,885.20
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                188,718,297.37
                                                            </th>
                                                            <th>1,864,805,310.00</th>
                                                            <th>572,848,690.00</th>
                                                            <th>572,848,690.00</th>
                                                            <th>23.50%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-2000" style="background-color: #E6F0DC;">
                                                            <th>2002 - Conductor</th>
                                                            <th>W-05 - Stringing</th>
                                                            <th>1004121 - Conductor ACSR/AS 450-A1/SA1A-54/7</th>
                                                            <th>1,825,200,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                1,825,200,000.00
                                                            </th>
                                                            <th>1,396,278,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                1,396,278,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                1,396,278,000.00
                                                            </th>
                                                            <th>977,394,600.00</th>
                                                            <th>139,627,800.00</th>
                                                            <th>1,117,022,400.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                1,005,320,160.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                110,585,217.60
                                                            </th>
                                                            <th>1,424,203,560.00</th>
                                                            <th>343,137,600.00</th>
                                                            <th>400,996,440.00</th>
                                                            <th>21.97%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-2000" style="background-color: #E6F0DC;">
                                                            <th>2003 - OPGW</th>
                                                            <th>W-05 - Stringing</th>
                                                            <th>1004120 - Set of Double OPGW 70</th>
                                                            <th>942,500,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                942,500,000.00
                                                            </th>
                                                            <th>721,012,500.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                721,012,500.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                721,012,500.00
                                                            </th>
                                                            <th>396,556,875.00</th>
                                                            <th>72,101,250.00</th>
                                                            <th>468,658,125.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                398,359,406.25
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                43,819,534.69
                                                            </th>
                                                            <th>721,012,500.00</th>
                                                            <th>143,966,875.00</th>
                                                            <th>221,487,500.00</th>
                                                            <th>23.50%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-2000" style="background-color: #E6F0DC;">
                                                            <th>2004 - Insulator & Fitting</th>
                                                            <th>W-05 - Stringing</th>
                                                            <th>1004135 - Tension set quadruple string</th>
                                                            <th>1,667,376,000.00</th>
                                                            <th>120,000,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                1,787,376,000.00
                                                            </th>
                                                            <th>1,275,542,640.00</th>
                                                            <th>91,800,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                1,367,342,640.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                1,093,874,112.00
                                                            </th>
                                                            <th>615,304,188.00</th>
                                                            <th>136,734,264.00</th>
                                                            <th>752,038,452.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                639,232,684.20
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                70,315,595.26
                                                            </th>
                                                            <th>1,367,342,640.00</th>
                                                            <th>231,018,348.00</th>
                                                            <th>420,033,360.00</th>
                                                            <th>23.50%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-2000" style="background-color: #E6F0DC;">
                                                            <th>2005 - Grounding Material</th>
                                                            <th>W-08 - Grounding</th>
                                                            <th>1004210 - Grounding Rod Cu 5/8 inch</th>
                                                            <th>156,000,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                156,000,000.00
                                                            </th>
                                                            <th>119,340,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                119,340,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                116,953,200.00
                                                            </th>
                                                            <th>116,953,200.00</th>
                                                            <th>0.00</th>
                                                            <th>116,953,200.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                111,105,540.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                12,221,609.40
                                                            </th>
                                                            <th>116,953,200.00</th>
                                                            <th>39,046,800.00</th>
                                                            <th>39,046,800.00</th>
                                                            <th>25.03%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-2000" style="background-color: #FDF3C4;">
                                                            <th colspan="2"></th>
                                                            <th style="border-bottom: 1px solid #dee2e6;">Total 2000</th>
                                                            <th>7,028,730,000.00</th>
                                                            <th>120,000,000.00</th>
                                                            <th>7,148,730,000.00</th>
                                                            <th>5,376,978,450.00</th>
                                                            <th>91,800,000.00</th>
                                                            <th>5,468,778,450.00</th>
                                                            <th>5,192,923,122.00</th>
                                                            <th>3,971,014,173.00</th>
                                                            <th>348,463,314.00</th>
                                                            <th>4,319,477,487.00</th>
                                                            <th>3,869,638,675.65</th>
                                                            <th>425,660,254.32</th>
                                                            <th>5,494,317,210.00</th>
                                                            <th>1,330,018,313.00</th>
                                                            <th>1,654,412,790.00</th>
                                                            <th>23.14%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-2000">
                                                            <td colspan="24" style="border-bottom: 1px solid #dee2e6;"></td>
                                                        </tr>

                                                        <tr class="cfs-parent-row" data-group="group-3000" style="cursor:pointer; user-select:none;" title="Click to expand/collapse">
                                                            <th colspan="24" style="background-color: #F3F6FA;">
                                                                <span class="cfs-chevron" style="margin-right:6px; display:inline-block; transition:transform 0.2s;">&#9660;</span>
                                                                3000 SUBCONTRACTOR
                                                            </th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-3000" style="background-color: #E6F0DC;">
                                                            <th colspan="3">3001 - Pekerjaan Sipil</th>
                                                            <th>1,890,000,000.00</th>
                                                            <th>85,000,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                1,975,000,000.00
                                                            </th>
                                                            <th rowspan="8" style="text-decoration: underline; color: blue;">
                                                                <span data-toggle="modal" data-target="#budget_summary_modal"
                                                                    style="cursor: pointer;">
                                                                    55.40 <!-- HERE -->
                                                                </span>
                                                            </th>
                                                            <th rowspan="8" style="text-decoration: underline; color: blue;">
                                                                <span data-toggle="modal" data-target="#budget_summary_modal"
                                                                    style="cursor: pointer;">
                                                                    2,761,500,000.00 <!-- HERE -->
                                                                </span>
                                                            </th>
                                                            <th rowspan="8" style="text-decoration: underline; color: blue;">
                                                                <span data-toggle="modal" data-target="#budget_summary_modal"
                                                                    style="cursor: pointer;">
                                                                    2,527,350,000.00 <!-- HERE -->
                                                                </span>
                                                            </th>
                                                            <th rowspan="8" style="text-decoration: underline; color: blue;">
                                                                <span data-toggle="modal" data-target="#budget_summary_modal"
                                                                    style="cursor: pointer;">
                                                                    2,295,615,000.00 <!-- HERE -->
                                                                </span>
                                                            </th>
                                                            <th>1,549,800,000.00</th>
                                                            <th>69,700,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                1,619,500,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                1,619,500,000.00
                                                            </th>
                                                            <th>1,057,800,000.00</th>
                                                            <th>127,510,000.00</th>
                                                            <th>1,185,310,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                999,908,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                109,989,880.00
                                                            </th>
                                                            <th>1,652,587,000.00</th>
                                                            <th>260,190,000.00</th>
                                                            <th>322,413,000.00</th>
                                                            <th>16.32%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-3000" style="background-color: #fff;">
                                                            <td></td>
                                                            <td>W-02 - Galian</td>
                                                            <td>3000101 - Jasa Galian Tanah</td>
                                                            <td>420,000,000.00</td>
                                                            <td>0.00</td>
                                                            <td style="text-decoration: underline; color: blue;">
                                                                420,000,000.00
                                                            </td>
                                                            <td>344,400,000.00</td>
                                                            <td>0.00</td>
                                                            <td style="text-decoration: underline; color: blue;">
                                                                344,400,000.00
                                                            </td>
                                                            <td style="text-decoration: underline; color: blue;">
                                                                344,400,000.00
                                                            </td>
                                                            <td>344,400,000.00</td>
                                                            <td>0.00</td>
                                                            <td>344,400,000.00</td>
                                                            <td style="text-decoration: underline; color: blue;">
                                                                327,180,000.00
                                                            </td>
                                                            <td style="text-decoration: underline; color: blue;">
                                                                35,989,800.00
                                                            </td>
                                                            <td>344,400,000.00</td>
                                                            <td>75,600,000.00</td>
                                                            <td>75,600,000.00</td>
                                                            <td>18.00%</td>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-3000" style="background-color: #fff;">
                                                            <td></td>
                                                            <td>W-07 - Pondasi</td>
                                                            <td>3000102 - Jasa Pengecoran Pondasi</td>
                                                            <td>1,260,000,000.00</td>
                                                            <td>85,000,000.00</td>
                                                            <td style="text-decoration: underline; color: blue;">
                                                                1,345,000,000.00
                                                            </td>
                                                            <td>1,033,200,000.00</td>
                                                            <td>69,700,000.00</td>
                                                            <td style="text-decoration: underline; color: blue;">
                                                                1,102,900,000.00
                                                            </td>
                                                            <td style="text-decoration: underline; color: blue;">
                                                                1,102,900,000.00
                                                            </td>
                                                            <td>661,740,000.00</td>
                                                            <td>110,290,000.00</td>
                                                            <td>772,030,000.00</td>
                                                            <td style="text-decoration: underline; color: blue;">
                                                                617,624,000.00
                                                            </td>
                                                            <td style="text-decoration: underline; color: blue;">
                                                                67,938,640.00
                                                            </td>
                                                            <td>1,135,987,000.00</td>
                                                            <td>169,470,000.00</td>
                                                            <td>209,013,000.00</td>
                                                            <td>15.54%</td>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-3000" style="background-color: #fff;">
                                                            <td></td>
                                                            <td>W-08 - Grounding</td>
                                                            <td>3000103 - Jasa Pemasangan Grounding</td>
                                                            <td>210,000,000.00</td>
                                                            <td>0.00</td>
                                                            <td style="text-decoration: underline; color: blue;">
                                                                210,000,000.00
                                                            </td>
                                                            <td>172,200,000.00</td>
                                                            <td>0.00</td>
                                                            <td style="text-decoration: underline; color: blue;">
                                                                172,200,000.00
                                                            </td>
                                                            <td style="text-decoration: underline; color: blue;">
                                                                172,200,000.00
                                                            </td>
                                                            <td>51,660,000.00</td>
                                                            <td>17,220,000.00</td>
                                                            <td>68,880,000.00</td>
                                                            <td style="text-decoration: underline; color: blue;">
                                                                617,624,000.00
                                                            </td>
                                                            <td style="text-decoration: underline; color: blue;">
                                                                67,938,640.00
                                                            </td>
                                                            <td>1,135,987,000.00</td>
                                                            <td>169,470,000.00</td>
                                                            <td>209,013,000.00</td>
                                                            <td>15.54%</td>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-3000" style="background-color: #E6F0DC;">
                                                            <th>3002 - Erection Tower</th>
                                                            <th>W-04 - Erection</th>
                                                            <th>3000201 - Jasa Erection Tower</th>
                                                            <th>1,540,000,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                1,540,000,000.00
                                                            </th>
                                                            <th>1,262,800,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                1,262,800,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                1,262,800,000.00
                                                            </th>
                                                            <th>631,400,000.00</th>
                                                            <th>126,280,000.00</th>
                                                            <th>757,680,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                606,144,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                66,675,840.00
                                                            </th>
                                                            <th>1,262,800,000.00</th>
                                                            <th>166,320,000.00</th>
                                                            <th>277,200,000.00</th>
                                                            <th>18.00%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-3000" style="background-color: #E6F0DC;">
                                                            <th>3003 - Stringing</th>
                                                            <th>W-05 - Finishing</th>
                                                            <th>3000301 - Jasa Stringing Konduktor</th>
                                                            <th>1,120,000,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                1,120,000,000.00
                                                            </th>
                                                            <th>918,400,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                918,400,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                918,400,000.00
                                                            </th>
                                                            <th>229,600,000.00</th>
                                                            <th>91,840,000.00</th>
                                                            <th>321,440,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                257,152,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                28,286,720.00
                                                            </th>
                                                            <th>955,136,000.00</th>
                                                            <th>70,560,000.00</th>
                                                            <th>164,864,000.00</th>
                                                            <th>14.72%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-3000" style="background-color: #E6F0DC;">
                                                            <th>3004 - Testing & Commissioning</th>
                                                            <th>W-10 - Commissioning</th>
                                                            <th>3000401 - Jasa Testing & Commissioning</th>
                                                            <th>350,000,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                350,000,000.00
                                                            </th>
                                                            <th>287,000,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                287,000,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                287,000,000.00
                                                            </th>
                                                            <th>0.00</th>
                                                            <th>0.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                0.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                0.00
                                                            </th>
                                                            <th>287,000,000.00</th>
                                                            <th>0.00</th>
                                                            <th>63,000,000.00</th>
                                                            <th>18.00%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-3000" style="background-color: #FDF3C4;">
                                                            <th colspan="2"></th>
                                                            <th style="border-bottom: 1px solid #dee2e6;">Total 3000</th>
                                                            <th>4,900,000,000.00</th>
                                                            <th>85,000,000.00</th>
                                                            <th>4,985,000,000.00</th>
                                                            <th>4,018,000,000.00</th>
                                                            <th>69,700,000.00</th>
                                                            <th>4,087,700,000.00</th>
                                                            <th>4,087,700,000.00</th>
                                                            <th>1,918,800,000.00</th>
                                                            <th>345,630,000.00</th>
                                                            <th>2,264,430,000.00</th>
                                                            <th>1,863,204,000.00</th>
                                                            <th>204,952,440.00</th>
                                                            <th>4,157,523,000.00</th>
                                                            <th>497,070,000.00</th>
                                                            <th>827,477,000.00</th>
                                                            <th>16.60%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-3000">
                                                            <td colspan="24" style="border-bottom: 1px solid #dee2e6;"></td>
                                                        </tr>

                                                        <tr class="cfs-parent-row" data-group="group-4000" style="cursor:pointer; user-select:none;" title="Click to expand/collapse">
                                                            <th colspan="24" style="background-color: #F3F6FA;">
                                                                <span class="cfs-chevron" style="margin-right:6px; display:inline-block; transition:transform 0.2s;">&#9660;</span>
                                                                4000 EQUIPMENT
                                                            </th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-4000" style="background-color: #E6F0DC;">
                                                            <th>4001 - Sewa Alat Berat</th>
                                                            <th>W-04 - Erection</th>
                                                            <th>4000110 - Sewa Mobile Crane 50 T</th>
                                                            <th>480,000,000.00</th>
                                                            <th>60,000,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                540,000,000.00
                                                            </th>
                                                            <th rowspan="4" style="text-decoration: underline; color: blue;">
                                                                <span data-toggle="modal" data-target="#budget_summary_modal"
                                                                    style="cursor: pointer;">
                                                                    64.14 <!-- HERE -->
                                                                </span>
                                                            </th>
                                                            <th rowspan="4" style="text-decoration: underline; color: blue;">
                                                                <span data-toggle="modal" data-target="#budget_summary_modal"
                                                                    style="cursor: pointer;">
                                                                    585,000,000.00 <!-- HERE -->
                                                                </span>
                                                            </th>
                                                            <th rowspan="4" style="text-decoration: underline; color: blue;">
                                                                <span data-toggle="modal" data-target="#budget_summary_modal"
                                                                    style="cursor: pointer;">
                                                                    526,500,000.00 <!-- HERE -->
                                                                </span>
                                                            </th>
                                                            <th rowspan="4" style="text-decoration: underline; color: blue;">
                                                                <span data-toggle="modal" data-target="#budget_summary_modal"
                                                                    style="cursor: pointer;">
                                                                    473,850,000.00 <!-- HERE -->
                                                                </span>
                                                            </th>
                                                            <th>408,000,000.00</th>
                                                            <th>51,000,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                459,000,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                459,000,000.00
                                                            </th>
                                                            <th>229,500,000.00</th>
                                                            <th>45,900,000.00</th>
                                                            <th>275,400,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                247,860,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                27,264,600.00
                                                            </th>
                                                            <th>472,770,000.00</th>
                                                            <th>48,600,000.00</th>
                                                            <th>67,230,000.00</th>
                                                            <th>12.45%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-4000" style="background-color: #E6F0DC;">
                                                            <th>4002 - Transportasi Material</th>
                                                            <th>W-01 - Persiapan</th>
                                                            <th>4000210 - Trucking Jakarta – Site</th>
                                                            <th>300,000,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                300,000,000.00
                                                            </th>
                                                            <th>255,000,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                255,000,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                229,500,000.00
                                                            </th>
                                                            <th>165,750,000.00</th>
                                                            <th>25,500,000.00</th>
                                                            <th>191,250,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                172,125,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                18,933,750.00
                                                            </th>
                                                            <th>255,000,000.00</th>
                                                            <th>33,750,000.00</th>
                                                            <th>45,000,000.00</th>
                                                            <th>15.00%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-4000" style="background-color: #E6F0DC;">
                                                            <th>4003 - Alat Ukur</th>
                                                            <th>W-10 - Commissioning</th>
                                                            <th>4000310 - Sewa Total Station</th>
                                                            <th>72,000,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                72,000,000.00
                                                            </th>
                                                            <th>61,200,000.00</th>
                                                            <th>0.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                61,200,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                61,200,000.00
                                                            </th>
                                                            <th>24,480,000.00</th>
                                                            <th>6,120,000.00</th>
                                                            <th>30,600,000.00</th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                27,540,000.00
                                                            </th>
                                                            <th style="text-decoration: underline; color: blue;">
                                                                3,029,400.00
                                                            </th>
                                                            <th>59,976,000.00</th>
                                                            <th>5,400,000.00</th>
                                                            <th>12,024,000.00</th>
                                                            <th>16.70%</th>
                                                        </tr>
                                                        <tr class="cfs-child-row" data-parent="group-4000" style="background-color: #FDF3C4;">
                                                            <th colspan="2"></th>
                                                            <th style="border-bottom: 1px solid #dee2e6;">Total 4000</th>
                                                            <th>852,000,000.00</th>
                                                            <th>60,000,000.00</th>
                                                            <th>912,000,000.00</th>
                                                            <th>724,200,000.00</th>
                                                            <th>51,000,000.00</th>
                                                            <th>775,200,000.00</th>
                                                            <th>749,700,000.00</th>
                                                            <th>419,730,000.00</th>
                                                            <th>77,520,000.00</th>
                                                            <th>497,250,000.00</th>
                                                            <th>447,525,000.00</th>
                                                            <th>49,227,750.00</th>
                                                            <th>787,746,000.00</th>
                                                            <th>87,750,000.00</th>
                                                            <th>124,254,000.00</th>
                                                            <th>13.62%</th>
                                                        </tr>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="modal fade" id="budget_summary_modal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document"
            style="min-height: calc(100vh - 3.5rem); display: flex; align-items: center;">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 style="margin: 0px;font-weight:bold;">
                        <!-- Are you sure you want to save this data? -->
                    </h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="wrapper-budget card-body table-responsive p-0" style="max-height:200px;">
                        <table class="table table-head-fixed text-nowrap table-sm" id="budget_summary_table"
                            style="border: 1px solid #dee2e6;">
                            <thead>
                                <tr>
                                    <th>Product ID</th>
                                    <th>Qty</th>
                                    <th>Cost</th>
                                    <th>UOM</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        2001257 - 1.0 Jasa Pemasangan Conductors, including All Joint and Jumper Connections
                                    </td>
                                    <td>
                                        3
                                    </td>
                                    <td>
                                        50,000,000.00
                                    </td>
                                    <td>
                                        Is
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        Box Panel ACPDB
                                    </td>
                                    <td>
                                        5
                                    </td>
                                    <td>
                                        30,000,000.00
                                    </td>
                                    <td>
                                        Ea
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        Heat Detector
                                    </td>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        5,000,000.00
                                    </td>
                                    <td>
                                        Ea
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- <div class="card-body">
                        <div class="row">
                            <div class="col text-right p-0" style="font-size: 0.77rem; color: #212529; font-weight: 600;">
                                Total : <span id="budget_summary_total_table">0.00</span>
                            </div>
                        </div>
                    </div> -->
                </div>
                <!-- <div class="modal-footer">
                    <button type="button" id="cancel_summary" class="btn btn-default btn-sm" data-dismiss="modal"
                        aria-label="close_sumamry" style="background-color:#e9ecef;border:1px solid #ced4da;">
                        <img src="{{ asset('AdminLTE-master/dist/img/cancel.png') }}" width="13" alt="cancel-summary"
                            title="Cancel Summary" /> No, cancel
                    </button>
                    <button type="button" id="submit_summary" class="btn btn-default btn-sm" data-dismiss="modal"
                        onclick="commentWorkflow()"
                        style="margin-right: 5px;background-color:#e9ecef;border:1px solid #ced4da;">
                        <img src="{{ asset('AdminLTE-master/dist/img/save.png') }}" width="13" alt="submit-summary"
                            title="Save Summary" />
                        Yes, save it
                    </button>
                </div> -->
            </div>
        </div>
    </div>
    
    @include('Partials.footer')
    @include('Purchase.PurchaseOrder.Functions.Footer.footerReportCFS')
@endsection