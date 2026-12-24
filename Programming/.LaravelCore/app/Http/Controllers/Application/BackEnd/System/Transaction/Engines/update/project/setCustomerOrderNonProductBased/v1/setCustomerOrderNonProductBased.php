<?php

/*
+----------------------------------------------------------------------------------------------------------------------------------+
| ▪ Category   : API Engine Controller                                                                                             |
| ▪ Name Space : \App\Http\Controllers\Application\BackEnd\System\Transaction\Engines\update\project                               |
|                \setCustomerOrderNonProductBased\v1                                                                               |
|                                                                                                                                  |
| ▪ Copyleft 🄯 2026 Zheta (teguhpjs@gmail.com)                                                                                     |
+----------------------------------------------------------------------------------------------------------------------------------+
*/
namespace App\Http\Controllers\Application\BackEnd\System\Transaction\Engines\update\project\setCustomerOrderNonProductBased\v1
    {
    /*
    +------------------------------------------------------------------------------------------------------------------------------+
    | ▪ Class Name  : setCustomerOrderNonProductBased                                                                              |
    | ▪ Description : Menangani API transaction.update.project.setCustomerOrderNonProductBased Version 1                           |
    +------------------------------------------------------------------------------------------------------------------------------+
    */
    class setCustomerOrderNonProductBased extends \App\Http\Controllers\Controller
        {
        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : __construct                                                                                          |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2026-12-22                                                                                           |
        | ▪ Creation Date   : 2026-12-22                                                                                           |
        | ▪ Description     : System's Default Constructor                                                                         |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (void)                                                                                                            |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (void)                                                                                                            |
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        function __construct()
            {
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : main                                                                                                 |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2026-12-22                                                                                           |
        | ▪ Creation Date   : 2026-12-22                                                                                           |
        | ▪ Description     : Fungsi Utama Engine                                                                                  |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (array)  varData ► Data                                                                                           |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (string) varReturn                                                                                                |
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        function main($varUserSession, $varData)
            {
            $varReturn = \App\Helpers\ZhtHelper\Logger\Helper_SystemLog::setLogOutputMethodHeader($varUserSession, null, __CLASS__, __FUNCTION__);

            try {
                $varSysDataProcess = 
                    \App\Helpers\ZhtHelper\Logger\Helper_SystemLog::setLogOutputMethodProcessHeader($varUserSession, __CLASS__, __FUNCTION__,
                        'Update Non Product Based Customer Order Data (version 1)');

                try {
                    //-----[ MAIN CODE ]----------------------------------------------------------------------------( START POINT )-----
                    try {

                        //---> Initializing : varData['entities']['additionalData']
                            $varData['entities']['additionalData'] = [
                                'itemList' => [
                                    'items' => [
                                            [
                                            'recordID' => (
                                                (new \App\Models\Database\SchData_OLTP_Project\General())->getRecordID_CustomerOrderDetailProductBased(
                                                    $varUserSession,
                                                    (\App\Helpers\ZhtHelper\System\BackEnd\Helper_API::getUserLoginSessionEntityByAPIWebToken(
                                                        $varUserSession
                                                        )
                                                    )['branchID'],
                                                    $varData['recordID']
                                                    )
                                                ),
                                            'entities' => [
                                                'underlyingDetail_RefID' => $varData['entities']['underlyingDetail_RefID'],
                                                'projectSectionItem_RefID' => $varData['entities']['projectSectionItem_RefID'],
                                                'workStructure_RefID' => null,
                                                'product_RefID' => 88000000000001,
                                                'customerProductName' => null,
                                                'quantity' => 1.00,
                                                'quantityUnit_RefID' => 73000000000002,
                                                'customerQuantityUnitName' => null,
                                                'productUnitPriceCurrency_RefID' => $varData['entities']['productUnitPriceCurrency_RefID'],
                                                'productUnitPriceCurrencyValue' => $varData['entities']['productUnitPriceCurrencyValue'],
                                                'productUnitPriceCurrencyExchangeRate' => $varData['entities']['productUnitPriceCurrencyExchangeRate'],
                                                'remarks' => $varData['entities']['remarks']
                                                ]
                                            ]
                                        ]
                                    ]
                                ];

                        if (!($varDataSend = 
                            \App\Helpers\ZhtHelper\System\BackEnd\Helper_API::getEngineDataSend_DataUpdate(
                                $varUserSession, 
                                (new \App\Models\Database\SchData_OLTP_Project\TblCustomerOrder())->setDataUpdate(
                                    $varUserSession,
                                    $varData['recordID'],

                                    null,
                                    null,
                                    null,
                                    null,
                                    (\App\Helpers\ZhtHelper\System\BackEnd\Helper_API::getUserLoginSessionEntityByAPIWebToken(
                                        $varUserSession
                                        )
                                    )['branchID'],
                                    (\App\Helpers\ZhtHelper\General\Helper_SystemParameter::getApplicationParameter_BaseCurrencyID(
                                        $varUserSession,
                                        (\App\Helpers\ZhtHelper\System\BackEnd\Helper_API::getUserLoginSessionEntityByAPIWebToken(
                                            $varUserSession
                                            )
                                        )['branchID'],
                                        'Env.System.BaseCurrency.ID'
                                        )
                                    ),

                                    $varData['entities']['documentDateTimeTZ'],
                                    $varData['entities']['log_FileUpload_Pointer_RefID'],
                                    $varData['entities']['requesterWorkerJobsPosition_RefID'],
                                    $varData['entities']['name'],
                                    $varData['entities']['remarks'],

                                    (\App\Helpers\ZhtHelper\General\Helper_Array::isKeyExist(
                                        $varUserSession,
                                        'additionalData',
                                        $varData['entities']
                                        ) 
                                        ?   (
                                                (
                                                !is_null($varData['entities']['additionalData'])
                                                ) 
                                                ? $varData['entities']['additionalData']
                                                : []
                                            )
                                        : []
                                    )
                                    )
                                )
                            ))
                            {
                            throw
                                new \Exception();
                            }
                        
                        $varReturn =
                            \App\Helpers\ZhtHelper\System\BackEnd\Helper_API::setEngineResponseDataReturn_Success(
                                $varUserSession,
                                $varDataSend
                                );
                        }

                    catch (\Exception $ex) {
                        $varErrorMessage = $ex->getMessage();
                        $varReturn =
                            \App\Helpers\ZhtHelper\System\BackEnd\Helper_API::setEngineResponseDataReturn_Fail(
                                $varUserSession,
                                500,
                                'Invalid SQL Syntax'.($varErrorMessage ? ' ('.$varErrorMessage.')' : '')
                                );
                        }
                    //-----[ MAIN CODE ]------------------------------------------------------------------------------( END POINT )-----
                    \App\Helpers\ZhtHelper\Logger\Helper_SystemLog::setLogOutputMethodProcessStatus($varUserSession, $varSysDataProcess, 'Success');
                    }

                catch (\Exception $ex) {
                    $varReturn =
                        \App\Helpers\ZhtHelper\System\BackEnd\Helper_API::setEngineResponseDataReturn_Fail(
                            $varUserSession,
                            401,
                            $ex->getMessage()
                            );

                    \App\Helpers\ZhtHelper\Logger\Helper_SystemLog::setLogOutputMethodProcessStatus($varUserSession, $varSysDataProcess, 'Failed, '. $ex->getMessage());
                    }

                \App\Helpers\ZhtHelper\Logger\Helper_SystemLog::setLogOutputMethodProcessFooter($varUserSession, $varSysDataProcess);
                }

            catch (\Exception $ex) {
                }

            return
                \App\Helpers\ZhtHelper\Logger\Helper_SystemLog::setLogOutputMethodFooter($varUserSession, $varReturn, __CLASS__, __FUNCTION__);
            }
        }
    }