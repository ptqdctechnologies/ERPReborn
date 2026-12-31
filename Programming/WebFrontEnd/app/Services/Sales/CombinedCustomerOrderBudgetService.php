<?php

namespace App\Services\Sales;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Helpers\ZhtHelper\System\FrontEnd\Helper_APICall;
use App\Helpers\ZhtHelper\System\Helper_Environment;

class CombinedCustomerOrderBudgetService
{
    public function create($request): mixed
    {
        $token = Session::get('SessionLogin');
        $requesterID = Session::get('SessionWorkerCareerInternal_RefID');

        $fileID = $request->input('combined_co_budget_attachment');
        $items = json_decode($request->input('data_store'), true);

        return Helper_APICall::setCallAPIGateway(
            Helper_Environment::getUserSessionID_System(),
            $token,
            'transaction.create.project.setCustomerOrderIncludeBillOfQuantity',
            'latest',
            [
                'entities' => [
                    "documentDateTimeTZ" => date('Y-m-d'),
                    "log_FileUpload_Pointer_RefID" => $fileID ? (int) $fileID : NULL,
                    "requesterWorkerJobsPosition_RefID" => (int) $requesterID,
                    "JSONData" => NULL,
                    "remarks" => NULL,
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