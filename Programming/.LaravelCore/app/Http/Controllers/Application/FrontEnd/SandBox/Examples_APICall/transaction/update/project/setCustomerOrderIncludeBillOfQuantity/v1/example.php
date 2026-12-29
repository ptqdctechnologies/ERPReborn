<?php

/*
+----------------------------------------------------------------------------------------------------------------------------------+
| ▪ Category    : Example - API Call Controller                                                                                    |
| ▪ Name Space  : \App\Http\Controllers\Application\FrontEnd\SandBox\Examples_APICall\transaction\update\project                   |
|                 \setCustomerOrderIncludeBillOfQuantity\v1                                                                        |
| ▪ API Key     : transaction.update.project.setCustomerOrderIncludeBillOfQuantity                                                 |
| ▪ API Version : 1                                                                                                                |
|                                                                                                                                  |
| ▪ Copyleft 🄯 2026 Zheta (teguhpjs@gmail.com)                                                                                     |
+----------------------------------------------------------------------------------------------------------------------------------+
*/
namespace App\Http\Controllers\Application\FrontEnd\SandBox\Examples_APICall\transaction\update\project\setCustomerOrderIncludeBillOfQuantity\v1
    {
    class example extends \App\Http\Controllers\Controller
        {
        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Call URL        : http(s)://<HOST>/                                                                                    |
        |                     transaction.update.project.setCustomerOrderIncludeBillOfQuantity.v1_throughAPIGateway                |
        |                     ► http://172.28.0.4/                                                                                 |
        |                       transaction.update.project.setCustomerOrderIncludeBillOfQuantity.v1_throughAPIGateway              |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2026-12-29                                                                                           |
        | ▪ Creation Date   : 2026-12-29                                                                                           |
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function throughAPIGateway($varAPIWebToken)
            {
            //-----[ PARAMETER SET ]-----
            if (!$varAPIWebToken) {
                $varAPIWebToken =
                    \App\Helpers\ZhtHelper\System\Helper_Environment::getAPIWebToken_System();
                }

            //-----[ CORE ]-----
            $varData =
                \App\Helpers\ZhtHelper\System\FrontEnd\Helper_APICall::setCallAPIGateway(
                    //-----[ METADATA ]-----( START )-----
                        \App\Helpers\ZhtHelper\System\Helper_Environment::getUserSessionID_System(),
                        $varAPIWebToken,
                        'transaction.update.project.setCustomerOrderIncludeBillOfQuantity',
                        'latest',
                    //-----[ METADATA ]-----(  END  )-----

                    //-----[ DATA ]---------( START )-----
                        [
                        "recordID" => 318000000000001,
                        "entities" => [
                            "documentDateTimeTZ" => '2022-03-07',
                            "log_FileUpload_Pointer_RefID" => 91000000000001,
                            "requesterWorkerJobsPosition_RefID" => 164000000000497,
                            "JSONData" => null,
                            "remarks" => 'My Remarks Rev',
                            "additionalData" => [
                                "itemList" => [
                                    "items" => [
                                            [
                                            "recordID" => 323000000000001,
                                            "entities" => [
                                                "underlyingDetail_RefID" => null,
						"projectSectionItem_RefID" => 143000000000305,
						"workStructure_RefID" => 302000000000001,

                                                "CO_Name" => 'CO Name',
						"CO_Product_RefID" => 88000000000083,
						"CO_CustomerProductName" => null,
						"CO_Quantity" => 2.00,
						"CO_QuantityUnit_RefID" => 73000000000009,
						"CO_CustomerQuantityUnitName" => null,
						"CO_ProductUnitPriceCurrency_RefID" => 62000000000001,
						"CO_ProductUnitPriceCurrencyValue" => 1500000.00,
						"CO_ProductUnitPriceCurrencyExchangeRate" => 1.00,
						"CO_Remarks" => "Catatan CO 1 Rev",

						"BOQ_Product_RefID" => 88000000000083,
						"BOQ_Quantity" => 2.00,
						"BOQ_QuantityUnit_RefID" => 73000000000009,
						"BOQ_ProductUnitPriceCurrency_RefID" => 62000000000001,
						"BOQ_ProductUnitPriceCurrencyValue" => 1200000.00,
						"BOQ_ProductUnitPriceCurrencyExchangeRate" => 1.00,
						"BOQ_Remarks" => 'Catatan BOQ 1 Rev'
                                                ]
                                            ],
                                            [
                                            "recordID" => 323000000000002,
                                            "entities" => [
                                                "underlyingDetail_RefID" => null,
						"projectSectionItem_RefID" => 143000000000305,
						"workStructure_RefID" => 302000000000002,

						"CO_Name" => 'CO Name',
						"CO_Product_RefID" => 88000000000083,
						"CO_CustomerProductName" => null,
						"CO_Quantity" => 4.00,
						"CO_QuantityUnit_RefID" => 73000000000009,
						"CO_CustomerQuantityUnitName" => null,
						"CO_ProductUnitPriceCurrency_RefID" => 62000000000001,
						"CO_ProductUnitPriceCurrencyValue" => 1500000.00,
						"CO_ProductUnitPriceCurrencyExchangeRate" => 1.00,
						"CO_Remarks" => 'Catatan CO 2 Rev',

						"BOQ_Product_RefID" => 88000000000083,
						"BOQ_Quantity" => 4.00,
						"BOQ_QuantityUnit_RefID" => 73000000000009,
						"BOQ_ProductUnitPriceCurrency_RefID" => 62000000000001,
						"BOQ_ProductUnitPriceCurrencyValue" => 1200000.00,
						"BOQ_ProductUnitPriceCurrencyExchangeRate" => 1.00,
						"BOQ_Remarks" => 'Catatan BOQ 2 Rev'
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    //-----[ DATA ]---------(  END  )-----
                    );

            //-----[ DATA RETURN ]-----
            return
                $varData;
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Call URL        : http(s)://<HOST>/transaction.update.project.setCustomerOrderIncludeBillOfQuantity.v1_throughAPIGatewayJQuery             |
        |                     ► http://172.28.0.4/transaction.update.project.setCustomerOrderIncludeBillOfQuantity.v1_throughAPIGatewayJQuery          |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2022-09-19                                                                                           |
        | ▪ Creation Date   : 2022-09-19                                                                                           |
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function throughAPIGatewayJQuery($varAPIWebToken)
            {
            //---Parameter Set---
            if (!$varAPIWebToken) {
                $varAPIWebToken = \App\Helpers\ZhtHelper\System\Helper_Environment::getUserSessionID_System();
                }
            //---Core---
            echo \App\Helpers\ZhtHelper\General\Helper_JavaScript::setLibrary(\App\Helpers\ZhtHelper\System\Helper_Environment::getUserSessionID_System());
            echo '<table border="1" style="border-collapse: collapse;">';
            echo    '<tr><td colspan="2" bgcolor="#6666cc" align="middle"><p style="color:#ffffff">Project Main Data</p></td></tr>';
            echo        '<tr><td>Name</td><td><input type="text" id="dataInput_Name" value="Project XYZ"></td></tr>';
            echo        '<tr><td>MaterialProductAssembly_RefID</td><td><input type="text" id="dataInput_MaterialProductAssembly_RefID" value=""></td></tr>';
            echo        '<tr><td>ValidStartDateTimeTZ</td><td><input type="text" id="dataInput_ValidStartDateTimeTZ" value="2009-04-17 00:00:00+07"></td></tr>';
            echo        '<tr><td>ValidFinishDateTimeTZ</td><td><input type="text" id="dataInput_ValidFinishDateTimeTZ" value="9999-12-31 23:59:59+07"></td></tr>';
            echo        '<tr><td>Code</td><td><input type="text" id="dataInput_Code" value="Qxxxxx">';
            echo '</table><br>';
            $varJQueryFunction =
                \App\Helpers\ZhtHelper\System\FrontEnd\Helper_APICall::setCallAPIGatewayJQuery(
                    \App\Helpers\ZhtHelper\System\Helper_Environment::getUserSessionID_System(), 
                    $varAPIWebToken, 
                    'transaction.update.project.setCustomerOrderIncludeBillOfQuantity', 
                    'latest', 
                    '{'.
                        '"entities" : {'.
                            '"name" : document.getElementById("dataInput_Name").value, '.
                            '"materialProductAssembly_RefID" : parseInt(document.getElementById("dataInput_MaterialProductAssembly_RefID").value), '.
                            '"validStartDateTimeTZ" : document.getElementById("dataInput_ValidStartDateTimeTZ").value, '.
                            '"validFinishDateTimeTZ" : document.getElementById("dataInput_ValidFinishDateTimeTZ").value, '.
                            '"code" : document.getElementById("dataInput_Code").value'.
                            '}'.
                    '}'
                    );             
            echo "<button type='button' onclick='javascript:var varData = ".$varJQueryFunction."; $(\"body\").append(JSON.stringify(varData));'>Submit Data</button>";
            dd($varJQueryFunction);
            }
        }
    }