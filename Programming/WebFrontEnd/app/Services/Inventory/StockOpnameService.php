<?php

namespace App\Services\Inventory;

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
}
