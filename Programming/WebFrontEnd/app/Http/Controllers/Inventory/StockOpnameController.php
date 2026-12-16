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
                throw new \Exception('Failed to fetch Create Stock Opname => ' . $response['data']['message']);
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
    }

    public function edit($id)
    {
    }

    public function update(Request $request, $id)
    {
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
}