<?php

namespace App\Services\Inventory;

use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use App\Helpers\ZhtHelper\System\FrontEnd\Helper_APICall;
use App\Helpers\ZhtHelper\System\Helper_Environment;

class StockOpnameService
{
    public function picklist($formatted)
    {
        $token = Session::get('SessionLogin');

        return Helper_APICall::setCallAPIGateway(
            Helper_Environment::getUserSessionID_System(),
            $token,
            'dataPickList.supplyChain.getStockOpname',
            'latest',
            [
                'parameter' => $formatted
            ]
        );
    }

    public function detail($id): mixed
    {
        $token = Session::get('SessionLogin');

        return Helper_APICall::setCallAPIGateway(
            Helper_Environment::getUserSessionID_System(),
            $token,
            'transaction.read.dataList.supplyChain.getStockOpnameDetail',
            'latest',
            [
                'parameter' => [
                    'stockOpname_RefID' => (int) $id
                ]
            ]
        );
    }

    public function create($request): mixed
    {
        $token = Session::get('SessionLogin');
        $requesterID = Session::get('SessionWorkerCareerInternal_RefID');

        $type = $request->input('stockOpnameValue');
        $items = json_decode($request['additional_data'], true);

        return Helper_APICall::setCallAPIGateway(
            Helper_Environment::getUserSessionID_System(),
            $token,
            'transaction.create.supplyChain.setStockOpname',
            'latest',
            [
                'entities' => [
                    "documentDateTimeTZ" => date('Y-m-d'),
                    "requesterWorkerJobsPosition_RefID" => (int) $requesterID,
                    "type" => $type,
                    "additionalData" => [
                        "itemList" => [
                            "items" => $items
                        ]
                    ]
                ]
            ]
        );
    }

    public function update($request, $id): mixed
    {
        $token = Session::get('SessionLogin');
        $requesterID = Session::get('SessionWorkerCareerInternal_RefID');

        $type = $request->input('stockOpnameValue');
        $items = json_decode($request['additional_data'], true);

        return Helper_APICall::setCallAPIGateway(
            Helper_Environment::getUserSessionID_System(),
            $token,
            'transaction.update.supplyChain.setStockOpname',
            'latest',
            [
                'recordID' => (int) $id,
                'entities' => [
                    "documentDateTimeTZ" => date('Y-m-d'),
                    "requesterWorkerJobsPosition_RefID" => (int) $requesterID,
                    "type" => $type,
                    "additionalData" => [
                        "itemList" => [
                            "items" => $items
                        ]
                    ]
                ]
            ]
        );
    }

    public function summary($request)
    {
        $token = Session::get('SessionLogin');
        $formatLimit = $request['limit'] == -1 ? 'ALL' : $request['limit'];

        if ($request['stockOpnameDate']) {
            $dates = explode(' - ', $request['stockOpnameDate']);
            $startDate = Carbon::createFromFormat('m/d/Y', trim($dates[0]))->startOfDay()->format('Y-m-d');
            $endDate = Carbon::createFromFormat('m/d/Y', trim($dates[1]))->endOfDay()->format('Y-m-d');
        }

        return Helper_APICall::setCallAPIGateway(
            Helper_Environment::getUserSessionID_System(),
            $token,
            'report.form.documentForm.supplyChain.getStockOpnameSummary',
            'latest',
            [
                'parameter' => [
                    'type' => $request['stockOpnameValue'] ?? NULL,
                    'warehouse_RefID' => $request['warehouseRefID'] ? (int) $request['warehouseRefID'] : NULL,
                    'startDate' => $request['stockOpnameDate'] ? $startDate : NULL,
                    'endDate' => $request['stockOpnameDate'] ? $endDate : NULL
                ],
                'SQLStatement' => [
                    'paging' => [
                        'limit' => $formatLimit,
                        'offset' => (int) $request['offset']
                    ]
                ]
            ]
        );
    }
}
