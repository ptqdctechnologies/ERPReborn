<?php

namespace App\Http\Controllers\Document;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Helpers\ZhtHelper\System\FrontEnd\Helper_APICall;
use App\Helpers\ZhtHelper\System\Helper_Environment;
use App\Services\Document\DocumentTypeMapper;
use App\Services\Document\CheckDocumentService;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\Purchase\PurchaseOrderService;
use App\Services\Inventory\DeliveryOrderService;
use App\Services\Process\BusinessTrip\BusinessTripService;
use App\Http\Controllers\ExportExcel\Purchase\ExportReportPurchaseOrderDetail;
use Milon\Barcode\Facades\DNS2DFacade as DNS2D;

class CheckDocumentController extends Controller
{
    protected $checkDocumentService, $purchaseOrderService, $deliveryOrderService, $businessTripService;

    public function __construct(
        BusinessTripService $businessTripService,
        CheckDocumentService $checkDocumentService,
        PurchaseOrderService $purchaseOrderService,
        DeliveryOrderService $deliveryOrderService
    ) {
        $this->businessTripService = $businessTripService;
        $this->checkDocumentService = $checkDocumentService;
        $this->purchaseOrderService = $purchaseOrderService;
        $this->deliveryOrderService = $deliveryOrderService;
    }

    public function index()
    {
        $compact = [
            'var' => 0,
            // 'businessDocument_RefID' => "",
            // 'businessDocumentNumber' => "",
            // 'businessDocumentType_Name' => "",
            'sourceData' => 0,
            'submitter_ID' => 0,
            'statusDocument' => 0,
            'statusHeader' => "Yes",
        ];

        return view('Documents.Transactions.IndexCheckDocument', $compact);
    }

    public function getDetailTransactionNumber($request)
    {
        try {
            $varAPIWebToken = Session::get('SessionLogin');
            $sessionID = Helper_Environment::getUserSessionID_System();
            $documentType = $request['businessDocumentTypeName'] ?? '';
            $referenceId = isset($request['transDetail_RefID']) ? (int) $request['transDetail_RefID'] : null;

            if (!$referenceId || !$documentType) {
                throw new \Exception('Invalid request data.');
            }

            $apiConfig = DocumentTypeMapper::getApiConfig($documentType, $referenceId);

            if (!$apiConfig) {
                throw new \Exception('Unsupported document type.');
            }

            if (
                $documentType === 'Budget Form' ||
                $documentType === 'General Journal Form' ||
                $documentType === 'Journal Form' ||
                $documentType === 'Modify Budget Form' ||
                $documentType === 'Product Form' ||
                $documentType === 'Sales Invoice Form' ||
                $documentType === 'Sallary Allocation Form' ||
                $documentType === 'Supplier Form' ||
                $documentType === 'Stock Opname Form' ||
                $documentType === 'Material Disposal Form' ||
                $documentType === 'Customer Order & Budget Form' ||
                $documentType === 'Tax Recon Form'
            ) {
                // JUST FOR TRIGGER, WHEN API KEY NOT READY
                $responseData = [
                    'metadata' => [
                        'HTTPStatusCode' => 200
                    ],
                    'data' => [
                        [
                            'dummy' => 'Hello World'
                        ],
                    ],
                ];
            } else {
                $responseData = Helper_APICall::setCallAPIGateway(
                    $sessionID,
                    $varAPIWebToken,
                    $apiConfig['key'],
                    'latest',
                    [
                        'parameter' => $apiConfig['parameter'],
                        'SQLStatement' => [
                            'pick' => null,
                            'sort' => null,
                            'filter' => null,
                            'paging' => null
                        ]
                    ],
                    false
                );
            }

            if ($responseData['metadata']['HTTPStatusCode'] !== 200) {
                throw new \Exception('API Error.');
            }

            $dataDetail = $responseData['data']['data'] ?? $responseData['data'] ?? [];
            $businessDocumentRefID = $dataDetail[0]['BusinessDocument_RefID'] ?? $dataDetail[0]['businessDocument_RefID'] ?? $apiConfig['businessDocument_RefID']; // Dummy: $apiConfig['businessDocument_RefID']

            $compact = [
                'dataDetail' => $dataDetail,
                'businessDocumentRefID' => $businessDocumentRefID,
            ];

            return $compact;
        } catch (\Throwable $th) {
            Log::error("Error at getDetailTransactionNumber: " . $th->getMessage());

            $compact = [
                'dataDetail' => [],
                'businessDocumentRefID' => 0,
            ];

            return $compact;
        }
    }

    public function getWorkflowHistory($businessDocumentRefID)
    {
        try {
            $varAPIWebToken = Session::get('SessionLogin');
            $sessionID = Helper_Environment::getUserSessionID_System();

            $responseData = Helper_APICall::setCallAPIGateway(
                $sessionID,
                $varAPIWebToken,
                'userAction.documentWorkFlow.approvalStage.getApprovementHistoryList',
                'latest',
                [
                    'parameter' => ['businessDocument_RefID' => (int) $businessDocumentRefID]
                ],
                false
            );

            if ($responseData['metadata']['HTTPStatusCode'] !== 200) {
                return redirect()->back()->with('NotFound', value: 'Workflow History API Error.');
            }

            return $responseData['data'];
        } catch (\Throwable $th) {
            Log::error("Error at getWorkflowHistory: " . $th->getMessage());

            return [];
        }
    }

    private function determineApproverStatus($workflowHistory, $sourceData)
    {
        if ($sourceData === 0) {
            return 'NO';
        }

        $sessionWorkerId = Session::get('SessionWorkerCareerInternal_RefID');

        $ungroupedItems = $workflowHistory['data']['document']['content']['itemList']['ungrouped'] ?? [];

        if (empty($ungroupedItems)) {
            return 'NO';
        }

        $submitterId = $ungroupedItems[0]['entities']['currentApproval']['approverEntity_RefID'] ?? 0;

        $lastItem = end($ungroupedItems);
        $nextApproverId = $lastItem['entities']['nextDefaultApproval']['approverEntity_RefID'] ?? 0;

        if ($sessionWorkerId === $submitterId) {
            return 'RESUBMIT';
        }

        if ($nextApproverId) {
            return 'YES';
        }

        return 'NO';
    }

    private function determineDocumentStatus(array $workflowHistory): int
    {
        $ungrouped = $workflowHistory['data']['document']['content']['itemList']['ungrouped'] ?? [];

        if (empty($ungrouped)) {
            return 2;
        }

        $lastItem = end($ungrouped);

        $nextApproverId = $lastItem['entities']['nextDefaultApproval']['approverEntity_RefID'] ?? 0;

        return $nextApproverId === 0 ? 1 : 0;
    }

    public function ShowDocument(Request $request)
    {
        try {
            $varAPIWebToken = Session::get('SessionLogin');
            $businessDocumentNumber = $request->input('businessDocumentNumber');
            $businessDocumentTypeName = $request->input('businessDocumentType_Name');
            $transDetail_RefID = $request->input('businessDocument_RefID');
            $sourceData = 0;

            // dd($businessDocumentNumber, $businessDocumentTypeName, $transDetail_RefID, $sourceData);

            if (!$businessDocumentNumber || !$businessDocumentTypeName || !$transDetail_RefID) {
                throw new \Exception('Failed to find Document Number.');
            }

            $collection = $this->getDetailTransactionNumber([
                'businessDocumentTypeName' => $businessDocumentTypeName,
                'transDetail_RefID' => $transDetail_RefID
            ]);

            if (count($collection['dataDetail']) === 0) {
                throw new \Exception('Failed to fetch Detail Document Number.');
            }

            $workflowHistory = $this->getWorkflowHistory($collection['businessDocumentRefID']);

            if (count($workflowHistory['data']['document']['content']['itemList']['ungrouped']) === 0) {
                throw new \Exception('Failed to fetch Workflow History.');
            }

            $approverStatus = $this->determineApproverStatus($workflowHistory, $sourceData);

            $documentStatus = $this->determineDocumentStatus($workflowHistory);

            $formatData = DocumentTypeMapper::formatData($businessDocumentTypeName, $collection['dataDetail'][0]);

            $compactTransactionHistory = [];
            if (isset($formatData['dataHeader']['dateUpdate']) && $formatData['dataHeader']['dateUpdate'] ?? isset($formatData['dataHeader']['DateUpdate']) && $formatData['dataHeader']['DateUpdate']) {
                $responseGetTransactionHistory = $this->checkDocumentService->getTransactionHistory($transDetail_RefID);

                if ($responseGetTransactionHistory['metadata']['HTTPStatusCode'] !== 200) {
                    throw new \Exception('Failed to fetch Transaction History.');
                }

                $urlGetTransactionHistory = DocumentTypeMapper::getHistoryPage($businessDocumentTypeName);

                // dd($urlGetTransactionHistory);

                if (!$urlGetTransactionHistory) {
                    throw new \Exception('Failed to find Transaction History Page.');
                }

                $collectionGetTransactionHistory = collect($responseGetTransactionHistory['data']['data'])->sort();

                $dataHeaderGetTransactionHistory = $collectionGetTransactionHistory->where('type', 'Header')->values()->all();

                $dataDetailGetTransactionHistory = $collectionGetTransactionHistory->where('type', 'Detail')
                    ->groupBy(fn($item) => $item['content']['sys_PID'])
                    ->values()
                    ->all();

                $compactTransactionHistory = [
                    'dataHeaderTransactionHistory' => $dataHeaderGetTransactionHistory,
                    'dataDetailGetTransactionHistory' => $dataDetailGetTransactionHistory
                ];
            }

            $compact = [
                'varAPIWebToken' => $varAPIWebToken,
                'sourceData' => $sourceData,
                'var' => 1,
                'transactionForm' => $businessDocumentTypeName,
                'transactionNumber' => $businessDocumentNumber,
                'transactionDetail_RefID' => $transDetail_RefID,
                'dataWorkFlows' => $workflowHistory['data']['document']['content'],
                'statusDocument' => $documentStatus,
                'approverStatus' => $approverStatus,
                'page' => 'Document Tracking',
                'dataDetails' => $collection['dataDetail'],
            ] + $formatData + $compactTransactionHistory;

            // dump($compact);

            return view('Documents.Transactions.IndexCheckDocument', $compact);
        } catch (\Throwable $th) {
            Log::error("Error at ShowDocument: " . $th->getMessage());

            return redirect()->route('CheckDocument.index')->with('NotFound', 'Data Not Found');
        }
    }

    public function ShowDocumentByID(Request $request)
    {
        try {
            $varAPIWebToken = $request->session()->get('SessionLogin');
            $varWorkerCareerInternal = $request->session()->get('SessionWorkerCareerInternal_RefID');
            $transDetail_RefID = $request->input('formDocumentNumber_RefID');
            $businessDocumentTypeName = $request->input('businessDocumentTypeName');
            $businessDocument_RefID = $request->input('businessDocument_RefID');
            $sourceData = "NO";

            if (!$transDetail_RefID || !$businessDocumentTypeName || !$businessDocument_RefID) {
                return redirect()->back()->with('error', 'Data Not Found');
            }

            $collection = $this->getDetailTransactionNumber([
                'businessDocumentTypeName' => $businessDocumentTypeName,
                'transDetail_RefID' => $transDetail_RefID,
            ]);

            if (count($collection['dataDetail']) === 0) {
                return redirect()->back()->with('error', 'Data Not Found');
            }

            $workflowHistory = $this->getWorkflowHistory($collection['businessDocumentRefID']);

            if (count($workflowHistory['data']['document']['content']['itemList']['ungrouped']) === 0) {
                return redirect()->back()->with('error', 'Data Not Found');
            }

            $approverStatus = $this->determineApproverStatus($workflowHistory, $sourceData);
            $documentStatus = $this->determineDocumentStatus($workflowHistory);

            $formatData = DocumentTypeMapper::formatData($businessDocumentTypeName, $collection['dataDetail'][0]);

            $compactTransactionHistory = [];
            if (isset($formatData['dataHeader']['dateUpdate']) && $formatData['dataHeader']['dateUpdate']) {
                $responseGetTransactionHistory = $this->checkDocumentService->getTransactionHistory($transDetail_RefID);

                if ($responseGetTransactionHistory['metadata']['HTTPStatusCode'] !== 200) {
                    return redirect()->back()->with('error', 'Data Not Found');
                }

                $urlGetTransactionHistory = DocumentTypeMapper::getHistoryPage($businessDocumentTypeName);

                if (!$urlGetTransactionHistory) {
                    return redirect()->back()->with('NotFound', 'Page Not Found');
                }

                $collectionGetTransactionHistory = collect($responseGetTransactionHistory['data']['data'])->sort();

                $dataHeaderGetTransactionHistory = $collectionGetTransactionHistory->where('type', 'Header')->values()->all();

                $dataDetailGetTransactionHistory = $collectionGetTransactionHistory->where('type', 'Detail')
                    ->groupBy(fn($item) => $item['content']['sys_PID'])
                    ->values()
                    ->all();

                $compactTransactionHistory = [
                    'dataHeaderTransactionHistory' => $dataHeaderGetTransactionHistory,
                    'dataDetailGetTransactionHistory' => $dataDetailGetTransactionHistory
                ];
            }

            $compact = [
                'varAPIWebToken' => $varAPIWebToken,
                'varWorkerCareerInternal' => $varWorkerCareerInternal,
                'var' => 1,
                'dataDetails' => $collection['dataDetail'],
                'dataWorkFlows' => $workflowHistory['data']['document']['content'],
                'transactionDetail_RefID' => $transDetail_RefID,
                'statusApprover' => $approverStatus,
                'statusDocument' => $documentStatus,
                'transactionForm' => $businessDocumentTypeName,
                'page' => 'My Document'
            ] + $formatData + $compactTransactionHistory;

            return view('Documents.Transactions.IndexCheckDetailDocument', $compact);
        } catch (\Throwable $th) {
            Log::error("Error at ShowDocumentByID: " . $th->getMessage());
            return redirect()->back()->with('NotFound', 'Process Error');
        }
    }

    public function ShowDocumentListData(Request $request)
    {
        $DocumentTypeID = $request->input('DocumentTypeID');
        $DocumentTypeName = $request->input('DocumentTypeName');

        switch ($DocumentTypeName) {
            case "Budget Form":
                $varData = [
                    'metadata' => [
                        'HTTPStatusCode' => 200
                    ],
                    'data' => [
                        'data' => [
                            'header' => [
                                'dataCount' => 1000,
                                'pagination' => [
                                    'pageSize' => 10,
                                    'pageCount' => 80,
                                    'pageShow' => 1
                                ]
                            ],
                            'content' => [
                                'itemList' => [
                                    [
                                        'sys_ID' => 12345678,
                                        'sys_Text' => 'BDT/QDC/2025/000001',
                                        'additionalData' => [
                                            'combinedBudgetCode' => 'Q000196',
                                            'combinedBudgetSectionCode' => '235'
                                        ]
                                    ],
                                    [
                                        'sys_ID' => 23456781,
                                        'sys_Text' => 'BDT/QDC/2025/000002',
                                        'additionalData' => [
                                            'combinedBudgetCode' => 'Q000196',
                                            'combinedBudgetSectionCode' => '235'
                                        ]
                                    ],
                                ]
                            ]
                        ]
                    ]
                ];
                break;
            case "Customer Order & Budget Form":
                $varData = [
                    'metadata' => [
                        'HTTPStatusCode' => 200
                    ],
                    'data' => [
                        'data' => [
                            'header' => [
                                'dataCount' => 1000,
                                'pagination' => [
                                    'pageSize' => 10,
                                    'pageCount' => 80,
                                    'pageShow' => 1
                                ]
                            ],
                            'content' => [
                                'itemList' => [
                                    [
                                        'sys_ID' => 12345678,
                                        'sys_Text' => 'CBF/QDC/2026/000001',
                                        'additionalData' => [
                                            'combinedBudgetCode' => 'Q000196',
                                            'combinedBudgetSectionCode' => '235'
                                        ]
                                    ],
                                    [
                                        'sys_ID' => 23456781,
                                        'sys_Text' => 'CBF/QDC/2026/000002',
                                        'additionalData' => [
                                            'combinedBudgetCode' => 'Q000196',
                                            'combinedBudgetSectionCode' => '235'
                                        ]
                                    ],
                                ]
                            ]
                        ]
                    ]
                ];
                break;
            // case "General Journal Form":
            //     $varData = [
            //         'data' => [
            //             'data' => [
            //                 [
            //                     'sys_ID' => 12345678,
            //                     'sys_Text' => 'GL/QDC/2025/000001',
            //                     'combinedBudgetCode' => 'Q000196',
            //                     'combinedBudgetSectionCode' => 'Q000062 ► 235'
            //                 ],
            //                 [
            //                     'sys_ID' => 23456781,
            //                     'sys_Text' => 'GL/QDC/2025/000002',
            //                     'combinedBudgetCode' => 'Q000196',
            //                     'combinedBudgetSectionCode' => 'Q000062 ► 235'
            //                 ],
            //             ]
            //         ]
            //     ];
            //     break;
            // case "Journal Form":
            //     $varData = [
            //         'data' => [
            //             'data' => [
            //                 [
            //                     'sys_ID' => 12345678,
            //                     'sys_Text' => 'CNB/QDC/2025/000001',
            //                     'combinedBudgetCode' => 'Q000196',
            //                     'combinedBudgetSectionCode' => 'Q000062 ► 235'
            //                 ],
            //                 [
            //                     'sys_ID' => 23456781,
            //                     'sys_Text' => 'CNB/QDC/2025/000002',
            //                     'combinedBudgetCode' => 'Q000196',
            //                     'combinedBudgetSectionCode' => 'Q000062 ► 235'
            //                 ],
            //             ]
            //         ]
            //     ];
            //     break;
            // case "Loan Form":
            //     $varData = [
            //         'data' => [
            //             'data' => [
            //                 [
            //                     'sys_ID' => 12345678,
            //                     'sys_Text' => 'LN/QDC/2025/000001',
            //                     'combinedBudgetCode' => 'Q000196',
            //                     'combinedBudgetSectionCode' => 'Q000062 ► 235'
            //                 ],
            //                 [
            //                     'sys_ID' => 23456781,
            //                     'sys_Text' => 'LN/QDC/2025/000002',
            //                     'combinedBudgetCode' => 'Q000196',
            //                     'combinedBudgetSectionCode' => 'Q000062 ► 235'
            //                 ],
            //             ]
            //         ]
            //     ];
            //     break;
            // case "Loan Settlement Form":
            //     $varData = [
            //         'data' => [
            //             'data' => [
            //                 [
            //                     'sys_ID' => 12345678,
            //                     'sys_Text' => 'LNS/QDC/2025/000001',
            //                     'combinedBudgetCode' => 'Q000196',
            //                     'combinedBudgetSectionCode' => 'Q000062 ► 235'
            //                 ],
            //                 [
            //                     'sys_ID' => 23456781,
            //                     'sys_Text' => 'LNS/QDC/2025/000002',
            //                     'combinedBudgetCode' => 'Q000196',
            //                     'combinedBudgetSectionCode' => 'Q000062 ► 235'
            //                 ],
            //             ]
            //         ]
            //     ];
            //     break;
            // case "Modify Budget Form":
            //     $varData = [
            //         'data' => [
            //             'data' => [
            //                 [
            //                     'sys_ID' => 12345678,
            //                     'sys_Text' => 'MOB/QDC/2025/000001',
            //                     'combinedBudgetCode' => 'Q000196',
            //                     'combinedBudgetSectionCode' => 'Q000062 ► 235'
            //                 ],
            //                 [
            //                     'sys_ID' => 23456781,
            //                     'sys_Text' => 'MOB/QDC/2025/000002',
            //                     'combinedBudgetCode' => 'Q000196',
            //                     'combinedBudgetSectionCode' => 'Q000062 ► 235'
            //                 ],
            //             ]
            //         ]
            //     ];
            //     break;
            // case "Person Business Trip Settlement Form":
            //     $varData = [
            //         'data' => [
            //             'data' => [
            //                 [
            //                     'sys_ID' => 12345678,
            //                     'sys_Text' => 'BTStl/QDC/2025/000001',
            //                     'combinedBudgetCode' => 'Q000196',
            //                     'combinedBudgetSectionCode' => 'Q000062 ► 235'
            //                 ],
            //                 [
            //                     'sys_ID' => 23456781,
            //                     'sys_Text' => 'BTStl/QDC/2025/000002',
            //                     'combinedBudgetCode' => 'Q000196',
            //                     'combinedBudgetSectionCode' => 'Q000062 ► 235'
            //                 ],
            //             ]
            //         ]
            //     ];
            //     break;
            // case "Product Form":
            //     $varData = [
            //         'data' => [
            //             'data' => [
            //                 [
            //                     'sys_ID' => 12345678,
            //                     'sys_Text' => 'PRD/QDC/2025/000001',
            //                     'combinedBudgetCode' => '-',
            //                     'combinedBudgetSectionCode' => '-'
            //                 ],
            //                 [
            //                     'sys_ID' => 23456781,
            //                     'sys_Text' => 'PRD/QDC/2025/000002',
            //                     'combinedBudgetCode' => '-',
            //                     'combinedBudgetSectionCode' => '-'
            //                 ],
            //             ]
            //         ]
            //     ];
            //     break;
            case "Sallary Allocation Form":
                $varData = [
                    'data' => [
                        'data' => [
                            [
                                'sys_ID' => 12345678,
                                'sys_Text' => 'SA/QDC/2025/000001',
                                'combinedBudgetCode' => 'Q000196',
                                'combinedBudgetSectionCode' => 'Q000062 ► 235'
                            ],
                            [
                                'sys_ID' => 23456781,
                                'sys_Text' => 'SA/QDC/2025/000002',
                                'combinedBudgetCode' => 'Q000196',
                                'combinedBudgetSectionCode' => 'Q000062 ► 235'
                            ],
                        ]
                    ]
                ];
                break;
            case "Sales Invoice Form":
                $varData = [
                    'data' => [
                        'data' => [
                            [
                                'sys_ID' => 73810928,
                                'sys_Text' => 'Inv/QDC/2025/000001',
                                'combinedBudgetCode' => 'Q000196',
                                'combinedBudgetSectionCode' => 'Q000062 ► 235'
                            ],
                            [
                                'sys_ID' => 90381924,
                                'sys_Text' => 'Inv/QDC/2025/000002',
                                'combinedBudgetCode' => 'Q000196',
                                'combinedBudgetSectionCode' => 'Q000062 ► 235'
                            ],
                        ]
                    ]
                ];
                break;
            case "Supplier Form":
                $varData = [
                    'data' => [
                        'data' => [
                            [
                                'sys_ID' => 12345678,
                                'sys_Text' => 'VNDR/QDC/2025/000001',
                                'combinedBudgetCode' => '-',
                                'combinedBudgetSectionCode' => '-'
                            ],
                            [
                                'sys_ID' => 23456781,
                                'sys_Text' => 'VNDR/QDC/2025/000002',
                                'combinedBudgetCode' => '-',
                                'combinedBudgetSectionCode' => '-'
                            ],
                        ]
                    ]
                ];
                break;
            case "Tax Recon Form":
                $varData = [
                    'data' => [
                        'data' => [
                            [
                                'sys_ID' => 73810928,
                                'sys_Text' => 'TXR/QDC/2025/000001',
                                'combinedBudgetCode' => 'Q000196',
                                'combinedBudgetSectionCode' => 'Q000062 ► 235'
                            ],
                            [
                                'sys_ID' => 90381924,
                                'sys_Text' => 'TXR/QDC/2025/000002',
                                'combinedBudgetCode' => 'Q000196',
                                'combinedBudgetSectionCode' => 'Q000062 ► 235'
                            ],
                        ]
                    ]
                ];
                break;
            case "Stock Opname Form":
                $varData = [
                    'metadata' => [
                        'HTTPStatusCode' => 200
                    ],
                    'data' => [
                        'data' => [
                            [
                                'sys_ID' => 73810928,
                                'sys_Text' => 'SC/QDC/2025/000001',
                                'combinedBudgetCode' => 'Q000196',
                                'combinedBudgetSectionCode' => 'Q000062 ► 235'
                            ],
                            [
                                'sys_ID' => 90381924,
                                'sys_Text' => 'SC/QDC/2025/000002',
                                'combinedBudgetCode' => 'Q000196',
                                'combinedBudgetSectionCode' => 'Q000062 ► 235'
                            ],
                        ]
                    ]
                ];
                break;
            case "Material Disposal Form":
                $varData = [
                    'metadata' => [
                        'HTTPStatusCode' => 200
                    ],
                    'data' => [
                        'data' => [
                            [
                                'sys_ID' => 73810928,
                                'sys_Text' => 'MRED/QDC/2025/000001',
                                'combinedBudgetCode' => 'Q000196',
                                'combinedBudgetSectionCode' => 'Q000062 ► 235'
                            ],
                            [
                                'sys_ID' => 90381924,
                                'sys_Text' => 'MRED/QDC/2025/000002',
                                'combinedBudgetCode' => 'Q000196',
                                'combinedBudgetSectionCode' => 'Q000062 ► 235'
                            ],
                        ]
                    ]
                ];
                break;
            default:
                $start = $request->input('start', 0);
                $length = $request->input('length', 10);
                $offset = floor($start / $length) + 1;
                $limit = $length;

                $searchValue = $request->input('search.value');

                $token = Session::get('SessionLogin');
                $varData = Helper_APICall::setCallAPIGateway(
                    Helper_Environment::getUserSessionID_System(),
                    $token,
                    'report.form.dataPickList.master.getCombinedBusinessDocumentForm',
                    'latest',
                    [
                        'parameter' => [
                            'businessDocumentType_RefID' => (int) $DocumentTypeID,
                            'pagination' => [
                                'pageSize' => (int) $limit,
                                'pageShow' => (int) $offset
                            ],
                            'dataFilter' => [
                                'businessDocumentNumber' => $searchValue,
                                'documentDateStart' => NULL,
                                'documentDateFinish' => NULL,
                                'requesterName' => NULL,
                                'combinedBudget' => NULL,
                                'combinedBudgetSection' => NULL
                            ]
                        ]
                    ]
                );
                break;
        }

        if ($varData['metadata']['HTTPStatusCode'] !== 200) {
            return response()->json([
                'draw' => intval($request->input('draw')),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => []
            ]);
        }

        $documentData = $varData['data']['data'];

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => isset($documentData['document']) ? $documentData['document']['header']['dataCount'] : $documentData['header']['dataCount'],
            'recordsFiltered' => isset($documentData['document']) ? $documentData['document']['header']['dataCount'] : $documentData['header']['dataCount'],
            'data' => isset($documentData['document']) ? $documentData['document']['content']['itemList']['ungrouped'] : $documentData['content']['itemList'],
            "DocumentTypeName" => $DocumentTypeName
        ]);
    }

    public function LogTransaction(Request $request)
    {
        try {
            $id = $request->input('id');
            $docNum = $request->input('docNum');
            $docName = $request->input('docName');
            $page = $request->input('page');

            // dd($id, $docNum, $docName, $page);

            $response = $this->checkDocumentService->getTransactionHistory($id);

            if ($response['metadata']['HTTPStatusCode'] !== 200) {
                return response()->json($response);
            }

            $url = DocumentTypeMapper::getHistoryPage($docName);

            if (!$url) {
                return redirect()->back()->with('NotFound', 'Page Not Found');
            }

            $collection = collect($response['data']['data'])->sort();

            $dataHeader = $collection->where('type', 'Header')->values()->all();

            $dataDetail = $collection->where('type', 'Detail')
                ->groupBy(fn($item) => $item['content']['sys_PID'])
                ->values()
                ->all();

            $urlPage = $page == "Document Tracking" ? "CheckDocument.ShowDocument" : "CheckDocument.ShowDocumentByID";

            $compact = [
                'data' => $response['data'],
                'documentNumber' => $docNum,
                'documentName' => $docName,
                'dataHeader' => $dataHeader,
                'dataDetail' => $dataDetail,
                'urlPage' => $urlPage
            ];

            // dump($compact);

            return view($url, $compact);
        } catch (\Throwable $th) {
            Log::error("LogTransaction Function Error: " . $th->getMessage());
            return redirect()->back()->with('NotFound', 'Process Error');
        }
    }

    public function export(Request $request)
    {
        try {
            $start = microtime(true);
            ini_set('memory_limit', '512M');
            set_time_limit(180);

            $printType = $request->print_type;
            $transactionRefID = $request->transaction_RefID;
            $transactionType = $request->transactionType;
            $picSourcing = $request->picSourcing;
            $picDestination = json_decode($request->picDestination, true);


            if ($transactionType === "DELIVERY ORDER") {
                $response = $this->deliveryOrderService->getDetail($transactionRefID);
            } else {
                $response = $this->purchaseOrderService->getDetail($transactionRefID);
            }

            if ($response['metadata']['HTTPStatusCode'] !== 200) {
                return response()->json($response);
            }

            $dataDetail = $response['data']['data'] ?? $response['data'];

            // dd($dataDetail);

            $arrData = [];
            if ($transactionType === "DELIVERY ORDER") {
                $arrData = [
                    'viewPDF' => 'Inventory.DeliveryOrder.Reports.ReportDODetail_pdf',
                    'filenamePDF' => 'Delivery Order.pdf',
                ];

                if ($printType == "PDF") {
                    $pdfStart = microtime(true);
                    $pdf = PDF::loadView($arrData['viewPDF'], [
                        'dataReport' => $dataDetail
                    ])->setPaper('a4', 'portrait');
                    $pdf->output();
                    $dom_pdf = $pdf->getDomPDF();

                    $canvas = $dom_pdf->get_canvas();
                    $width = $canvas->get_width();
                    $height = $canvas->get_height();
                    $canvas->page_text($width - 88, $height - 35, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));
                    $canvas->page_text(34, $height - 35, "Print by " . $request->session()->get("SessionLoginName"), null, 10, array(0, 0, 0));

                    $renderTime = microtime(true) - $pdfStart;
                    $totalTime = microtime(true) - $start;
                    Log::info("PDF Export [CheckDocument - DO] - rows: " . count($dataDetail) . ", render: " . round($renderTime, 4) . "s, total: " . round($totalTime, 4) . "s");

                    return $pdf->download($arrData['filenamePDF']);
                } else {
                    if ($transactionType === "PURCHASE ORDER") {
                        return Excel::download(new ExportReportPurchaseOrderDetail($dataDetail), 'Purchase Order.xlsx');
                    }
                }
            } else {
                $arrData = [
                    'viewPDF' => 'Purchase.PurchaseOrder.Reports.ReportPurchaseOrderDetail_pdf',
                    'filenamePDF' => 'Purchase Order.pdf',
                ];

                if ($printType == "PDF") {
                    $pdfStart = microtime(true);
                    $pdf = PDF::loadView($arrData['viewPDF'], [
                        'dataReport' => $dataDetail,
                        'picSourcing' => $picSourcing,
                        'picDestination' => $picDestination
                    ])->setPaper('a4', 'portrait');
                    $pdf->output();
                    $dom_pdf = $pdf->getDomPDF();

                    $canvas = $dom_pdf->get_canvas();
                    $width = $canvas->get_width();
                    $height = $canvas->get_height();
                    $canvas->page_text($width - 88, $height - 35, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));
                    $canvas->page_text(34, $height - 35, "Print by " . $request->session()->get("SessionLoginName"), null, 10, array(0, 0, 0));

                    $renderTime = microtime(true) - $pdfStart;
                    $totalTime = microtime(true) - $start;
                    Log::info("PDF Export [CheckDocument - PO] - rows: " . count($dataDetail) . ", render: " . round($renderTime, 4) . "s, total: " . round($totalTime, 4) . "s");

                    return $pdf->stream($arrData['filenamePDF']);
                } else {
                    if ($transactionType === "PURCHASE ORDER") {
                        return Excel::download(new ExportReportPurchaseOrderDetail($dataDetail), 'Purchase Order.xlsx');
                    }
                }
            }
        } catch (\Throwable $th) {
            Log::error("Export Check Document Function Error: " . $th->getMessage());
            return redirect()->back()->with('NotFound', 'Process Error');
        }
    }
}