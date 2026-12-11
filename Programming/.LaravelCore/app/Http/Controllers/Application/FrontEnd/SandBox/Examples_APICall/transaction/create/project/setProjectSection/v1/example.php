<?php

/*
+----------------------------------------------------------------------------------------------------------------------------------+
| ▪ Category    : Example - API Call Controller                                                                                    |
| ▪ Name Space  : \App\Http\Controllers\Application\FrontEnd\SandBox\Examples_APICall\transaction\create\project                   |
|                 \setProjectSection\v1                                                                                            |
| ▪ API Key     : transaction.create.project.setProjectSection                                                                     |
| ▪ API Version : 1                                                                                                                |
|                                                                                                                                  |
| ▪ Copyleft 🄯 2026 Wisnu (wisnu.wirayuda01@gmail.com)                                                                             |
+----------------------------------------------------------------------------------------------------------------------------------+
*/
namespace App\Http\Controllers\Application\FrontEnd\SandBox\Examples_APICall\transaction\create\project\setProjectSection\v1 {
    class example extends \App\Http\Controllers\Controller
    {
        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Call URL        : http(s)://<HOST>/transaction.create.project.setProjectSection.v1_throughAPIGateway                   |
        |                     ► http://172.28.0.4/transaction.create.project.setProjectSection.v1_throughAPIGateway                |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2026-12-09                                                                                           |
        | ▪ Creation Date   : 2026-12-09                                                                                           |
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function throughAPIGateway($varAPIWebToken)
        {
            //---Parameter Set---
            if (!$varAPIWebToken) {
                $varAPIWebToken =
                    \App\Helpers\ZhtHelper\System\Helper_Environment::getAPIWebToken_System();
            }

            //---Core---
            $varData =
                \App\Helpers\ZhtHelper\System\FrontEnd\Helper_APICall::setCallAPIGateway(
                    //-----[ METADATA ]-----( START )-----
                    \App\Helpers\ZhtHelper\System\Helper_Environment::getUserSessionID_System(),
                    $varAPIWebToken,
                    'transaction.create.project.setProjectSection',
                    'latest',
                    //-----[ METADATA ]-----(  END  )-----

                    //-----[ DATA ]-----( START )-----
                    [
                        'entities' => [
                            "documentDateTimeTZ" => date('Y-m-d'),
                            "log_FileUpload_Pointer_RefID" => NULL,
                            "requesterWorkerJobsPosition_RefID" => 164000000000497,
                            "project_RefID" => 46000000000007,
                            "projectSectionType_RefID" => 142000000000002,
                            "name" => "Project Section Name",
                            "code" => "Project Section Code"
                        ]
                    ]
                    //-----[ DATA ]-----(  END  )-----
                );

            return $varData;
        }
    }
}