@extends('Partials.app')
@section('main')
    @include('Partials.navbar')
    @include('Partials.sidebar')
    @include('getFunction.getBudgetCode')
    
    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid">
                <!-- TITLE -->
                <div class="row mb-1" style="background-color:#4B586A;">
                    <div class="col-sm-6" style="height:30px;">
                        <label style="font-size:15px;position:relative;top:7px;color:white;">
                            Report Combined Customer Order & Budget Summary
                        </label>
                    </div>
                </div>
                
                <div class="card">
                    <input type="hidden" id="documentTypeRefID" value="<?= $documentTypeRefID; ?>">
                    <input type="hidden" id="organizationalDepartmentName" value="<?= $sessionOrganizationalDepartmentName; ?>">
                    <input type="hidden" id="organizationalJobPositionName" value="<?= $sessionOrganizationalJobPositionName; ?>">
                    
                    <div class="tab-content p-3" id="nav-tabContent">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row p-1" style="row-gap: 1rem;">
                                            @include('Sales.CombinedCustomerOrderBudget.Functions.Header.summary')
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12" id="table_container">
                                <div class="card">
                                    <div class="card-body p-0">
                                        <table class="table table-head-fixed text-wrap" id="table_summary">
                                            <thead>
                                                <tr>
                                                    <th style="border:1px solid #e9ecef;text-align: center;background-color:#4B586A;color:white;vertical-align: middle;">
                                                        No
                                                    </th>
                                                    <th style="border:1px solid #e9ecef;text-align: center;background-color:#4B586A;color:white;vertical-align: middle;">
                                                        Sub Budget Code
                                                    </th>
                                                    <th style="border:1px solid #e9ecef;text-align: center;background-color:#4B586A;color:white;vertical-align: middle;">
                                                        Work ID
                                                    </th>
                                                    <th style="border:1px solid #e9ecef;text-align: center;background-color:#4B586A;color:white;vertical-align: middle;">
                                                        Product ID
                                                    </th>
                                                    <th style="border:1px solid #e9ecef;text-align: center;background-color:#4B586A;color:white;vertical-align: middle;">
                                                        Total CO
                                                    </th>
                                                    <th style="border:1px solid #e9ecef;text-align: center;background-color:#4B586A;color:white;vertical-align: middle;">
                                                        Currency CO
                                                    </th>
                                                    <th style="border:1px solid #e9ecef;text-align: center;background-color:#4B586A;color:white;vertical-align: middle;">
                                                        Total Budget
                                                    </th>
                                                    <th style="border:1px solid #e9ecef;text-align: center;background-color:#4B586A;color:white;vertical-align: middle;">
                                                        Currency Budget
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-wrap">1</td>
                                                    <td class="text-wrap">240 - Cendana Andalas</td>
                                                    <td class="text-wrap">W-01 - Memasang beton</td>
                                                    <td class="text-wrap">2001257 - 1.0 Jasa Pemasangan Conductors, including All Joint and Jumper Connections</td>
                                                    <td class="text-wrap">20,000.00</td>
                                                    <td class="text-wrap">IDR - Indonesian Rupiah</td>
                                                    <td class="text-wrap">100,000.00</td>
                                                    <td class="text-wrap">IDR - Indonesian Rupiah</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-wrap">2</td>
                                                    <td class="text-wrap">250 - Jemur Wonosari Sby Infill</td>
                                                    <td class="text-wrap">W-03 - Pemasangan jendela dan pintu</td>
                                                    <td class="text-wrap">410011-KOBE - YN14E01106P1 Hames</td>
                                                    <td class="text-wrap">4,000.00</td>
                                                    <td class="text-wrap">IDR - Indonesian Rupiah</td>
                                                    <td class="text-wrap">25,000.00</td>
                                                    <td class="text-wrap">IDR - Indonesian Rupiah</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-wrap">3</td>
                                                    <td class="text-wrap">240 - Cendana Andalas</td>
                                                    <td class="text-wrap">W-04 - Memasang semen</td>
                                                    <td class="text-wrap">2000464 - Wiring Cabel service for Integrator</td>
                                                    <td class="text-wrap">75,000.00</td>
                                                    <td class="text-wrap">IDR - Indonesian Rupiah</td>
                                                    <td class="text-wrap">630,000.00</td>
                                                    <td class="text-wrap">IDR - Indonesian Rupiah</td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="4" style="border:1px solid #e9ecef;text-align: left;background-color:#4B586A;color:white;">
                                                        GRAND TOTAL
                                                    </th>
                                                    <th id="grandTotalCO" style="border:1px solid #e9ecef;background-color:#4B586A;color:white;">99,000.00</th>
                                                    <th style="border:1px solid #e9ecef;background-color:#4B586A;"></th>
                                                    <th id="grandTotalBudget" style="border:1px solid #e9ecef;background-color:#4B586A;color:white;">755,000.00</th>
                                                    <th style="border:1px solid #e9ecef;background-color:#4B586A;"></th>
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
        </section>
    </div>

  @include('Partials.footer')
@endsection