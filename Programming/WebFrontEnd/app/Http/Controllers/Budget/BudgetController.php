<?php

namespace App\Http\Controllers\Budget;

use App\Http\Controllers\ExportExcel\Budget\ExportReportModifyBudgetDetail;
use App\Http\Controllers\ExportExcel\Budget\ExportReportModifyBudgetSummary;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Helpers\ZhtHelper\System\FrontEnd\Helper_APICall;
use App\Helpers\ZhtHelper\System\Helper_Environment;
use App\Services\Budget\BudgetService;
use App\Imports\BudgetImport;

class BudgetController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $budgetService;
    public function __construct(BudgetService $budgetService)
    {
        $this->budgetService = $budgetService;
    }

    // +--------------------------------------------------------------------------------------------------------------------------+
    // |                                        BUDGET - TRANSACTIONS                                                             |
    // +--------------------------------------------------------------------------------------------------------------------------+

    public function Download()
    {
        $file = public_path('files/template-budget.xlsx');

        return response()->download($file);
    }

    public function Import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls'
        ]);

        $import = new BudgetImport;
        $data = Excel::toCollection($import, $request->file('excel_file'));

        $rows = $data[0];

        return response()->json([
            'status' => true,
            'rows' => $rows,
        ]);
    }

    public function index(Request $request)
    {
        return view('Budget.Budget.Transactions.index');
    }

    public function create()
    {
        $token = Session::get('SessionLogin');
        $documentTypeRefID = $this->GetBusinessDocumentsTypeFromRedis('Budget Form');

        $compact = [
            'token' => $token,
            'documentTypeRefID' => $documentTypeRefID
        ];

        return view('Budget.Budget.Transactions.create', $compact);
    }

    public function store(Request $request)
    {
        try {
            $response = $this->budgetService->create($request);

            if ($response['metadata']['HTTPStatusCode'] !== 200) {
                throw new \Exception('Failed to fetch Create Budget => ' . $response['data']['message']);
            }

            $responseTimeline = $this->budgetService->createTimeline($request);

            if ($responseTimeline['metadata']['HTTPStatusCode'] !== 200) {
                throw new \Exception('Failed to fetch Create Timeline Budget => ' . $responseTimeline['data']['message']);
            }

            $compact = [
                "documentNumber" => $response['data']['businessDocument']['documentNumber'],
                "status" => $responseTimeline['metadata']['HTTPStatusCode'] // $responseWorkflow['metadata']['HTTPStatusCode'],
            ];

            return response()->json($compact);
        } catch (\Throwable $th) {
            Log::error("Store Budget Function Error: " . $th->getMessage());

            return response()->json(["status" => 500]);
        }
    }

    public function show($id)
    {
    }

    public function edit(Request $request, $id)
    {

    }

    public function update(Request $request, $id)
    {
    }

    public function destroy(Request $request, $id)
    {
    }

    public function RevisionBudget(Request $request)
    {
        try {
            $varAPIWebToken = Session::get('SessionLogin');
            $loanRefID = $request->input('modal_budget_id');
            $documentTypeRefID = $this->GetBusinessDocumentsTypeFromRedis('Budget Revision Form');

            $compact = [
                'varAPIWebToken' => $varAPIWebToken,
                'documentTypeRefID' => $documentTypeRefID,
            ];

            return view('Budget.Budget.Transactions.RevisionBudget', $compact);
        } catch (\Throwable $th) {
            Log::error("Revision Budget Function Error: " . $th->getMessage());

            return redirect()->route('Budget.index', ['var' => 1])->with('NotFound', 'Process Error');
        }
    }

    public function ModifyBudget(Request $request)
    {
        $var = $request->query('var', 0);
        $varAPIWebToken = Session::get('SessionLogin');

        return view('Budget.Budget.Transactions.CreateModifyBudget', [
            'var' => $var,
            'varAPIWebToken' => $varAPIWebToken
        ]);
    }

    // +--------------------------------------------------------------------------------------------------------------------------+
    // |                                        MODIFY BUDGET - TRANSACTIONS                                                      |
    // +--------------------------------------------------------------------------------------------------------------------------+

    public function indexModify(Request $request)
    {
        return view('Budget.Modify.Transactions.index');
    }

    public function createModify()
    {
        $token = Session::get('SessionLogin');
        $documentTypeRefID = $this->GetBusinessDocumentsTypeFromRedis('Advance Form');

        $compact = [
            'token' => $token,
            'documentTypeRefID' => $documentTypeRefID
        ];

        return view('Budget.Modify.Transactions.create', $compact);
    }

    public function storeModify(Request $request)
    {
        try {
            $response = $this->budgetService->createModify($request);

            if ($response['metadata']['HTTPStatusCode'] !== 200) {
                throw new \Exception('Failed to fetch Create Modify Budget => ' . $response['data']['message']);
            }

            // $workflowPathID = $request->input('workflow_path_id');
            // $workflowComment = $request->input('workflow_comment');

            // $responseWorkflow = $this->workflowService->submit(
            //     $response['data']['businessDocument']['businessDocument_RefID'],
            //     $workflowPathID,
            //     $workflowComment,
            //     null
            // );

            // if ($responseWorkflow['metadata']['HTTPStatusCode'] !== 200) {
            //     throw new \Exception('Failed to fetch Submit Workflow Create Advance Request => ' . $responseWorkflow['data']['message']);
            // }

            $compact = [
                // "documentNumber" => $response['data']['businessDocument']['documentNumber'],
                "status" => $response['metadata']['HTTPStatusCode'],
            ];

            return response()->json($compact);
        } catch (\Throwable $th) {
            Log::error("Store Modify Budget Function Error: " . $th->getMessage());

            return response()->json(["status" => 500]);
        }
    }

    public function previewModify(Request $request)
    {
        $token = Session::get('SessionLogin');

        $currencySymbol = $request->input('currency_code');
        $additionalData = $request->input('additionalData');
        $exchangeRate = number_format((float) str_replace(",", "", $request->input('exchange_rate')), 2, '.', '');
        $valueCO = str_replace(",", "", ($request->input('customer_order_value') || 0));

        $totalModifyFooter = $request->input('total_modify_footer');
        $totalPriceFooter = $request->input('total_price_footer');
        $totalAmountFooter = $request->input('total_amount_footer');

        // SECTION ONE
        $addSubtSectionOneCO = 0;
        $addSubtSectionOneFC = 0; // FC -> FOREIGN CURRENCY

        // SECTION TWO
        $addSubtSectionTwoCO = 0;
        $addSubtSectionTwoFC = 0; // FC -> FOREIGN CURRENCY

        if ($currencySymbol != "IDR") {
            if ($valueCO) {
                $addSubtSectionOneCO = $valueCO * $exchangeRate;
                $addSubtSectionOneFC = $valueCO;

                $addSubtSectionTwoCO = $exchangeRate * $totalAmountFooter;
                $addSubtSectionTwoFC = $totalAmountFooter;
            }
        } else {
            if ($valueCO) {
                $addSubtSectionOneCO = $valueCO;

                $addSubtSectionTwoCO = $valueCO;
            }
        }

        // dump($valueCO * $totalAmountFooter);

        // SECTION ONE
        $originDummyCO = 465000000;
        $originDummyFC = 0;
        $totalCurrentCO = $originDummyCO + $addSubtSectionOneCO;
        $totalCurrentFC = $originDummyFC + $addSubtSectionOneFC;

        // SECTION TWO
        $originDummyAddSubt = 376712000;
        $originDummyAddSubtFC = 0;
        $totalCurrentAddSubt = $originDummyAddSubt + $addSubtSectionTwoCO;
        $totalCurrentAddSubtFC = $originDummyAddSubtFC + $addSubtSectionTwoFC;

        // SECTION FOUR
        $tempData = $originDummyCO - $originDummyAddSubt;
        $originDummyGrossMargin = $tempData / ($originDummyCO + $originDummyFC);
        $previousDummyGrossMargin = $tempData / ($originDummyCO + $originDummyFC);
        $totalCurrentGrossMargin = $tempData / ($totalCurrentCO + $totalCurrentFC);

        $compact = [
            'token' => $token,
            'exchangeRate' => $exchangeRate,
            'totalModifyFooter' => $totalModifyFooter,
            'totalPriceFooter' => $totalPriceFooter,
            'totalAmountFooter' => $totalAmountFooter,
            'modifyBudgetListData' => $additionalData,
            'dataTable' => [
                'sectionOne' => [
                    'firstRow' => [
                        'description' => 'Customer Order (CO)',
                        'valuta' => 'IDR',
                        'origin' => $originDummyCO,
                        'previous' => $originDummyCO,
                        'addSubt' => $addSubtSectionOneCO,
                        'totalCurrent' => $totalCurrentCO,
                    ],
                    'secondRow' => [
                        'description' => '',
                        'valuta' => 'Foreign Currency',
                        'origin' => $originDummyFC,
                        'previous' => $originDummyFC,
                        'addSubt' => $addSubtSectionOneFC,
                        'totalCurrent' => $totalCurrentFC,
                    ],
                    'thirdRow' => [
                        'description' => 'Total Equivalent',
                        'valuta' => 'IDR',
                        'origin' => $originDummyCO,
                        'previous' => $originDummyCO,
                        'addSubt' => $addSubtSectionOneCO,
                        'totalCurrent' => $totalCurrentCO,
                    ],
                ],
                'sectionTwo' => [
                    'firstRow' => [
                        'description' => 'Add(Subt) Cost',
                        'valuta' => 'IDR',
                        'origin' => $originDummyAddSubt,
                        'previous' => $originDummyAddSubt,
                        'addSubt' => $addSubtSectionTwoCO,
                        'totalCurrent' => $totalCurrentAddSubt,
                    ],
                    'secondRow' => [
                        'description' => '',
                        'valuta' => 'Foreign Currency',
                        'origin' => $originDummyAddSubtFC,
                        'previous' => $originDummyAddSubtFC,
                        'addSubt' => $addSubtSectionTwoFC,
                        'totalCurrent' => $totalCurrentAddSubtFC,
                    ],
                    'thirdRow' => [
                        'description' => 'Total Equivalent',
                        'valuta' => 'IDR',
                        'origin' => $originDummyAddSubt,
                        'previous' => $originDummyAddSubt,
                        'addSubt' => $addSubtSectionTwoCO,
                        'totalCurrent' => $totalCurrentAddSubt,
                    ],
                ],
                'sectionThree' => [
                    'firstRow' => [
                        'description' => 'Gross Margin',
                        'valuta' => 'IDR',
                        'origin' => $tempData,
                        'previous' => $tempData,
                        'addSubt' => 0,
                        'totalCurrent' => $totalCurrentCO - $totalCurrentAddSubt,
                    ],
                    'secondRow' => [
                        'description' => '',
                        'valuta' => 'Foreign Currency',
                        'origin' => 0,
                        'previous' => 0,
                        'addSubt' => 0,
                        'totalCurrent' => 0,
                    ],
                    'thirdRow' => [
                        'description' => 'Total Equivalent',
                        'valuta' => 'IDR',
                        'origin' => $tempData,
                        'previous' => $tempData,
                        'addSubt' => 0,
                        'totalCurrent' => $totalCurrentCO - $totalCurrentAddSubt,
                    ],
                ],
                'sectionFour' => [
                    'firstRow' => [
                        'description' => 'Gross Margin',
                        'valuta' => '%',
                        'origin' => $originDummyGrossMargin,
                        'previous' => $previousDummyGrossMargin,
                        'addSubt' => '',
                        'totalCurrent' => $totalCurrentGrossMargin,
                    ],
                    'secondRow' => [
                        'description' => 'Gross Margin Movement',
                        'valuta' => '%',
                        'origin' => $totalCurrentGrossMargin - $originDummyGrossMargin,
                        'previous' => $totalCurrentGrossMargin - $previousDummyGrossMargin,
                        'addSubt' => '',
                        'totalCurrent' => '',
                    ],
                    'thirdRow' => [
                        'description' => 'Recorded Cost',
                        'valuta' => 'IDR',
                        'origin' => '',
                        'previous' => '',
                        'addSubt' => '',
                        'totalCurrent' => 0,
                    ],
                    'fourthRow' => [
                        'description' => '',
                        'valuta' => 'Foreign Currency',
                        'origin' => '',
                        'previous' => '',
                        'addSubt' => '',
                        'totalCurrent' => 0,
                    ],
                    'fifthRow' => [
                        'description' => 'Total Equivalent',
                        'valuta' => 'IDR',
                        'origin' => '',
                        'previous' => '',
                        'addSubt' => '',
                        'totalCurrent' => 0,
                    ],
                ],
                'sectionFive' => [
                    'firstRow' => [
                        'description' => 'Actual Gross Margin',
                        'valuta' => '%',
                        'origin' => '',
                        'previous' => '',
                        'addSubt' => '',
                        'totalCurrent' => 0,
                    ],
                ],
            ]
        ];

        return view('Budget.Modify.Transactions.preview', $compact);
    }

    public function ModifyBudgetPost(Request $request)
    {
        try {
            $varAPIWebToken = $request->session()->get('SessionLogin');

            $compact = [
                'varAPIWebToken' => $varAPIWebToken,
                'files' => json_decode($request->input('files'), true) == [] ? null : json_decode($request->input('files'), true),
                'budgetID' => $request->budgetID,
                'budgetCode' => $request->budgetCode,
                'budgetName' => $request->budgetName,
                'subBudgetID' => $request->subBudgetID,
                'subBudgetCode' => $request->subBudgetCode,
                'subBudgetName' => $request->subBudgetName,
                'reason' => $request->reason,
                'additionalCO' => $request->additionalCO,
                'currencyID' => $request->currencyID,
                'currencySymbol' => $request->currencySymbol,
                'currencyName' => $request->currencyName,
                'exchangeRate' => $request->exchangeRate,
                'valueCO' => $request->valueCO,
                'budgetDetailsData' => json_decode($request->input('budgetDetailsData'), true),
                'modifyBudgetListData' => json_decode($request->input('modifyBudgetListData'), true),
                'totalModifyFooterData' => $request->totalModifyFooter,
                'totalPriceFooterData' => $request->totalPriceFooter,
                'totalAmountFooterData' => $request->totalAmountFooter,
            ];

            // dd($request->exchangeRate);

            return view('Budget.Budget.Transactions.ModifyBudgetPost', $compact);
        } catch (\Throwable $th) {
            Log::error("Error at ModifyBudgetPost: " . $th->getMessage());
            return redirect()->back()->with('NotFound', 'Process Error');
        }
    }

    public function PreviewModifyBudget(Request $request)
    {
        try {
            $varAPIWebToken = $request->session()->get('SessionLogin');
            $PIC = $request->session()->get("SessionLoginName");

            // Add Budget & Sub Budget Code
            $budgetID = $request->project_id;
            $budgetCode = $request->project_code;
            $budgetName = $request->project_name;
            $subBudgetID = $request->site_id;
            $subBudgetCode = $request->site_code;
            $subBudgetName = $request->site_name;

            // Add Modify Budget
            $reason = $request->reason_modify ?? '-';
            $additionalCO = $request->additional_co;
            $currencyID = $request->currency_id;
            $currencySymbol = $request->currency_symbol ?? '';
            $currencyName = $request->currency_name ?? '-';
            $exchangeRate = number_format(str_replace(",", "", $request->exchange_rate ?? 0), 2, '.', '');
            $valueCO = str_replace(",", "", $request->value_co);

            // dump($request->value_co);
            // dump($valueCO);

            // File Attachment
            $files = $request->dataInput_Log_FileUpload_1 ?? [];

            // Budget Details (table)
            $budgetDetailsData = $request->input('budgetDetailsData');

            // Modify Budget List (table)
            $modifyBudgetListData = $request->input('modifyBudgetListData');
            $totalModifyFooter = $request->input('totalModifyFooterData');
            $totalPriceFooter = $request->input('totalPriceFooterData');
            $totalAmountFooter = $request->input('totalAmountFooterData');

            // dump($modifyBudgetListData);

            // dd($totalModifyFooter, $totalPriceFooter, $totalAmountFooter);

            // SECTION ONE
            $addSubtSectionOneCO = 0;
            $addSubtSectionOneFC = 0; // FC -> FOREIGN CURRENCY

            // SECTION TWO
            $addSubtSectionTwoCO = 0;
            $addSubtSectionTwoFC = 0; // FC -> FOREIGN CURRENCY

            if ($currencySymbol != "IDR") {
                if ($valueCO) {
                    $addSubtSectionOneCO = $valueCO * $exchangeRate;
                    $addSubtSectionOneFC = $valueCO;

                    $addSubtSectionTwoCO = $exchangeRate * $totalAmountFooter;
                    $addSubtSectionTwoFC = $totalAmountFooter;
                }
            } else {
                if ($valueCO) {
                    $addSubtSectionOneCO = $valueCO;

                    $addSubtSectionTwoCO = $valueCO;
                }
            }

            // dump($valueCO * $totalAmountFooter);

            // SECTION ONE
            $originDummyCO = 465000000;
            $originDummyFC = 0;
            $totalCurrentCO = $originDummyCO + $addSubtSectionOneCO;
            $totalCurrentFC = $originDummyFC + $addSubtSectionOneFC;

            // SECTION TWO
            $originDummyAddSubt = 376712000;
            $originDummyAddSubtFC = 0;
            $totalCurrentAddSubt = $originDummyAddSubt + $addSubtSectionTwoCO;
            $totalCurrentAddSubtFC = $originDummyAddSubtFC + $addSubtSectionTwoFC;

            // SECTION FOUR
            $tempData = $originDummyCO - $originDummyAddSubt;
            $originDummyGrossMargin = $tempData / ($originDummyCO + $originDummyFC);
            $previousDummyGrossMargin = $tempData / ($originDummyCO + $originDummyFC);
            $totalCurrentGrossMargin = $tempData / ($totalCurrentCO + $totalCurrentFC);

            $compact = [
                'varAPIWebToken' => $varAPIWebToken,
                'pic' => $PIC,
                'budgetID' => $budgetID,
                'budgetCode' => $budgetCode,
                'budgetName' => $budgetName,
                'subBudgetID' => $subBudgetID,
                'subBudgetCode' => $subBudgetCode,
                'subBudgetName' => $subBudgetName,
                'reason' => $reason,
                'additionalCO' => $additionalCO,
                'currencyID' => $currencyID,
                'currencySymbol' => $currencySymbol,
                'currencyName' => $currencyName,
                'exchangeRate' => $exchangeRate,
                'valueCO' => $valueCO,
                'files' => $files,
                'budgetDetailsData' => json_decode($budgetDetailsData),
                'modifyBudgetListData' => json_decode($modifyBudgetListData),
                'totalModifyFooter' => $totalModifyFooter,
                'totalPriceFooter' => $totalPriceFooter,
                'totalAmountFooter' => $totalAmountFooter,
                'dataTable' => [
                    'sectionOne' => [
                        'firstRow' => [
                            'description' => 'Customer Order (CO)',
                            'valuta' => 'IDR',
                            'origin' => $originDummyCO,
                            'previous' => $originDummyCO,
                            'addSubt' => $addSubtSectionOneCO,
                            'totalCurrent' => $totalCurrentCO,
                        ],
                        'secondRow' => [
                            'description' => '',
                            'valuta' => 'Foreign Currency',
                            'origin' => $originDummyFC,
                            'previous' => $originDummyFC,
                            'addSubt' => $addSubtSectionOneFC,
                            'totalCurrent' => $totalCurrentFC,
                        ],
                        'thirdRow' => [
                            'description' => 'Total Equivalent',
                            'valuta' => 'IDR',
                            'origin' => $originDummyCO,
                            'previous' => $originDummyCO,
                            'addSubt' => $addSubtSectionOneCO,
                            'totalCurrent' => $totalCurrentCO,
                            // 'origin'        => $originDummyCO + $originDummyFC,
                            // 'previous'      => $originDummyCO + $originDummyFC,
                            // 'addSubt'       => $addSubtSectionOneCO + $addSubtSectionOneFC,
                            // 'totalCurrent'  => $totalCurrentCO + $totalCurrentFC,
                        ],
                    ],
                    'sectionTwo' => [
                        'firstRow' => [
                            'description' => 'Add(Subt) Cost',
                            'valuta' => 'IDR',
                            'origin' => $originDummyAddSubt,
                            'previous' => $originDummyAddSubt,
                            'addSubt' => $addSubtSectionTwoCO,
                            'totalCurrent' => $totalCurrentAddSubt,
                        ],
                        'secondRow' => [
                            'description' => '',
                            'valuta' => 'Foreign Currency',
                            'origin' => $originDummyAddSubtFC,
                            'previous' => $originDummyAddSubtFC,
                            'addSubt' => $addSubtSectionTwoFC,
                            'totalCurrent' => $totalCurrentAddSubtFC,
                        ],
                        'thirdRow' => [
                            'description' => 'Total Equivalent',
                            'valuta' => 'IDR',
                            // 'origin'        => $originDummyAddSubt + $originDummyAddSubtFC,
                            // 'previous'      => $originDummyAddSubt + $originDummyAddSubtFC,
                            // 'addSubt'       => $addSubtSectionTwoCO + $addSubtSectionTwoFC,
                            // 'totalCurrent'  => $totalCurrentAddSubt + $totalCurrentAddSubtFC,
                            'origin' => $originDummyAddSubt,
                            'previous' => $originDummyAddSubt,
                            'addSubt' => $addSubtSectionTwoCO,
                            'totalCurrent' => $totalCurrentAddSubt,
                        ],
                    ],
                    'sectionThree' => [
                        'firstRow' => [
                            'description' => 'Gross Margin',
                            'valuta' => 'IDR',
                            'origin' => $tempData,
                            'previous' => $tempData,
                            'addSubt' => 0,
                            'totalCurrent' => $totalCurrentCO - $totalCurrentAddSubt,
                        ],
                        'secondRow' => [
                            'description' => '',
                            'valuta' => 'Foreign Currency',
                            'origin' => 0,
                            'previous' => 0,
                            'addSubt' => 0,
                            'totalCurrent' => 0,
                        ],
                        'thirdRow' => [
                            'description' => 'Total Equivalent',
                            'valuta' => 'IDR',
                            'origin' => $tempData,
                            'previous' => $tempData,
                            'addSubt' => 0,
                            'totalCurrent' => $totalCurrentCO - $totalCurrentAddSubt,
                            // 'totalCurrent'  => ($totalCurrentCO + $totalCurrentFC) - ($totalCurrentAddSubt + $totalCurrentAddSubtFC),
                        ],
                    ],
                    'sectionFour' => [
                        'firstRow' => [
                            'description' => 'Gross Margin',
                            'valuta' => '%',
                            'origin' => $originDummyGrossMargin,
                            'previous' => $previousDummyGrossMargin,
                            'addSubt' => '',
                            'totalCurrent' => $totalCurrentGrossMargin,
                        ],
                        'secondRow' => [
                            'description' => 'Gross Margin Movement',
                            'valuta' => '%',
                            'origin' => $totalCurrentGrossMargin - $originDummyGrossMargin,
                            'previous' => $totalCurrentGrossMargin - $previousDummyGrossMargin,
                            'addSubt' => '',
                            'totalCurrent' => '',
                        ],
                        'thirdRow' => [
                            'description' => 'Recorded Cost',
                            'valuta' => 'IDR',
                            'origin' => '',
                            'previous' => '',
                            'addSubt' => '',
                            'totalCurrent' => 0,
                        ],
                        'fourthRow' => [
                            'description' => '',
                            'valuta' => 'Foreign Currency',
                            'origin' => '',
                            'previous' => '',
                            'addSubt' => '',
                            'totalCurrent' => 0,
                        ],
                        'fifthRow' => [
                            'description' => 'Total Equivalent',
                            'valuta' => 'IDR',
                            'origin' => '',
                            'previous' => '',
                            'addSubt' => '',
                            'totalCurrent' => 0,
                        ],
                    ],
                    'sectionFive' => [
                        'firstRow' => [
                            'description' => 'Actual Gross Margin',
                            'valuta' => '%',
                            'origin' => '',
                            'previous' => '',
                            'addSubt' => '',
                            'totalCurrent' => 0,
                        ],
                    ],
                ]
            ];

            // dd($compact);

            return view('Budget.Budget.Transactions.PreviewModifyBudget', $compact);
        } catch (\Throwable $th) {
            Log::error("Error at PreviewModifyBudget: " . $th->getMessage());
            return redirect()->back()->with('NotFound', 'Process Error');
        }
    }

    public function RevisionModifyBudget(Request $request)
    {
        $var = $request->query('var', 0);
        $varAPIWebToken = Session::get('SessionLogin');

        return view('Budget.Budget.Transactions.RevisionModifyBudget', [
            'var' => $var,
            'varAPIWebToken' => $varAPIWebToken
        ]);
    }

    public function ReportModifyBudgetSummary(Request $request)
    {
        return view('Budget.Budget.Reports.ReportModifyBudgetSummary', [
            'dataReport' => Cache::get('dataReportModifyBudgetSummary') ?? []
        ]);
    }

    public function ReportModifyBudgetSummaryStore(Request $request)
    {
        try {
            $budgetID = $request->budget_id;

            if (!$budgetID) {
                $message = 'Budget Cannot Empty';
            }

            if (isset($message)) {
                Cache::forget('dataReportModifyBudgetSummary');
                return redirect()->route('Budget.ReportModifyBudgetSummary')->with('NotFound', $message);
            }

            $compact = $this->budgetService->reportModifyBudgetSummaryData($request);

            if ($compact === null || empty($compact['dataHeader'])) {
                return redirect()->back()->with('NotFound', 'Data Not Found');
            }

            // dd($compact);

            Cache::put('dataReportModifyBudgetSummary', $compact, now()->addMinutes(3));

            return redirect()->route('Budget.ReportModifyBudgetSummary');
        } catch (\Throwable $th) {
            Log::error("Error at ReportModifyBudgetSummaryStore: " . $th->getMessage());
            return redirect()->back()->with('NotFound', 'Process Error');
        }
    }

    public function PrintExportReportModifyBudgetSummary(Request $request)
    {
        try {
            $dataReport = Cache::get('dataReportModifyBudgetSummary');

            if ($dataReport) {
                switch ($request->print_type) {
                    case "PDF":
                        $pdf = PDF::loadView('Budget.Budget.Reports.ReportModifyBudgetSummary_pdf', ['dataReport' => $dataReport]);
                        $pdf->output();
                        $dom_pdf = $pdf->getDomPDF();

                        $canvas = $dom_pdf->get_canvas();
                        $width = $canvas->get_width();
                        $height = $canvas->get_height();
                        $canvas->page_text($width - 88, $height - 35, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));
                        $canvas->page_text(34, $height - 35, "Print by " . $request->session()->get("SessionLoginName"), null, 10, array(0, 0, 0));

                        return $pdf->download('Export Report Modify Budget Summary.pdf');
                    case "Excel":
                        return Excel::download(new ExportReportModifyBudgetSummary, 'Export Report Modify Budget Summary.xlsx');
                    default:
                        return redirect()->route('Budget.ReportModifyBudgetSummary')->with('NotFound', 'Invalid Print Type');
                }
            } else {
                return redirect()->route('Budget.ReportModifyBudgetSummary')->with('NotFound', 'Budget Cannot Empty');
            }
        } catch (\Throwable $th) {
            Log::error("Error at PrintExportReportModifyBudgetSummary: " . $th->getMessage());
            return redirect()->back()->with('NotFound', 'Process Error');
        }
    }

    public function ReportModifyBudgetDetail(Request $request)
    {
        return view('Budget.Budget.Reports.ReportModifyBudgetDetail', [
            'dataReport' => Cache::get('dataReportModifyBudgetDetail') ?? []
        ]);
    }

    public function ReportModifyBudgetDetailStore(Request $request)
    {
        try {
            $advanceRefID = $request->advance_RefID;
            $advanceNumber = $request->advance_number;

            if (!$advanceRefID && !$advanceNumber) {
                Cache::forget('dataReportModifyBudgetDetail');

                return redirect()->route('Budget.ReportModifyBudgetDetail')->with('NotFound', 'Modify Number Cannot Empty');
            }

            $compact = $this->budgetService->reportModifyBudgetDetailData($request);

            if ($compact === null || empty($compact)) {
                return redirect()->back()->with('NotFound', 'Data Not Found');
            }

            Cache::put('dataReportModifyBudgetDetail', $compact, now()->addMinutes(3));

            return redirect()->route('Budget.ReportModifyBudgetDetail');
        } catch (\Throwable $th) {
            Log::error("Error at ReportModifyBudgetDetailStore: " . $th->getMessage());
            return redirect()->back()->with('NotFound', 'Process Error');
        }
    }

    public function PrintExportReportModifyBudgetDetail(Request $request)
    {
        try {
            $dataReport = Cache::get('dataReportModifyBudgetDetail');

            if ($dataReport) {
                switch ($request->print_type) {
                    case "PDF":
                        $pdf = PDF::loadView('Budget.Budget.Reports.ReportModifyBudgetDetail_pdf', ['dataReport' => $dataReport]);
                        $pdf->output();
                        $dom_pdf = $pdf->getDomPDF();

                        $canvas = $dom_pdf->get_canvas();
                        $width = $canvas->get_width();
                        $height = $canvas->get_height();
                        $canvas->page_text($width - 88, $height - 35, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));
                        $canvas->page_text(34, $height - 35, "Print by " . $request->session()->get("SessionLoginName"), null, 10, array(0, 0, 0));

                        return $pdf->download('Export Report Modify Budget Detail.pdf');
                    case "Excel":
                        return Excel::download(new ExportReportModifyBudgetDetail, 'Export Report Modify Budget Detail.xlsx');
                    default:
                        return redirect()->route('Budget.ReportModifyBudgetDetail')->with('NotFound', 'Invalid Print Type');
                }
            } else {
                return redirect()->route('Budget.ReportModifyBudgetDetail')->with('NotFound', 'Modify Number Cannot Empty');
            }
        } catch (\Throwable $th) {
            Log::error("Error at PrintExportReportModifyBudgetDetail: " . $th->getMessage());
            return redirect()->back()->with('NotFound', 'Process Error');
        }
    }

    public function BudgetPickList(Request $request)
    {
        $token = Session::get('SessionLogin');

        $response = Helper_APICall::setCallAPIGateway(
            Helper_Environment::getUserSessionID_System(),
            $token,
            'dataPickList.budgeting.getCombinedBudget',
            'latest',
            ['parameter' => null],
            false
        );

        $status = $response['metadata']['HTTPStatusCode'];
        $data = [];

        if ($status == 200) {
            $data = $response['data']['data'] ?? [];
        }

        return response()->json([
            'data' => $data,
            'status' => $status
        ]);
    }

    public function BudgetStockDetail(Request $request)
    {
        $combinedBudgetRefID = (int) $request->input('combinedBudget_RefID', null);
        $warehouseRefID = (int) $request->input('warehouse_RefID', null);
        $combinedBudgetSectionRefID = (int) $request->input('combinedBudgetSection_RefID', null);

        $response = $this->budgetService->getCombinedBudgetStockDetail($combinedBudgetRefID, $warehouseRefID, $combinedBudgetSectionRefID);

        $status = $response['metadata']['HTTPStatusCode'];
        $data = [];

        if ($status == 200) {
            $data = $response['data']['data'] ?? [];
        }

        return response()->json([
            'data' => $data,
            'status' => $status
        ]);
    }

    public function ReportBudget()
    {
        $documentTypeRefID = $this->GetBusinessDocumentsTypeFromRedis('Advance Form');
        $sessionOrganizationalDepartmentName = Session::get('SessionOrganizationalDepartmentName');
        $sessionOrganizationalJobPositionName = Session::get('SessionOrganizationalJobPositionName');

        $compact = [
            'documentTypeRefID' => $documentTypeRefID,
            'sessionOrganizationalDepartmentName' => $sessionOrganizationalDepartmentName,
            'sessionOrganizationalJobPositionName' => $sessionOrganizationalJobPositionName
        ];

        return view('Budget.Budget.Transactions.ReportBudget', $compact);
    }

    public function ReportBudgetStore(Request $request)
    {
        $dataDummy = [
            [
                'number' => 'PRABOQ-2600001',
                'date' => '2026-06-01',
                'sub_budget' => 'SB-01 - Material',
                'work_id' => 'WID-0001',
                'product' => '1000202 - Cable BCC / NYA 35 mm2',
                'budget_value' => 50000.00,
                'realization_value' => 38585.36,
                'balance_remaining' => 11141.64,
                'balance_usage' => 77.7
            ],
            [
                'number' => 'PRABOQ-2600001',
                'date' => '2026-06-01',
                'sub_budget' => 'SB-01 - Material',
                'work_id' => 'WID-0002',
                'product' => '1000185 - Cable Ladder Outdoor W300',
                'budget_value' => 2500.00,
                'realization_value' => 2127.76,
                'balance_remaining' => 372.24,
                'balance_usage' => 85.1
            ],
            [
                'number' => 'PRABOQ-2600001',
                'date' => '2026-06-01',
                'sub_budget' => 'SB-02 - Service',
                'work_id' => 'WID-0003',
                'product' => '2000188 - Install Kabel Grounding BCC 50mm',
                'budget_value' => 12000.00,
                'realization_value' => 10250.06,
                'balance_remaining' => 1749.94,
                'balance_usage' => 85.4
            ],
            [
                'number' => 'PRABOQ-2600001',
                'date' => '2026-06-01',
                'sub_budget' => 'SB-02 - Service',
                'work_id' => 'WID-0004',
                'product' => '2000219 - Site Preparation',
                'budget_value' => 1000.00,
                'realization_value' => 649.92,
                'balance_remaining' => 350.08,
                'balance_usage' => 65.0
            ],
            [
                'number' => 'PRABOQ-2600002',
                'date' => '2026-08-10',
                'sub_budget' => 'SB-01 - Material',
                'work_id' => 'WID-0001',
                'product' => '1000202 - Cable BCC / NYA 35 mm2',
                'budget_value' => 10000.00,
                'realization_value' => 0.00,
                'balance_remaining' => 10000.00,
                'balance_usage' => 0.0
            ],
            [
                'number' => 'PRABOQ-2600002',
                'date' => '2026-08-10',
                'sub_budget' => 'SB-02 - Service',
                'work_id' => 'WID-0003',
                'product' => '2000188 - Install kabel grounding BCC 50mm',
                'budget_value' => 3000.00,
                'realization_value' => 0.00,
                'balance_remaining' => 3000.00,
                'balance_usage' => 0.0
            ]
        ];

        try {
            $limit = $request->input('length', 10);
            $offset = $request->input('start', 0);
            $draw = $request->input('draw');
            $search = $request->input('search.value');
            $budgetCode = $request->input('budget_code');

            $page = (int) ($request->page ?? 1);

            if ($request->limit === 'ALL') {
                $limit = 'ALL';
                $offset = 0;
            } else {
                $limit = (int) ($request->limit ?? 10);
                $offset = ($page - 1) * $limit;
            }

            // // Filter berdasarkan budget_code
            // if (!empty($budgetCode)) {
            //     $dataDummy = array_filter($dataDummy, function ($item) use ($budgetCode) {
            //         return $item['budget_code'] === $budgetCode;
            //     });
            // }

            // Reset index array setelah array_filter
            $dataDummy = array_values($dataDummy);

            $totalRecords = 10;

            $compact = [
                'status' => 200,
                'data' => $dataDummy,
                'draw' => intval($draw),
                'totalRecords' => $totalRecords,
                'rowCount' => $totalRecords,
                'page' => $page,
                'limit' => $limit
            ];

            return response()->json($compact);
        } catch (\Throwable $th) {
            Log::error("Report Budget Store Function Error:" . $th->getMessage());

            $compact = [
                'status' => 500,
                'message' => $th->getMessage()
            ];

            return response()->json($compact);
        }
    }
}