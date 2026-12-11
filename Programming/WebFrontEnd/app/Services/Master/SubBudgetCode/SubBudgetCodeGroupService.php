<?php

namespace App\Services\Master\SubBudgetCode;

use Illuminate\Support\Facades\Session;
use App\Helpers\ZhtHelper\System\FrontEnd\Helper_APICall;
use App\Helpers\ZhtHelper\System\Helper_Environment;

class SubBudgetCodeGroupService
{
    public function create($request): mixed
    {
        $token = Session::get('SessionLogin');
        $careerRefID = Session::get('SessionWorkerCareerInternal_RefID');

        $budgetID = $request->input('budget_id');
        $name = $request->input('group_name');
        $code = $request->input('group_code');

        return Helper_APICall::setCallAPIGateway(
            Helper_Environment::getUserSessionID_System(),
            $token,
            'transaction.create.project.setProjectSection',
            'latest',
            [
                'entities' => [
                    "documentDateTimeTZ" => date('Y-m-d'),
                    "log_FileUpload_Pointer_RefID" => NULL,
                    "requesterWorkerJobsPosition_RefID" => (int) $careerRefID,
                    "project_RefID" => (int) $budgetID,
                    "projectSectionType_RefID" => NULL,
                    "name" => $name,
                    "code" => $code
                ]
            ]
        );
    }
}