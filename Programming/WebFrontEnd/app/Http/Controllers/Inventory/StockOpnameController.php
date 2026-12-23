<?php

namespace App\Http\Controllers\Inventory;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Services\Inventory\StockOpnameService;

class StockOpnameController extends Controller
{
    protected $stockOpnameService;

    public function __construct(StockOpnameService $stockOpnameService)
    {
        $this->stockOpnameService = $stockOpnameService;
    }
    
    // +--------------------------------------------------------------------------------------------------------------------------+
    // |                                        TRANSACTIONS                                                                      |
    // +--------------------------------------------------------------------------------------------------------------------------+

    public function index(Request $request)
    {
        return view('Inventory.StockOpname.Transactions.index');
    }

    public function create()
    {
        $varAPIWebToken = Session::get('SessionLogin');

        $compact = [
            'varAPIWebToken' => $varAPIWebToken
        ];

        return view('Inventory.StockOpname.Transactions.create', $compact);
    }

    public function store(Request $request)
    {
        try {
            $response = $this->stockOpnameService->create($request);

            if ($response['metadata']['HTTPStatusCode'] !== 200) {
                throw new \Exception('Failed to fetch Create Stock Opname');
            }

            $compact = [
                "documentNumber" => $response['data']['businessDocument']['documentNumber'],
                "status" => $response['metadata']['HTTPStatusCode'],
            ];

            return response()->json($compact);
        } catch (\Throwable $th) {
            Log::error("Store Stock Opname Function Error: " . $th->getMessage());

            return response()->json(["status" => 500]);
        }
    }

    public function show($id)
    {
        try {
            $response = $this->stockOpnameService->detail($id);

            if ($response['metadata']['HTTPStatusCode'] !== 200) {
                throw new \Exception('Failed to fetch Detail Stock Opname');
            }

            return $response;
        } catch (\Throwable $th) {
            Log::error('Detail Stock Opname Error', [
                'message' => $th->getMessage(),
                'stockOpnameRefId' => $id
            ]);

            return [
                'metadata' => [
                    'HTTPStatusCode' => 500
                ],
                'data' => []
            ];
        }
    }

    public function edit($id)
    {
        try {
            $response = $this->show($id);

            if ($response['metadata']['HTTPStatusCode'] !== 200) {
                throw new \Exception('Failed to fetch Detail Stock Opname');
            }

            $token = Session::get('SessionLogin');
            $documentTypeRefID = $this->GetBusinessDocumentsTypeFromRedis('Stock Opname Form');

            $data = $response['data']['data'] ? $response['data']['data'][0] : [];
            $details = json_decode($data['details'], true);

            $compact = [
                'token' => $token,
                'documentTypeRefID' => $documentTypeRefID,
                'stockOpnameRefID' => $data['sys_ID'] ?? '',
                'stockOpnameType' => $data['type'] ?? '',
                'details' => $details,
                'warehouse' => $data['type'] == "ALL" ? null : [
                    'id' => $details[0]['warehouse_RefID'],
                    'name' => $details[0]['warehouseCode'] . ' - ' . $details[0]['warehouseName']
                ]
            ];

            return view('Inventory.StockOpname.Transactions.revision', $compact);
        } catch (\Throwable $th) {
            Log::error('Detail Stock Opname Error', [
                'message' => $th->getMessage(),
                'stockOpnameRefId' => $id
            ]);

            return redirect()
                ->route('StockOpname.index')
                ->with('NotFound', 'Data cannot be displayed at this time. Please try again.');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $response = $this->stockOpnameService->update($request, $id);

            if ($response['metadata']['HTTPStatusCode'] !== 200) {
                throw new \Exception('Failed to fetch Revision Stock Opname => ' . $response['data']['message']);
            }

            $compact = [
                "documentNumber" => $response['data'][0]['businessDocument']['documentNumber'],
                "status" => $response['metadata']['HTTPStatusCode'],
            ];

            return response()->json($compact);
        } catch (\Throwable $th) {
            Log::error("Update Stock Opname Function Error: " . $th->getMessage());

            return response()->json(["status" => 500]);
        }
    }

    public function picklist(Request $request)
    {
        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        $offset = floor($start / $length) + 1;
        $limit = $length;

        $searchValue = $request->input('search.value');

        $formatted = [
            'pagination' => [
                'pageSize' => (int) $limit,
                'pageShow' => (int) $offset
            ],
            'dataFilter' => [
                'businessDocumentNumber' => $searchValue
            ],
        ];

        $response = $this->stockOpnameService->picklist($formatted);

        if ($response['metadata']['HTTPStatusCode'] !== 200) {
            return response()->json([
                'draw' => intval($request->input('draw')),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => []
            ]);
        }

        $stockOpnameData = $response['data']['data'];

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $stockOpnameData['header']['dataCount'],
            'recordsFiltered' => $stockOpnameData['header']['dataCount'],
            'data' => $stockOpnameData['content']['itemList']
        ]);
    }

    public function destroy($id)
    {
    }

    public function summary()
    {
        $documentTypeRefID = $this->GetBusinessDocumentsTypeFromRedis('Stock Opname Form');
        $sessionOrganizationalDepartmentName = Session::get('SessionOrganizationalDepartmentName');
        $sessionOrganizationalJobPositionName = Session::get('SessionOrganizationalJobPositionName');

        $compact = [
            'documentTypeRefID' => $documentTypeRefID,
            'sessionOrganizationalDepartmentName' => $sessionOrganizationalDepartmentName,
            'sessionOrganizationalJobPositionName' => $sessionOrganizationalJobPositionName
        ];

        return view('Inventory.StockOpname.Reports.summary', $compact);
    }

    public function summaryStore(Request $request)
    {
        try {
            $limit = $request->input('length', 10);
            $offset = $request->input('start', 0);
            $draw = $request->input('draw');
            $search = $request->input('search.value');

            $type = $request->input('type');
            $warehouseRefID = $request->input('warehouse_RefID');
            $date = $request->input('stockOpnameDate');

            $response = $this->stockOpnameService->summary([
                'type' => $type,
                'warehouseRefID' => $warehouseRefID,
                'stockOpnameDate' => $date,
                'limit' => $limit,
                'offset' => $offset
            ]);

            if ($response['metadata']['HTTPStatusCode'] !== 200) {
                throw new \Exception('Failed to fetch Stock Opname Summary Report');
            }

            $totalRecords = $response['data']['data']['totalRecords'] ?? $response['data']['rowCount'];

            $compact = [
                'status' => $response['metadata']['HTTPStatusCode'],
                'data' => $response['data']['data']['items'],
                'draw' => intval($draw),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords
            ];

            return response()->json($compact);
        } catch (\Throwable $th) {
            Log::error("Report Stock Opname Summary Store Function Error:" . $th->getMessage());

            $compact = [
                'status' => 500,
                'message' => $th->getMessage()
            ];

            return response()->json($compact);
        }

        return response()->json($request->all());
    }
}