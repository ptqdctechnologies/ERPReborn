<?php

namespace App\Services\Budget;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Helpers\ZhtHelper\System\FrontEnd\Helper_APICall;
use App\Helpers\ZhtHelper\System\Helper_Environment;
use App\Helpers\ZhtHelper\General\Helper_Encode;
use Carbon\Carbon;

class BudgetService
{
    public function reportModifyBudgetDetailData(Request $request): array
    {
        $dataDummy = collect([
            [
                'productCode' => '2000253',
                'productName' => 'Install PLN Connection',
                'origin' => 250000.00,
                'previous' => 500000.00,
                'qty' => 2,
                'addSubt' => 100000.00,
                'total' => 600000.00
            ],
            [
                'productCode' => '2000245',
                'productName' => 'Concrete Formwork',
                'origin' => 150000.00,
                'previous' => 150000.00,
                'qty' => 1,
                'addSubt' => 50000.00,
                'total' => 200000.00
            ],
            [
                'productCode' => '1000185',
                'productName' => 'Cable Ladder Outdoor W300',
                'origin' => 375000.00,
                'previous' => 300000.00,
                'qty' => -1,
                'addSubt' => -75000.00,
                'total' => 225000.00
            ],
            [
                'productCode' => '1000416',
                'productName' => 'Double Nipple 3/4 Besi',
                'origin' => 110000.00,
                'previous' => 200000.00,
                'qty' => 3,
                'addSubt' => -90000.00,
                'total' => 110000.00
            ],
            [
                'productCode' => '2000127',
                'productName' => 'Install Kabel grounding BCC 50mm',
                'origin' => 50000.00,
                'previous' => 100000.00,
                'qty' => -1,
                'addSubt' => 40000.00,
                'total' => 140000.00
            ],
        ]);

        $compact = [
            'dataHeader' => [
                'modifyNumber' => 'MB01-53000004',
                'budget_code' => 'Q000062',
                'budget_name' => 'XL Microcell 2007',
                'sub_budget_code' => '235',
                'sub_budget_name' => 'Ampang Kuranji - Padang',
                'date' => '2025-05-22',
                'transporterCode' => 'VDR-2594',
                'transporterName' => 'Aman Jaya',
                'deliveryFrom' => 'QDC',
                'deliveryTo' => 'Gudang Tigaraksa',
                'PIC' => 'Abdul Rahman Sitompul'
            ],
            'dataDetail' => $dataDummy->toArray(),
            'total' => $dataDummy->sum('total'),
        ];

        return $compact;
    }

    public function reportModifyBudgetSummaryData(Request $request): array
    {
        $budgetID = $request->budget_id;
        $budgetCode = $request->budget;
        $budgetName = $request->budget_name;
        $subBudgetID = $request->sub_budget_id;
        $subBudget = $request->sub_budget;
        $subBudgetName = $request->sub_budget_name;
        $explodeDate = isset($request->testing) ? explode(" - ", $request->testing) : [];
        $startDate = isset($explodeDate[0]) ? $explodeDate[0] : null;
        $endDate = isset($explodeDate[1]) ? $explodeDate[1] : null;

        $dataDummy = collect([
            [
                'documentNumber' => 'MB/QDC/2025/0000001',
                'combinedBudget_RefID' => '46000000000033',
                'combinedBudgetCode' => 'Q000062',
                'combinedBudgetName' => 'XL Microcell 2007',
                'combniedBudgetSection_RefID' => '143000000000307',
                'combniedBudgetSectionCode' => '240',
                'combniedBudgetSectionName' => 'Cendana Andalas',
                'pic' => 'Abdul Rahman Sitompul',
                'date' => '2025-06-23 00:00:00 +07',
                'total' => 31232.39,
                'status' => 'approved'
            ],
            [
                'documentNumber' => 'MB/QDC/2025/0000002',
                'combinedBudget_RefID' => '46000000000033',
                'combinedBudgetCode' => 'Q000062',
                'combinedBudgetName' => 'XL Microcell 2007',
                'combniedBudgetSection_RefID' => '143000000000307',
                'combniedBudgetSectionCode' => '240',
                'combniedBudgetSectionName' => 'Cendana Andalas',
                'pic' => 'Dewi Kartika',
                'date' => '2025-06-26 00:00:00 +07',
                'total' => -28750.00,
                'status' => 'reject'
            ],
            [
                'documentNumber' => 'MB/QDC/2025/0000003',
                'combinedBudget_RefID' => '46000000000033',
                'combinedBudgetCode' => 'Q000062',
                'combinedBudgetName' => 'XL Microcell 2007',
                'combniedBudgetSection_RefID' => '143000000000307',
                'combniedBudgetSectionCode' => '240',
                'combniedBudgetSectionName' => 'Cendana Andalas',
                'pic' => 'Rizky Hidayat',
                'date' => '2025-06-29 00:00:00 +07',
                'total' => 35400.75,
                'status' => 'approved'
            ],
            [
                'documentNumber' => 'MB/QDC/2025/0000004',
                'combinedBudget_RefID' => '46000000000033',
                'combinedBudgetCode' => 'Q000062',
                'combinedBudgetName' => 'XL Microcell 2007',
                'combniedBudgetSection_RefID' => '143000000000307',
                'combniedBudgetSectionCode' => '240',
                'combniedBudgetSectionName' => 'Cendana Andalas',
                'pic' => 'Siti Marlina',
                'date' => '2025-07-02 00:00:00 +07',
                'total' => -29999.99,
                'status' => 'reject'
            ],
            [
                'documentNumber' => 'MB/QDC/2025/0000005',
                'combinedBudget_RefID' => '46000000000033',
                'combinedBudgetCode' => 'Q000062',
                'combinedBudgetName' => 'XL Microcell 2007',
                'combniedBudgetSection_RefID' => '143000000000307',
                'combniedBudgetSectionCode' => '240',
                'combniedBudgetSectionName' => 'Cendana Andalas',
                'pic' => 'Andi Saputra',
                'date' => '2025-07-09 00:00:00 +07',
                'total' => 32100.00,
                'status' => 'approved'
            ]
        ]);

        $filtered = $dataDummy->filter(function ($item) use ($budgetID, $subBudgetID, $startDate, $endDate) {
            // Filter berdasarkan budgetID dan subBudgetID
            $isBudgetIDMatch = ($item['combinedBudget_RefID'] == $budgetID);
            $isSubBudgetIDMatch = !$subBudgetID || ($item['combniedBudgetSection_RefID'] == $subBudgetID);

            // Filter berdasarkan startDate dan finishDate (opsional)
            $isStartDateMatch = !$startDate || (strtotime($item['date']) >= strtotime($startDate));
            $isFinishDateMatch = !$endDate || (strtotime($item['date']) <= strtotime($endDate));

            return $isBudgetIDMatch && $isSubBudgetIDMatch && $isStartDateMatch && $isFinishDateMatch;
        });

        $compact = [
            'dataHeader' => [
                'budget' => $budgetCode,
                'budget_id' => $budgetID,
                'budget_name' => $budgetName,
                'sub_budget_id' => $subBudgetID,
                'sub_budget' => $subBudget,
                'sub_budget_name' => $subBudgetName,
                'startDate' => $startDate,
                'finishDate' => $endDate,
                'date' => $request->testing
            ],
            'dataDetail' => $filtered->toArray(),
            'total' => $filtered->sum('total'),
        ];

        return $compact;
    }

    public function getCombinedBudgetStockDetail($combinedBudgetRefID, $warehouseRefID, $combinedBudgetSectionRefID)
    {
        $sessionToken = Session::get('SessionLogin');
        $sessionBranch = Session::get('SessionBranch');

        return Helper_APICall::setCallAPIGateway(
            Helper_Environment::getUserSessionID_System(),
            $sessionToken,
            'transaction.read.dataList.budgeting.getCombinedBudgetStockDetail',
            'latest',
            [
                'parameter' => [
                    'combinedBudget_RefID' => (int) $combinedBudgetRefID,
                    'warehouse_RefID' => (int) $warehouseRefID,
                    'branch_RefID' => (int) $sessionBranch,
                    'combinedBudgetSection_RefID' => (int) $combinedBudgetSectionRefID
                ],
                'SQLStatement' => [
                    'pick' => null,
                    'sort' => null,
                    'filter' => null,
                    'paging' => null
                ]
            ]
        );
    }

    public function create($request): mixed
    {
        $token = Session::get('SessionLogin');
        $careerRefID = Session::get('SessionWorkerCareerInternal_RefID');

        $budgetID = $request->input('budget_id');
        $data = json_decode($request->input('data_store'), true);

        return Helper_APICall::setCallAPIGateway(
            Helper_Environment::getUserSessionID_System(),
            $token,
            'transaction.create.project.setBillOfQuantity',
            'latest',
            [
                'entities' => [
                    "documentDateTimeTZ" => date('Y-m-d'),
                    "log_FileUpload_Pointer_RefID" => NULL,
                    "requesterWorkerJobsPosition_RefID" => (int) $careerRefID,
                    "remarks" => NULL,
                    "additionalData" => [
                        "itemList" => [
                            "items" => $data
                        ]
                    ]
                ]
            ]
        );
    }

    public function createTimeline($request): mixed
    {
        $token = Session::get('SessionLogin');
        
        $data = $request->input('data_timeline');

        $response = null;

        foreach ($data as $item) {
            $startDate = Carbon::createFromFormat(
                'd/m/Y',
                $item['startDate'],
                'Asia/Jakarta'
            )->format('Y-m-d 00:00:00+07');

            $endDate = Carbon::createFromFormat(
                'd/m/Y',
                $item['endDate'],
                'Asia/Jakarta'
            )->format('Y-m-d 00:00:00+07');

            $response = Helper_APICall::setCallAPIGateway(
                Helper_Environment::getUserSessionID_System(),
                $token,
                'transaction.create.project.setProjectSchedule',
                'latest',
                [
                    'entities' => [
                        'projectSectionItem_RefID' => (int) $item['projectSectionItemRefID'],
                        'workStructure_RefID' => (int) $item['workStructureRefID'],
                        'planningStartDateTimeTZ' => $startDate,
                        'planningFinishDateTimeTZ' => $endDate,
                        'realizationStartDateTimeTZ' => null,
                        'realizationFinishDateTimeTZ' => null,
                        'remarks' => null
                    ]
                ]
            );
        }

        return $response;
    }

    public function createModify($request): mixed
    {
        $token = Session::get('SessionLogin');
        $careerRefID = Session::get('SessionWorkerCareerInternal_RefID');

        $budgetID = $request->input('budget_id');
        $subBudgetID = $request->input('sub_budget_id');
        $remarks = $request->input('reason_for_modify');
        $fileID = $request->input('modify_budget_attachment');

        $data = json_decode($request->input('modify_budget_data'), true);

        return Helper_APICall::setCallAPIGateway(
            Helper_Environment::getUserSessionID_System(),
            $token,
            'transaction.create.budgeting.setCombinedBudgetModification',
            'latest',
            [
                'entities' => [
                    "documentDateTimeTZ" => date('Y-m-d'),
                    "log_FileUpload_Pointer_RefID" => $fileID ? (int) $fileID : NULL,
                    "requesterWorkerJobsPosition_RefID" => (int) $careerRefID,
                    "JSONData" => Helper_Encode::getJSONEncode(
                        Helper_Environment::getUserSessionID_System(),
                        [
                            'recordID' => (int) $budgetID,
                            'entities' => [
                                'itemList' => [
                                    [
                                        'index' => 1,
                                        'recordID' => (int) $subBudgetID,
                                        'entities' => [
                                            'itemList' => $data
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ),
                    "remarks" => $remarks
                ]
            ]
        );
    }
}