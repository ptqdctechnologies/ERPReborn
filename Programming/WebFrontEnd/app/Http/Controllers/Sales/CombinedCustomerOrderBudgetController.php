<?php

namespace App\Http\Controllers\Sales;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\CombinedCustomerOrderBudgetImport;
use Illuminate\Support\Facades\Log;
use App\Services\Sales\CombinedCustomerOrderBudgetService;

class CombinedCustomerOrderBudgetController extends Controller
{
    protected $combinedCustomerOrderBudgetService;

    public function __construct(CombinedCustomerOrderBudgetService $combinedCustomerOrderBudgetService)
    {
        $this->combinedCustomerOrderBudgetService = $combinedCustomerOrderBudgetService;
    }

    public function download(Request $request)
    {
        $file = public_path('files/template-customer-order-budget.xlsx');

        return response()->download($file);
    }

    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls'
        ]);

        $import = new CombinedCustomerOrderBudgetImport;
        $data = Excel::toCollection($import, $request->file('excel_file'));

        $rows = $data[0];

        return response()->json([
            'status' => true,
            'rows' => $rows,
        ]);
    }

    public function index()
    {
        return view('Sales.CombinedCustomerOrderBudget.Transactions.index');
    }

    public function create(Request $request)
    {
        $token = Session::get('SessionLogin');
        $documentTypeRefID = $this->GetBusinessDocumentsTypeFromRedis('Budget Form');

        $compact = [
            'token' => $token,
            'documentTypeRefID' => $documentTypeRefID
        ];

        return view('Sales.CombinedCustomerOrderBudget.Transactions.create', $compact);
    }

    public function store(Request $request)
    {
        try {
            $response = $this->combinedCustomerOrderBudgetService->create($request);

            if ($response['metadata']['HTTPStatusCode'] !== 200) {
                throw new \Exception('Failed to fetch Create Combined Customer Order & Budget => ' . $response['data']['message']);
            }

            $workflowPathID = $request->input('workflow_path_id');
            $workflowComment = $request->input('workflow_comment');

            $compact = [
                "documentNumber" => $response['data']['businessDocument']['documentNumber'],
                "status" => $response['metadata']['HTTPStatusCode'],
            ];

            return response()->json($compact);
        } catch (\Throwable $th) {
            Log::error("Store Combined Customer Order & Budget Function Error: " . $th->getMessage());

            return response()->json(["status" => 500]);
        }
    }

    public function show($id)
    {
    }

    public function edit($id)
    {
    }

    public function update(Request $request, $id)
    {
    }

    public function destroy($id)
    {
    }

    public function summary()
    {
        $documentTypeRefID = $this->GetBusinessDocumentsTypeFromRedis('Advance Form');
        $sessionOrganizationalDepartmentName = Session::get('SessionOrganizationalDepartmentName');
        $sessionOrganizationalJobPositionName = Session::get('SessionOrganizationalJobPositionName');

        $compact = [
            'documentTypeRefID' => $documentTypeRefID,
            'sessionOrganizationalDepartmentName' => $sessionOrganizationalDepartmentName,
            'sessionOrganizationalJobPositionName' => $sessionOrganizationalJobPositionName
        ];

        return view('Sales.CombinedCustomerOrderBudget.Reports.summary', $compact);
    }
}