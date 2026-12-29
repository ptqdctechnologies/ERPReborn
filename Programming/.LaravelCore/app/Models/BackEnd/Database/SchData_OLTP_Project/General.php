<?php

/*
+----------------------------------------------------------------------------------------------------------------------------------+
| ▪ Category   : Laravel Models                                                                                                    |
| ▪ Name Space : \App\Models\Database\SchData_OLTP_Project                                                                         |
|                                                                                                                                  |
| ▪ Copyleft 🄯 2021 Zheta (teguhpjs@gmail.com)                                                                                     |
+----------------------------------------------------------------------------------------------------------------------------------+
*/
namespace App\Models\Database\SchData_OLTP_Project
    {
    /*
    +------------------------------------------------------------------------------------------------------------------------------+
    | ▪ Class Name  : General                                                                                                      |
    | ▪ Description : Menangani Models Database ► SchData_OLTP_Project ► Non Specific Table                                        |
    +------------------------------------------------------------------------------------------------------------------------------+
    */
    class General
        {
        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getRecordID_CustomerOrderDetailProductBased                                                          |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2026-12-22                                                                                           |
        | ▪ Creation Date   : 2026-12-22                                                                                           |
        | ▪ Description     : Mendapatkan ID Record Customer Order Detail berdasarkan ID Customer Order Product Based              |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ▪ (int)    varCustomerOrder_RefID ► Customer Order Reference ID                                                     |
        |      ------------------------------                                                                                      |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (bigint)  varReturn                                                                                                | 
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getRecordID_CustomerOrderDetailProductBased(
            $varUserSession, int $varSysBranch_RefID, 
            int $varCustomerOrder_RefID
            )
            {
            try {
                $varReturn =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession, 
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_General_GetRecordID_CustomerOrderDetailProductBased',
                            [
                                [$varUserSession, 'bigint'],
                                [$varSysBranch_RefID, 'bigint'],

                                [$varCustomerOrder_RefID, 'bigint']
                            ]
                            )
                        );

                return
                    $varReturn['data'][0]['Func_General_GetRecordID_CustomerOrderDetailProductBased'];
                }

            catch (\Exception $ex) {
                return null;
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getDataList_Project_AllVersion                                                                       |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000001                                                                                       |
        | ▪ Last Update     : 2024-10-28                                                                                           |
        | ▪ Creation Date   : 2021-05-27                                                                                           |
        | ▪ Description     : Mendapatkan Daftar Jenis Project (Project) Semua Versi                                               |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ------------------------------                                                                                      |
        |      ▪ (string) varPickStatement ► Pick Statement                                                                        |
        |      ▪ (string) varSortStatement ► Sort Statement                                                                        |
        |      ▪ (string) varFilterStatement ► Filter Statement                                                                    |
        |      ▪ (string) varPagingStatement ► Paging Statement                                                                    |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                | 
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getDataList_Project_AllVersion(
            $varUserSession, int $varSysBranch_RefID, 
            string $varPickStatement = null, string $varSortStatement = null, string $varFilterStatement = null, string $varPagingStatement = null
            )
            {
            try {
                $varReturn =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession, 
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_GetDataList_Project',
                            [
                                [$varSysBranch_RefID, 'bigint'],

                                [TRUE, 'boolean'],

                                [$varPickStatement, 'varchar'],
                                [$varSortStatement, 'varchar'],
                                [$varFilterStatement, 'varchar'],
                                [$varPagingStatement, 'varchar']
                            ]
                            )
                        );                

                return
                    $varReturn;
                }

            catch (\Exception $ex) {
                return [];
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getDataList_Project_LatestVersion                                                                    |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000001                                                                                       |
        | ▪ Last Update     : 2024-10-28                                                                                           |
        | ▪ Creation Date   : 2021-05-27                                                                                           |
        | ▪ Description     : Mendapatkan Daftar Jenis Project (Project) Versi Terakhir                                            |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ------------------------------                                                                                      |
        |      ▪ (string) varPickStatement ► Pick Statement                                                                        |
        |      ▪ (string) varSortStatement ► Sort Statement                                                                        |
        |      ▪ (string) varFilterStatement ► Filter Statement                                                                    |
        |      ▪ (string) varPagingStatement ► Paging Statement                                                                    |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                | 
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getDataList_Project_LatestVersion(
            $varUserSession, int $varSysBranch_RefID, 
            string $varPickStatement = null, string $varSortStatement = null, string $varFilterStatement = null, string $varPagingStatement = null
            )
            {
            try {
                $varReturn =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession, 
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_GetDataList_Project',
                            [
                                [$varSysBranch_RefID, 'bigint'],

                                [FALSE, 'boolean'],

                                [$varPickStatement, 'varchar'],
                                [$varSortStatement, 'varchar'],
                                [$varFilterStatement, 'varchar'],
                                [$varPagingStatement, 'varchar']
                            ]
                            )
                        );                

                return
                    $varReturn;
                }

            catch (\Exception $ex) {
                return [];
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getDataList_ProjectSectionItem                                                                       |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2021-10-11                                                                                           |
        | ▪ Creation Date   : 2021-10-11                                                                                           |
        | ▪ Description     : Mendapatkan Daftar Project Section Item                                                              |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ▪ (int)    varProject_RefID ► Project Reference ID                                                                  |
        |      ------------------------------                                                                                      |
        |      ▪ (string) varPickStatement ► Pick Statement                                                                        |
        |      ▪ (string) varSortStatement ► Sort Statement                                                                        |
        |      ▪ (string) varFilterStatement ► Filter Statement                                                                    |
        |      ▪ (string) varPagingStatement ► Paging Statement                                                                    |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                | 
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getDataList_ProjectSectionItem(
            $varUserSession, int $varSysBranch_RefID, 
            int $varProject_RefID, 
            string $varPickStatement = null, string $varSortStatement = null, string $varFilterStatement = null, string $varPagingStatement = null
            )
            {
            try {
                $varReturn =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession, 
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_GetDataList_ProjectSectionItem',
                            [
                                [$varSysBranch_RefID, 'bigint' ],

                                [$varProject_RefID, 'bigint' ],

                                [$varPickStatement, 'varchar'],
                                [$varSortStatement, 'varchar'],
                                [$varFilterStatement, 'varchar'],
                                [$varPagingStatement, 'varchar']
                            ]
                            )
                        );                

                return
                    $varReturn;
                }

            catch (\Exception $ex) {
                return [];
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getDataList_ProjectSectionItemWork                                                                   |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2021-10-12                                                                                           |
        | ▪ Creation Date   : 2021-10-12                                                                                           |
        | ▪ Description     : Mendapatkan Daftar Project Section Item Work                                                         |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ▪ (int)    varProjectSectionItem_RefID ► Project Section Item Reference ID                                          |
        |      ------------------------------                                                                                      |
        |      ▪ (string) varPickStatement ► Pick Statement                                                                        |
        |      ▪ (string) varSortStatement ► Sort Statement                                                                        |
        |      ▪ (string) varFilterStatement ► Filter Statement                                                                    |
        |      ▪ (string) varPagingStatement ► Paging Statement                                                                    |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                | 
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getDataList_ProjectSectionItemWork(
            $varUserSession, int $varSysBranch_RefID, 
            int $varProjectSectionItem_RefID, 
            string $varPickStatement = null, string $varSortStatement = null, string $varFilterStatement = null, string $varPagingStatement = null
            )
            {
            try {
                $varReturn =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession, 
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_GetDataList_ProjectSectionItemWork',
                            [
                                [$varSysBranch_RefID, 'bigint'],

                                [$varProjectSectionItem_RefID, 'bigint'],

                                [$varPickStatement, 'varchar'],
                                [$varSortStatement, 'varchar'],
                                [$varFilterStatement, 'varchar'],
                                [$varPagingStatement, 'varchar']
                            ]
                            )
                        );                

                return
                    $varReturn;
                }

            catch (\Exception $ex) {
                return [];
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getDataListJSON_Project_AllVersion                                                                   |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2024-10-28                                                                                           |
        | ▪ Creation Date   : 2024-10-28                                                                                           |
        | ▪ Description     : Mendapatkan Daftar Jenis Project (Project) Semua Versi                                               |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ------------------------------                                                                                      |
        |      ▪ (string) varPickStatement ► Pick Statement                                                                        |
        |      ▪ (string) varSortStatement ► Sort Statement                                                                        |
        |      ▪ (string) varFilterStatement ► Filter Statement                                                                    |
        |      ▪ (string) varPagingStatement ► Paging Statement                                                                    |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                | 
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getDataListJSON_Project_AllVersion(
            $varUserSession, int $varSysBranch_RefID, 
            string $varPickStatement = null, string $varSortStatement = null, string $varFilterStatement = null, string $varPagingStatement = null
            )
            {
            try {
                $varReturn =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession, 
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_GetDataListJSON_Project',
                            [
                                [$varSysBranch_RefID, 'bigint'],

                                [TRUE, 'boolean'],

                                [$varPickStatement, 'varchar'],
                                [$varSortStatement, 'varchar'],
                                [$varFilterStatement, 'varchar'],
                                [$varPagingStatement, 'varchar']
                            ]
                            )
                        );                

                $varReturn['data'] = 
                    \App\Helpers\ZhtHelper\General\Helper_Encode::getJSONDecode(
                        $varUserSession,
                        $varReturn['data'][0]['Func_GetDataListJSON_Project']
                        );

                $varReturn['rowCount'] =
                    count($varReturn['data']);

                return
                    $varReturn;
                }

            catch (\Exception $ex) {
                return
                    [];
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getDataListJSON_Project_LatestVersion                                                                |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2024-10-28                                                                                           |
        | ▪ Creation Date   : 2024-10-28                                                                                           |
        | ▪ Description     : Mendapatkan Daftar Jenis Project (Project) Versi Terakhir                                            |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ------------------------------                                                                                      |
        |      ▪ (string) varPickStatement ► Pick Statement                                                                        |
        |      ▪ (string) varSortStatement ► Sort Statement                                                                        |
        |      ▪ (string) varFilterStatement ► Filter Statement                                                                    |
        |      ▪ (string) varPagingStatement ► Paging Statement                                                                    |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                | 
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getDataListJSON_Project_LatestVersion(
            $varUserSession, int $varSysBranch_RefID, 
            string $varPickStatement = null, string $varSortStatement = null, string $varFilterStatement = null, string $varPagingStatement = null
            )
            {
            try {
                $varReturn =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession, 
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_GetDataListJSON_Project',
                            [
                                [$varSysBranch_RefID, 'bigint'],

                                [FALSE, 'boolean'],

                                [$varPickStatement, 'varchar'],
                                [$varSortStatement, 'varchar'],
                                [$varFilterStatement, 'varchar'],
                                [$varPagingStatement, 'varchar']
                            ]
                            )
                        );                

                $varReturn['data'] = 
                    \App\Helpers\ZhtHelper\General\Helper_Encode::getJSONDecode(
                        $varUserSession,
                        $varReturn['data'][0]['Func_GetDataListJSON_Project']
                        );

                $varReturn['rowCount'] =
                    count($varReturn['data']);

                return
                    $varReturn;
                }

            catch (\Exception $ex) {
                return
                    [];
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getDataPickList_Project_AllVersion                                                                   |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000001                                                                                       |
        | ▪ Last Update     : 2024-10-28                                                                                           |
        | ▪ Creation Date   : 2021-08-19                                                                                           |
        | ▪ Description     : Mendapatkan Daftar Pilihan Data Proyek (Project)                                                     |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                | 
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getDataPickList_Project_AllVersion(
            $varUserSession, int $varSysBranch_RefID
            )
            {
            try {
                $varReturn =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession, 
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_GetDataPickList_Project',
                            [
                                [$varSysBranch_RefID, 'bigint'],

                                [TRUE, 'boolean']
                            ]
                            )
                        );

                return
                    $varReturn;
                }

            catch (\Exception $ex) {
                return [];
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getDataPickList_Project_LatestVersion                                                                |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000001                                                                                       |
        | ▪ Last Update     : 2024-10-28                                                                                           |
        | ▪ Creation Date   : 2021-08-19                                                                                           |
        | ▪ Description     : Mendapatkan Daftar Pilihan Data Proyek (Project)                                                     |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                | 
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getDataPickList_Project_LatestVersion(
            $varUserSession, int $varSysBranch_RefID
            )
            {
            try {
                $varReturn =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession, 
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_GetDataPickList_Project',
                            [
                                [$varSysBranch_RefID, 'bigint'],

                                [FALSE, 'boolean']
                            ]
                            )
                        );

                return
                    $varReturn;
                }

            catch (\Exception $ex) {
                return [];
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getDataPickList_ProjectSectionItem                                                                   |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2021-08-19                                                                                           |
        | ▪ Creation Date   : 2021-08-19                                                                                           |
        | ▪ Description     : Mendapatkan Daftar Pilihan Data Proyek                                                               |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ▪ (int)    varProject_RefID ► Project Reference ID                                                                  |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                | 
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getDataPickList_ProjectSectionItem(
            $varUserSession, int $varSysBranch_RefID,
            int $varProject_RefID = null)
            {
            try {
                $varReturn = 
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession, 
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_GetDataPickList_ProjectSectionItem',
                            [
                                [$varSysBranch_RefID, 'bigint' ],

                                [$varProject_RefID, 'bigint' ]
                            ]
                            )
                        );

                return
                    $varReturn;
                }

            catch (\Exception $ex) {
                return [];
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getDataPickList_ProjectSectionItemWork                                                               |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2021-10-12                                                                                           |
        | ▪ Creation Date   : 2021-10-12                                                                                           |
        | ▪ Description     : Mendapatkan Daftar Pilihan Data Proyek Section Item Work                                             |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ▪ (int)    varProjectSectionItem_RefID ► Project Section Item Reference ID                                          |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                | 
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getDataPickList_ProjectSectionItemWork(
            $varUserSession, int $varSysBranch_RefID,
            int $varProjectSectionItem_RefID
            )
            {
            try {
                $varReturn =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession, 
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_GetDataPickList_ProjectSectionItemWork',
                            [
                                [$varSysBranch_RefID, 'bigint'],
                                [$varProjectSectionItem_RefID, 'bigint']
                            ]
                            )
                        );

                return
                    $varReturn;
                }

            catch (\Exception $ex) {
                return [];
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : isProjectProgressDataFromLastWeekAvailable                                                           |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2026-09-29                                                                                           |
        | ▪ Creation Date   : 2026-09-29                                                                                           |
        | ▪ Description     : Mengecek Status Eksistensi Keterisian Kemajuan Proyek Minggu Lalu                                    |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ▪ (int)    varProject_RefID ► Project Reference ID                                                                  |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                |
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function isProjectProgressDataFromLastWeekAvailable(
            mixed $varUserSession,
            int $varSysBranch_RefID,
            int $varProject_RefID = null
            )
            {
            try {
                $varData =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession,
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            '"SchData-OLTP-Project.Func_General_IsExistProjectProgressDataFromLastWeek',
                            [
                                [$varUserSession, 'bigint'],
                                [$varSysBranch_RefID, 'bigint'],

                                [$varProject_RefID, 'bigint']
                            ]
                        )
                    );

                $varReturn = [
                    'status' => $varData['data'][0]['Func_General_IsExistProjectProgressDataFromLastWeek']
                    ];

                return
                    $varReturn;
                }
            catch (\Exception $ex) {
                return [];
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getReport_Form_DataList_BillOfQuantity_LatestVersion                                                 |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2026-12-18                                                                                           |
        | ▪ Creation Date   : 2026-12-18                                                                                           |
        | ▪ Description     : Mendapatkan Laporan Form - Daftar Tagihan Kuantitas (Bill Of Quantity) Versi Terakhir                |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ▪ (int)    varPagination_PageSize ► Pagination Page Size                                                            |
        |      ▪ (int)    varPagination_PageShow ► Pagination Page Show                                                            |
        |      ------------------------------                                                                                      |
        |      ▪ (string) varBusinessDocumentNumber ► Business Document Number                                                     |
        |      ▪ (string) varDocumentDateStart ► Business Document Start Date                                                      |
        |      ▪ (string) varDocumentDateFinish ► Business Document Finish Date                                                    |
        |      ▪ (string) varRequesterName ► Requester Name                                                                        |
        |      ▪ (string) varCombinedBudget ► Combined Budget                                                                      |
        |      ▪ (string) varCombinedBudgetSection ► Combined Budget Section                                                       |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                |
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getReport_Form_DataList_BillOfQuantity_LatestVersion(
            $varUserSession, int $varSysBranch_RefID,
            int $varPagination_PageSize = null, int $varPagination_PageShow = null,
            string $varBusinessDocumentNumber = null, string $varDocumentDateStart = null, string $varDocumentDateFinish = null, string $varRequesterName = null, string $varCombinedBudget = null, string $varCombinedBudgetSection = null)
                {
                try {
                    $varReturn =
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                            $varUserSession,
                            \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                                $varUserSession,
                                'SchData-OLTP-Project.Func_GetReport_DataList_BillOfQuantity',
                                [
                                    [$varUserSession, 'bigint'],
                                    [$varSysBranch_RefID, 'bigint'],

                                    [$varPagination_PageSize, 'bigint'],
                                    [$varPagination_PageShow, 'bigint'],

                                    [$varBusinessDocumentNumber, 'varchar'],
                                    [$varDocumentDateStart, 'date'],
                                    [$varDocumentDateFinish, 'date'],
                                    [$varRequesterName, 'varchar'],
                                    [$varCombinedBudget, 'varchar'],
                                    [$varCombinedBudgetSection, 'varchar']
                                ]
                            )
                        );

                    $varReturn['data'] =
                        \App\Helpers\ZhtHelper\General\Helper_Encode::getJSONDecode(
                            $varUserSession,
                            $varReturn['data'][0]['Func_GetReport_DataList_BillOfQuantity']
                        );

                    return
                        $varReturn;
                    }

                catch (\Exception $ex) {
                    return
                        [];
                    }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getReport_Form_DataPickList_BillOfQuantity_LatestVersion                                             |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2026-12-18                                                                                           |
        | ▪ Creation Date   : 2026-12-18                                                                                           |
        | ▪ Description     : Mendapatkan Laporan Form - Daftar Pilihan Tagihan Kuantitas (Bill Of Quantity) Versi Terakhir        |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ▪ (int)    varPagination_PageSize ► Pagination Page Size                                                            |
        |      ▪ (int)    varPagination_PageShow ► Pagination Page Show                                                            |
        |      ------------------------------                                                                                      |
        |      ▪ (string) varBusinessDocumentNumber ► Business Document Number                                                     |
        |      ▪ (string) varDocumentDateStart ► Document Date Start                                                               |
        |      ▪ (string) varDocumentDateFinish ► Document Date Finish                                                             |
        |      ▪ (string) varRequesterName ► Requester Name                                                                        |
        |      ▪ (string) varCombinedBudget ► Combined Budget                                                                      |
        |      ▪ (string) varCombinedBudgetSection ► Combined Budget Section                                                       |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                |
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getReport_Form_DataPickList_BillOfQuantity_LatestVersion(
            $varUserSession, int $varSysBranch_RefID,
            int $varPagination_PageSize = null, int $varPagination_PageShow = null,
            string $varBusinessDocumentNumber = null, string $varDocumentDateStart = null, string $varDocumentDateFinish = null, string $varRequesterName = null, string $varCombinedBudget = null, string $varCombinedBudgetSection = null)
            {
            try {
                $varReturn =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession,
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_GetReport_DataPickList_BillOfQuantity',
                            [
                                [$varUserSession, 'bigint'],
                                [$varSysBranch_RefID, 'bigint'],

                                [$varPagination_PageSize, 'bigint'],
                                [$varPagination_PageShow, 'bigint'],

                                [$varBusinessDocumentNumber, 'varchar'],
                                [$varDocumentDateStart, 'date'],
                                [$varDocumentDateFinish, 'date'],
                                [$varRequesterName, 'varchar'],
                                [$varCombinedBudget, 'varchar'],
                                [$varCombinedBudgetSection, 'varchar']
                            ]
                            )
                        );

                $varReturn['data'] =
                    \App\Helpers\ZhtHelper\General\Helper_Encode::getJSONDecode(
                        $varUserSession,
                        $varReturn['data'][0]['Func_GetReport_DataPickList_BillOfQuantity']
                        );

                return
                     $varReturn;
                }

            catch (\Exception $ex) {
                return
                    [];
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getReport_Form_DataList_CustomerOrder_LatestVersion                                                  |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2026-12-21                                                                                           |
        | ▪ Creation Date   : 2026-12-21                                                                                           |
        | ▪ Description     : Mendapatkan Laporan Form - Daftar Pesanan Pelanggan (Customer Order) Versi Terakhir                  |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ▪ (int)    varPagination_PageSize ► Pagination Page Size                                                            |
        |      ▪ (int)    varPagination_PageShow ► Pagination Page Show                                                            |
        |      ------------------------------                                                                                      |
        |      ▪ (string) varBusinessDocumentNumber ► Business Document Number                                                     |
        |      ▪ (string) varDocumentDateStart ► Business Document Start Date                                                      |
        |      ▪ (string) varDocumentDateFinish ► Business Document Finish Date                                                    |
        |      ▪ (string) varRequesterName ► Requester Name                                                                        |
        |      ▪ (string) varCombinedBudget ► Combined Budget                                                                      |
        |      ▪ (string) varCombinedBudgetSection ► Combined Budget Section                                                       |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                |
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getReport_Form_DataList_CustomerOrder_LatestVersion(
            $varUserSession, int $varSysBranch_RefID,
            int $varPagination_PageSize = null, int $varPagination_PageShow = null,
            string $varBusinessDocumentNumber = null, string $varDocumentDateStart = null, string $varDocumentDateFinish = null, string $varRequesterName = null, string $varCombinedBudget = null, string $varCombinedBudgetSection = null)
                {
                try {
                    $varReturn =
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                            $varUserSession,
                            \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                                $varUserSession,
                                'SchData-OLTP-Project.Func_GetReport_DataList_CustomerOrder',
                                [
                                    [$varUserSession, 'bigint'],
                                    [$varSysBranch_RefID, 'bigint'],

                                    [$varPagination_PageSize, 'bigint'],
                                    [$varPagination_PageShow, 'bigint'],

                                    [$varBusinessDocumentNumber, 'varchar'],
                                    [$varDocumentDateStart, 'date'],
                                    [$varDocumentDateFinish, 'date'],
                                    [$varRequesterName, 'varchar'],
                                    [$varCombinedBudget, 'varchar'],
                                    [$varCombinedBudgetSection, 'varchar']
                                ]
                            )
                        );

                    $varReturn['data'] =
                        \App\Helpers\ZhtHelper\General\Helper_Encode::getJSONDecode(
                            $varUserSession,
                            $varReturn['data'][0]['Func_GetReport_DataList_CustomerOrder']
                        );

                    return
                        $varReturn;
                    }

                catch (\Exception $ex) {
                    return
                        [];
                    }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getReport_Form_DataList_CustomerOrderIncludeBOQ_LatestVersion                                        |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2026-12-29                                                                                           |
        | ▪ Creation Date   : 2026-12-29                                                                                           |
        | ▪ Description     : Mendapatkan Laporan Form - Daftar Pesanan Pelanggan besera Tagihan Kuantitas (Customer Order Include |
        |                     BOQ) Versi Terakhir                                                                                  |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ▪ (int)    varPagination_PageSize ► Pagination Page Size                                                            |
        |      ▪ (int)    varPagination_PageShow ► Pagination Page Show                                                            |
        |      ------------------------------                                                                                      |
        |      ▪ (string) varBusinessDocumentNumber ► Business Document Number                                                     |
        |      ▪ (string) varDocumentDateStart ► Business Document Start Date                                                      |
        |      ▪ (string) varDocumentDateFinish ► Business Document Finish Date                                                    |
        |      ▪ (string) varRequesterName ► Requester Name                                                                        |
        |      ▪ (string) varCombinedBudget ► Combined Budget                                                                      |
        |      ▪ (string) varCombinedBudgetSection ► Combined Budget Section                                                       |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                |
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getReport_Form_DataList_CustomerOrderIncludeBOQ_LatestVersion(
            $varUserSession, int $varSysBranch_RefID,
            int $varPagination_PageSize = null, int $varPagination_PageShow = null,
            string $varBusinessDocumentNumber = null, string $varDocumentDateStart = null, string $varDocumentDateFinish = null, string $varRequesterName = null, string $varCombinedBudget = null, string $varCombinedBudgetSection = null)
                {
                try {
                    $varReturn =
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                            $varUserSession,
                            \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                                $varUserSession,
                                'SchData-OLTP-Project.Func_GetReport_DataList_CustomerOrderIncludeBOQ',
                                [
                                    [$varUserSession, 'bigint'],
                                    [$varSysBranch_RefID, 'bigint'],

                                    [$varPagination_PageSize, 'bigint'],
                                    [$varPagination_PageShow, 'bigint'],

                                    [$varBusinessDocumentNumber, 'varchar'],
                                    [$varDocumentDateStart, 'date'],
                                    [$varDocumentDateFinish, 'date'],
                                    [$varRequesterName, 'varchar'],
                                    [$varCombinedBudget, 'varchar'],
                                    [$varCombinedBudgetSection, 'varchar']
                                ]
                            )
                        );

                    $varReturn['data'] =
                        \App\Helpers\ZhtHelper\General\Helper_Encode::getJSONDecode(
                            $varUserSession,
                            $varReturn['data'][0]['Func_GetReport_DataList_CustomerOrderIncludeBOQ']
                        );

                    return
                        $varReturn;
                    }

                catch (\Exception $ex) {
                    return
                        [];
                    }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getReport_Form_DataPickList_CustomerOrder_LatestVersion                                              |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2026-12-21                                                                                           |
        | ▪ Creation Date   : 2026-12-21                                                                                           |
        | ▪ Description     : Mendapatkan Laporan Form - Daftar Pilihan Pesanan Pelanggan (Customer Order) Versi Terakhir          |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ▪ (int)    varPagination_PageSize ► Pagination Page Size                                                            |
        |      ▪ (int)    varPagination_PageShow ► Pagination Page Show                                                            |
        |      ------------------------------                                                                                      |
        |      ▪ (string) varBusinessDocumentNumber ► Business Document Number                                                     |
        |      ▪ (string) varDocumentDateStart ► Document Date Start                                                               |
        |      ▪ (string) varDocumentDateFinish ► Document Date Finish                                                             |
        |      ▪ (string) varRequesterName ► Requester Name                                                                        |
        |      ▪ (string) varCombinedBudget ► Combined Budget                                                                      |
        |      ▪ (string) varCombinedBudgetSection ► Combined Budget Section                                                       |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                |
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getReport_Form_DataPickList_CustomerOrder_LatestVersion(
            $varUserSession, int $varSysBranch_RefID,
            int $varPagination_PageSize = null, int $varPagination_PageShow = null,
            string $varBusinessDocumentNumber = null, string $varDocumentDateStart = null, string $varDocumentDateFinish = null, string $varRequesterName = null, string $varCombinedBudget = null, string $varCombinedBudgetSection = null)
            {
            try {
                $varReturn =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession,
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_GetReport_DataPickList_CustomerOrder',
                            [
                                [$varUserSession, 'bigint'],
                                [$varSysBranch_RefID, 'bigint'],

                                [$varPagination_PageSize, 'bigint'],
                                [$varPagination_PageShow, 'bigint'],

                                [$varBusinessDocumentNumber, 'varchar'],
                                [$varDocumentDateStart, 'date'],
                                [$varDocumentDateFinish, 'date'],
                                [$varRequesterName, 'varchar'],
                                [$varCombinedBudget, 'varchar'],
                                [$varCombinedBudgetSection, 'varchar']
                            ]
                            )
                        );

                $varReturn['data'] =
                    \App\Helpers\ZhtHelper\General\Helper_Encode::getJSONDecode(
                        $varUserSession,
                        $varReturn['data'][0]['Func_GetReport_DataPickList_CustomerOrder']
                        );

                return
                     $varReturn;
                }

            catch (\Exception $ex) {
                return
                    [];
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getReport_Form_DataPickList_CustomerOrderIncludeBOQ_LatestVersion                                    |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2026-12-29                                                                                           |
        | ▪ Creation Date   : 2026-12-29                                                                                           |
        | ▪ Description     : Mendapatkan Laporan Form - Daftar Pilihan Pesanan Pelanggan besera Tagihan Kuantitas (Customer Order |
        |                     Include BOQ) Versi Terakhir                                                                          |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ▪ (int)    varPagination_PageSize ► Pagination Page Size                                                            |
        |      ▪ (int)    varPagination_PageShow ► Pagination Page Show                                                            |
        |      ------------------------------                                                                                      |
        |      ▪ (string) varBusinessDocumentNumber ► Business Document Number                                                     |
        |      ▪ (string) varDocumentDateStart ► Document Date Start                                                               |
        |      ▪ (string) varDocumentDateFinish ► Document Date Finish                                                             |
        |      ▪ (string) varRequesterName ► Requester Name                                                                        |
        |      ▪ (string) varCombinedBudget ► Combined Budget                                                                      |
        |      ▪ (string) varCombinedBudgetSection ► Combined Budget Section                                                       |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                |
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getReport_Form_DataPickList_CustomerOrderIncludeBOQ_LatestVersion(
            $varUserSession, int $varSysBranch_RefID,
            int $varPagination_PageSize = null, int $varPagination_PageShow = null,
            string $varBusinessDocumentNumber = null, string $varDocumentDateStart = null, string $varDocumentDateFinish = null, string $varRequesterName = null, string $varCombinedBudget = null, string $varCombinedBudgetSection = null)
            {
            try {
                $varReturn =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession,
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_GetReport_DataPickList_CustomerOrderIncludeBOQ',
                            [
                                [$varUserSession, 'bigint'],
                                [$varSysBranch_RefID, 'bigint'],

                                [$varPagination_PageSize, 'bigint'],
                                [$varPagination_PageShow, 'bigint'],

                                [$varBusinessDocumentNumber, 'varchar'],
                                [$varDocumentDateStart, 'date'],
                                [$varDocumentDateFinish, 'date'],
                                [$varRequesterName, 'varchar'],
                                [$varCombinedBudget, 'varchar'],
                                [$varCombinedBudgetSection, 'varchar']
                            ]
                            )
                        );

                $varReturn['data'] =
                    \App\Helpers\ZhtHelper\General\Helper_Encode::getJSONDecode(
                        $varUserSession,
                        $varReturn['data'][0]['Func_GetReport_DataPickList_CustomerOrderIncludeBOQ']
                        );

                return
                     $varReturn;
                }

            catch (\Exception $ex) {
                return
                    [];
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getReport_Form_DocumentForm_BillOfQuantity                                                           |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000001                                                                                       |
        | ▪ Last Update     : 2025-08-01                                                                                           |
        | ▪ Creation Date   : 2022-06-15                                                                                           |
        | ▪ Description     : Mendapatkan Laporan Form - Form Dokumen Tagihan Kuantitas (Bill Of Quantity)                         |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ▪ (int)    varSysID ► Record ID                                                                                     |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                |
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getReport_Form_DocumentForm_BillOfQuantity(
            $varUserSession, int $varSysBranch_RefID,
            int $varSysID)
            {
            try {
                $varReturn =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession,
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_GetReport_DocForm_BillOfQuantity',
                            [
                                [$varUserSession, 'bigint'],
                                [$varSysBranch_RefID, 'bigint' ],

                                [$varSysID, 'bigint' ]
                            ]
                            )
                        );

                $varReturn['data'] =
                    \App\Helpers\ZhtHelper\General\Helper_Encode::getJSONDecode(
                        $varUserSession,
                        $varReturn['data'][0]['Func_GetReport_DocForm_BillOfQuantity']
                        );

                return
                    $varReturn;
                }

            catch (\Exception $ex) {
                return [];
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getReport_Form_DocumentForm_CustomerOrder                                                            |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000001                                                                                       |
        | ▪ Last Update     : 2025-08-01                                                                                           |
        | ▪ Creation Date   : 2022-06-15                                                                                           |
        | ▪ Description     : Mendapatkan Laporan Form - Form Dokumen Pesanan Pelanggan (Customer Order)                           |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ▪ (int)    varSysID ► Record ID                                                                                     |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                |
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getReport_Form_DocumentForm_CustomerOrder(
            $varUserSession, int $varSysBranch_RefID,
            int $varSysID)
            {
            try {
                $varReturn =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession,
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_GetReport_DocForm_CustomerOrder',
                            [
                                [$varUserSession, 'bigint'],
                                [$varSysBranch_RefID, 'bigint' ],

                                [$varSysID, 'bigint' ]
                            ]
                            )
                        );

                $varReturn['data'] =
                    \App\Helpers\ZhtHelper\General\Helper_Encode::getJSONDecode(
                        $varUserSession,
                        $varReturn['data'][0]['Func_GetReport_DocForm_CustomerOrder']
                        );

                return
                    $varReturn;
                }

            catch (\Exception $ex) {
                return [];
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getReport_Form_DocumentForm_CustomerOrderIncludeBOQ                                                  |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000001                                                                                       |
        | ▪ Last Update     : 2025-08-01                                                                                           |
        | ▪ Creation Date   : 2022-06-15                                                                                           |
        | ▪ Description     : Mendapatkan Laporan Form - Form Dokumen Pesanan Pelanggan beserta Tagihan Kuantitas (Customer Order  |
        |                     IncludeBOQ)                                                                                          |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ------------------------------                                                                                      |
        |      ▪ (int)    varSysID ► Record ID                                                                                     |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                |
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getReport_Form_DocumentForm_CustomerOrderIncludeBOQ(
            $varUserSession, int $varSysBranch_RefID,
            int $varSysID)
            {
            try {
                $varReturn =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession,
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_GetReport_DocForm_CustomerOrderIncludeBOQ',
                            [
                                [$varUserSession, 'bigint'],
                                [$varSysBranch_RefID, 'bigint' ],

                                [$varSysID, 'bigint' ]
                            ]
                            )
                        );

                $varReturn['data'] =
                    \App\Helpers\ZhtHelper\General\Helper_Encode::getJSONDecode(
                        $varUserSession,
                        $varReturn['data'][0]['Func_GetReport_DocForm_CustomerOrderIncludeBOQ']
                        );

                return
                    $varReturn;
                }

            catch (\Exception $ex) {
                return [];
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getReport_Form_Resume_ProjectProgress                                                                |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2026-09-28                                                                                           |
        | ▪ Creation Date   : 2026-09-28                                                                                           |
        | ▪ Description     : Mendapatkan Laporan Resume - Kemajuan Proyek                                                         |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ▪ (int)    varSysID ► Record ID                                                                                     |
        |      ▪ (string) varEffectiveTimeStampTZ ► Effective TimeStampTZ                                                          |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                |
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getReport_Form_Resume_ProjectProgress(
            $varUserSession, int $varSysBranch_RefID,
            int $varSysID,
            string $varEffectiveTimeStampTZ = null)
            {
            try {
                $varReturn =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession,
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_GetReport_Resume_ProjectProgress',
                            [
                                [$varUserSession, 'bigint'],
                                [$varSysBranch_RefID, 'bigint'],
                                [$varSysID, 'bigint'],

                                [$varEffectiveTimeStampTZ, 'timestamptz']
                            ]
                            )
                        );

                $varReturn['data'] = 
                    \App\Helpers\ZhtHelper\General\Helper_Encode::getJSONDecode(
                        $varUserSession,
                        $varReturn['data'][0]['Func_GetReport_Resume_ProjectProgress']
                        );

                return
                     $varReturn;
                }

            catch (\Exception $ex) {
                return
                    [];
                }
            }


        /*
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Method Name     : getReport_Form_Resume_ProjectSchedule                                                                |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Version         : 1.0000.0000000                                                                                       |
        | ▪ Last Update     : 2026-11-30                                                                                           |
        | ▪ Creation Date   : 2026-11-30                                                                                           |
        | ▪ Description     : Mendapatkan Laporan Resume - Jadwal Proyek                                                           |
        +--------------------------------------------------------------------------------------------------------------------------+
        | ▪ Input Variable  :                                                                                                      |
        |      ▪ (mixed)  varUserSession ► User Session                                                                            |
        |      ▪ (int)    varSysBranch_RefID ► Branch ID                                                                           |
        |      ▪ (int)    varSysID ► Record ID                                                                                     |
        | ▪ Output Variable :                                                                                                      |
        |      ▪ (array)  varReturn                                                                                                |
        +--------------------------------------------------------------------------------------------------------------------------+
        */
        public function getReport_Form_Resume_ProjectSchedule(
            $varUserSession, int $varSysBranch_RefID,
            int $varSysID)
            {
            try {
                $varReturn =
                    \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getQueryExecution(
                        $varUserSession,
                        \App\Helpers\ZhtHelper\Database\Helper_PostgreSQL::getBuildStringLiteral_StoredProcedure(
                            $varUserSession,
                            'SchData-OLTP-Project.Func_GetReport_Resume_ProjectSchedule',
                            [
                                [$varUserSession, 'bigint'],
                                [$varSysBranch_RefID, 'bigint'],
                                [$varSysID, 'bigint']
                            ]
                            )
                        );

                $varReturn['data'] = 
                    \App\Helpers\ZhtHelper\General\Helper_Encode::getJSONDecode(
                        $varUserSession,
                        $varReturn['data'][0]['Func_GetReport_Resume_ProjectSchedule']
                        );

                return
                     $varReturn;
                }

            catch (\Exception $ex) {
                return
                    [];
                }
            }


        }
    }