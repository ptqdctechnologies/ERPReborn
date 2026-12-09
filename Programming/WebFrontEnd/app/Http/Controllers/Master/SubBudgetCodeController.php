<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Master\SubBudgetCode\SubBudgetCodeGroupService;

class SubBudgetCodeController extends Controller
{
    protected $subBudgetCodeGroupService;

    public function __construct(SubBudgetCodeGroupService $subBudgetCodeGroupService)
    {
        $this->subBudgetCodeGroupService = $subBudgetCodeGroupService;
    }

    public function index(Request $request)
    {
        return view('Master.SubBudgetCode.Transactions.index');
    }

    public function create()
    {
        return view('Master.SubBudgetCode.Transactions.create');
    }

    public function store(Request $request)
    {
    }

    public function revision(Request $request)
    {
    }

    public function update(Request $request, $id)
    {
    }

    public function destroy($id)
    {
    }

    public function indexGroup(Request $request)
    {
        return view('Master.SubBudgetGroup.Transactions.index');
    }

    public function createGroup()
    {
        return view('Master.SubBudgetGroup.Transactions.create');
    }

    public function storeGroup(Request $request)
    {
        try {
            $response = $this->subBudgetCodeGroupService->create($request);

            if ($response['metadata']['HTTPStatusCode'] !== 200) {
                throw new \Exception('Failed to fetch Create Sub Budget Group => ' . $response['data']['message']);
            }

            $compact = [
                "status" => $response['metadata']['HTTPStatusCode']
            ];

            return response()->json($compact);
        } catch (\Throwable $th) {
            Log::error("Store Sub Budget Group Function Error: " . $th->getMessage());

            return response()->json(["status" => 500]);
        }
    }
}