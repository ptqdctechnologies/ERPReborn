<?php

namespace App\Http\Controllers\Sales;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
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
    }

    public function import(Request $request)
    {
    }

    public function index()
    {
        return view('Sales.CombinedCustomerOrderBudget.Transactions.index');
    }

    public function create(Request $request)
    {
        return view('Sales.CombinedCustomerOrderBudget.Transactions.create');
    }

    public function store(Request $request)
    {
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
}