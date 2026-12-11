<?php

namespace App\Services\Document;

class DocumentTypeMapper
{
    public static function formatResponse($value)
    {
        return $newFormat = match ($value) {
            0 => 'No',
            1 => 'Yes',
            default => null
        };
    }

    public static function formatText($text)
    {
        $result = strtolower($text);
        $result = str_replace("_", " ", $result);
        $result = ucwords($result);

        if ($text == "PERMANENT" || $text == "RENT") {
            $resultRefID = match ($text) {
                "RENT" => 0,
                default => 1,
            };
        } else {
            $resultRefID = match ($text) {
                "PURCHASE_ORDER" => 0,
                "INTERNAL_USE" => 1,
                default => 2,
            };
        }

        return [
            'id' => $resultRefID,
            'text' => $result
        ];
    }

    public static function getApiConfig(string $documentType, int $referenceId): ?array
    {
        $mapping = [
            'Advance Form' => [
                'key' => 'transaction.read.dataList.finance.getAdvanceDetail',
                'parameter' => ['advance_RefID' => (int) $referenceId]
            ],
            'Advance Settlement Form' => [
                'key' => 'transaction.read.dataList.finance.getAdvanceSettlementDetail',
                'parameter' => ['advanceSettlement_RefID' => (int) $referenceId]
            ],
            'Budget Form' => [
                'key' => '',
                'parameter' => [],
                'businessDocument_RefID' => (int) 74000000021494,
            ],
            'Credit Note Form' => [
                'key' => 'transaction.read.dataList.finance.getCreditNoteDetail',
                'parameter' => ['creditNote_RefID' => (int) $referenceId]
            ],
            'Customer Order & Budget Form' => [
                'key' => '',
                'parameter' => [],
                'businessDocument_RefID' => (int) 74000000021494
            ],
            'Debit Note Form' => [
                'key' => 'transaction.read.dataList.finance.getDebitNoteDetail',
                'parameter' => ['debitNote_RefID' => (int) $referenceId]
            ],
            'Delivery Order Form' => [
                'key' => 'transaction.read.dataList.supplyChain.getDeliveryOrderDetail',
                'parameter' => ['deliveryOrder_RefID' => (int) $referenceId],
            ],
            'General Journal Form' => [
                'key' => '',
                'parameter' => [],
                'businessDocument_RefID' => (int) 74000000021494,
            ],
            'Journal Form' => [
                'key' => '',
                'parameter' => [],
                'businessDocument_RefID' => (int) 74000000021494,
            ],
            'Loan Form' => [
                'key' => 'transaction.read.dataList.finance.getLoanDetail',
                'parameter' => ['loan_RefID' => (int) $referenceId]
            ],
            'Loan Settlement Form' => [
                'key' => 'transaction.read.dataList.finance.getLoanSettlementDetail',
                'parameter' => ['loanSettlement_RefID' => (int) $referenceId],
            ],
            'Modify Budget Form' => [
                'key' => '',
                'parameter' => [],
                'businessDocument_RefID' => (int) 74000000021494,
            ],
            'Material Disposal Form' => [
                'key' => '',
                'parameter' => [],
                'businessDocument_RefID' => (int) 74000000021494,
            ],
            'Payment Instruction Form' => [
                'key' => 'transaction.read.dataList.finance.getPaymentInstructionDetail',
                'parameter' => ['paymentInstruction_RefID' => (int) $referenceId]
            ],
            'Person Business Trip Form' => [
                'key' => 'transaction.read.dataList.humanResource.getPersonBusinessTripDetail',
                'parameter' => ['personBusinessTrip_RefID' => (int) $referenceId],
            ],
            'Person Business Trip Settlement Form' => [
                'key' => 'transaction.read.dataList.humanResource.getPersonBusinessTripSettlementDetail',
                'parameter' => ['personBusinessTrip_RefID' => (int) $referenceId]
            ],
            'Product Form' => [
                'key' => '',
                'parameter' => [],
                'businessDocument_RefID' => (int) 74000000021494,
            ],
            'Purchase Order Form' => [
                'key' => 'transaction.read.dataList.supplyChain.getPurchaseOrderDetail',
                'parameter' => ['purchaseOrder_RefID' => (int) $referenceId],
            ],
            'Purchase Requisition Form' => [
                'key' => 'transaction.read.dataList.supplyChain.getPurchaseRequisitionDetail',
                'parameter' => ['purchaseRequisition_RefID' => (int) $referenceId],
            ],
            'Reimbursement Form' => [
                'key' => 'transaction.read.dataList.finance.getReimbursementDetail',
                'parameter' => ['reimbursement_RefID' => (int) $referenceId],
            ],
            'Sales Invoice Form' => [
                'key' => '',
                'parameter' => [],
                'businessDocument_RefID' => (int) 74000000021494,
            ],
            'Sallary Allocation Form' => [
                'key' => '',
                'parameter' => [],
                'businessDocument_RefID' => (int) 74000000021494,
            ],
            'Customer Order Form' => [
                'key' => 'transaction.read.dataList.customerRelation.getSalesContractDetail',
                'parameter' => ['salesContract_RefID' => (int) $referenceId]
            ],
            'Stock Opname Form' => [
                'key' => '',
                'parameter' => [],
                'businessDocument_RefID' => (int) 74000000021494,
            ],
            'Supplier Form' => [
                'key' => '',
                'parameter' => [],
                'businessDocument_RefID' => (int) 74000000021494,
            ],
            'Tax Recon Form' => [
                'key' => '',
                'parameter' => [],
                'businessDocument_RefID' => (int) 74000000021494,
            ],
            'Timesheet Form' => [
                'key' => 'transaction.read.dataList.humanResource.getPersonWorkTimeSheetActivity',
                'parameter' => ['personWorkTimeSheet_RefID' => (int) $referenceId],
                'businessDocument_RefID' => (int) 74000000021491,
            ],
            'Warehouse Inbound Order Form' => [
                'key' => 'transaction.read.dataList.supplyChain.getWarehouseInboundOrderDetail',
                'parameter' => ['warehouseInboundOrder_RefID' => (int) $referenceId]
            ],
            'Warehouse Outbound Order Form' => [
                'key' => 'transaction.read.dataList.supplyChain.getWarehouseOutboundOrderDetail',
                'parameter' => ['warehouseOutboundOrder_RefID' => (int) $referenceId]
            ],
        ];

        return $mapping[$documentType] ?? null;
    }

    public static function formatData(string $documentType, array $dataDetail): ?array
    {
        $mapping = [
            'Advance Form' => [
                'dataHeader' => [
                    'advance_RefID' => $dataDetail['advance_RefID'] ?? '-',
                    'advanceNumber' => $dataDetail['businessDocumentNumber'] ?? '-',
                    'date' => $dataDetail['date'] ?? '-',
                    'currency' => $dataDetail['productUnitPriceCurrencyISOCode'] ?? '-',
                    'budgetCode' => $dataDetail['combinedBudgetCode'] ?? null,
                    'budgetName' => $dataDetail['combinedBudgetName'] ?? null,
                    'subBudgetCode' => $dataDetail['combinedBudgetSectionCode'] ?? null,
                    'subBudgetName' => $dataDetail['combinedBudgetSectionName'] ?? null,
                    'fileID' => $dataDetail['log_FileUpload_Pointer_RefID'] ?? null,
                    'dateUpdate' => $dataDetail['dateUpdate'] ?? null,
                    'requesterName' => $dataDetail['requesterWorkerName'] ?? '-',
                    'beneficiaryName' => $dataDetail['beneficiaryWorkerName'] ?? '-',
                    'bankName' => $dataDetail['beneficiaryBankAcronym'] ?? '-',
                    'accountName' => $dataDetail['beneficiaryBankAccountName'] ?? '',
                    'accountNumber' => $dataDetail['beneficiaryBankAccountNumber'] ?? '',
                ],
                'textAreaFields' => [
                    'title' => 'Remark',
                    'text' => $dataDetail['remarks'] ?? '-',
                ],
                'components' => [
                    'detail' => 'Components.AdvanceDetailDocument',
                    'headerRevision' => 'Components.AdvanceDetailDocumentHeaderRevision',
                    'revision' => 'Components.AdvanceDetailDocumentRevision',
                    'table' => 'Components.AdvanceDetailDocumentTable',
                ],
                'resubmit' => [
                    'url' => "AdvanceRequest.edit",
                    'name' => 'modal_advance_id',
                    'value' => $dataDetail['advance_RefID'] ?? '-',
                ],
                'transactionType' => 'ADVANCE REQUEST',
                'businessDocument_RefID' => $dataDetail['businessDocument_RefID'] ?? '',
            ],
            'Advance Settlement Form' => [
                'dataHeader' => [
                    'advanceSettlement_RefID' => $dataDetail['advanceSettlement_RefID'] ?? '-',
                    'advanceNumber' => $dataDetail['documentNumber'] ?? '-',
                    'beneficiaryName' => $dataDetail['beneficiaryName'] ?? '-',
                    'bankName' => $dataDetail['bankNameAcronym'] ?? '-',
                    'bankAccount' => $dataDetail['bankAccount'] ?? '-',
                    'budgetCode' => $dataDetail['combinedBudgetCode'] ?? null,
                    'budgetName' => $dataDetail['combinedBudgetName'] ?? null,
                    'subBudgetCode' => $dataDetail['combinedBudgetSectionCode'] ?? null,
                    'subBudgetName' => $dataDetail['combinedBudgetSectionName'] ?? null,
                    'fileID' => $dataDetail['log_FileUpload_Pointer_RefID'] ?? null,
                    'dateUpdate' => $dataDetail['dateUpdate'] ?? null,
                ],
                'components' => [
                    'detail' => 'Components.AdvanceSettlementDocument',
                    'headerRevision' => 'Components.AdvanceSettlementDocumentHeaderRevision',
                    'revision' => 'Components.AdvanceSettlementDocumentRevision',
                    'table' => 'Components.AdvanceSettlementDocumentTable',
                ],
                'textAreaFields' => [
                    'title' => 'Remark',
                    'text' => $dataDetail['remarks'] ?? '-',
                ],
                'resubmit' => [
                    'url' => 'AdvanceSettlement.RevisionAdvanceSettlementIndex',
                    'name' => 'advance_settlement_id',
                    'value' => $dataDetail['advanceSettlement_RefID'] ?? '-',
                ],
                'transactionType' => 'ADVANCE SETTLEMENT',
                'businessDocument_RefID' => $dataDetail['businessDocument_RefID'] ?? '-',
            ],
            'Budget Form' => [
                'dataHeader' => [
                    'date' => null,
                    'dateUpdate' => null,
                ],
                'components' => [
                    'detail' => 'Components.BudgetDetailDocument',
                    'table' => 'Components.BudgetDetailDocumentTable',
                    'headerRevision' => 'Components.BudgetDetailDocumentHeaderRevision',
                    'revision' => 'Components.BudgetDetailDocumentRevision',
                ],
                'resubmit' => [
                    'url' => 'Budget.RevisionBudget',
                    'name' => '',
                    'value' => '-'
                ],
                'transactionType' => 'BUDGET',
                'businessDocument_RefID' => '',
            ],
            'Credit Note Form' => [
                'dataHeader' => [
                    'cnNumber' => $dataDetail['BusinessDocumentNumber'] ?? '',
                    'date' => $dataDetail['Date'] ?? '',
                    'dateUpdate' => $dataDetail['DateUpdate'] ?? null,
                    'fileID' => $dataDetail['Log_FileUpload_Pointer_RefID'] ?? null,
                    'budgetCode' => $dataDetail['CombinedBudgetCode'] ?? '',
                    'budgetName' => $dataDetail['CombinedBudgetName'] ?? '',
                    'subBudgetCode' => $dataDetail['CombinedBudgetSectionCode'] ?? '',
                    'subBudgetName' => $dataDetail['CombinedBudgetSectionName'] ?? '',
                    'customerCode' => $dataDetail['CustomerCode'] ?? '',
                    'customerName' => $dataDetail['CustomerName'] ?? '',
                ],
                'textAreaFields' => [
                    'title' => 'Remark',
                    'text' => $dataDetail['Remarks'] ?? '-',
                ],
                'components' => [
                    'detail' => 'Components.CreditNoteDetailDocument',
                    'revision' => 'Components.CreditNoteDocumentRevision',
                    'table' => 'Components.CreditNoteDetailDocumentTable',
                ],
                'resubmit' => [
                    'url' => 'CreditNote.RevisionCreditNote',
                    'name' => 'creditNote_RefID',
                    'value' => $dataDetail['Sys_ID_Header'] ?? '-'
                ],
                'transactionType' => 'CREDIT NOTE',
                'businessDocument_RefID' => $dataDetail['BusinessDocument_RefID'] ?? '',
            ],
            'Customer Order & Budget Form' => [
                'dataHeader' => [
                    'date' => date('Y-m-d'),
                    'dateUpdate' => '',
                    'budgetCode' => 'Q000062',
                    'budgetName' => 'XL Microcell 2007',
                    'fileID' => null
                ],
                'components' => [
                    'detail' => 'Components.CombinedCustomerOrderBudgetDetailDocument',
                    'table' => 'Components.CombinedCustomerOrderBudgetDetailDocumentTable',
                    'additional_two' => 'Components.CombinedCustomerOrderBudgetDetailDocumentTimelineTable',
                ],
                'resubmit' => [
                    'url' => '',
                    'name' => '',
                    'value' => ''
                ],
                'transactionType' => 'Combined Customer Order & Budget',
                'businessDocument_RefID' => '',
            ],
            'Debit Note Form' => [
                'dataHeader' => [
                    'dnNumber' => $dataDetail['BusinessDocumentNumber'] ?? '',
                    'date' => $dataDetail['Date'] ?? '',
                    'dateUpdate' => $dataDetail['DateUpdate'] ?? null,
                    'budgetCode' => $dataDetail['CombinedBudgetCode'] ?? '',
                    'budgetName' => $dataDetail['CombinedBudgetName'] ?? '',
                    'subBudgetCode' => $dataDetail['CombinedBudgetSectionCode'] ?? '',
                    'subBudgetName' => $dataDetail['CombinedBudgetSectionName'] ?? '',
                    'customerCode' => $dataDetail['PartnerCode'] ?? '',
                    'customerName' => $dataDetail['PartnerName'] ?? '',
                    'fileID' => $dataDetail['Log_FileUpload_Pointer_RefID'] ?? null,
                ],
                'textAreaFields' => [
                    'title' => 'Remark',
                    'text' => $dataDetail['Remarks'] ?? '-',
                ],
                'components' => [
                    'detail' => 'Components.DebitNoteDetailDocument',
                    'revision' => 'Components.DebitNoteDocumentRevision',
                    'table' => 'Components.DebitNoteDetailDocumentTable',
                ],
                'resubmit' => [
                    'url' => 'DebitNote.RevisionDebitNote',
                    'name' => 'debit_note_id',
                    'value' => $dataDetail['Sys_ID_Header'] ?? '-',
                ],
                'transactionType' => 'DEBIT NOTE',
                'businessDocument_RefID' => $dataDetail['BusinessDocument_RefID'] ?? '',
            ],
            'Delivery Order Form' => [
                'dataHeader' => [
                    'deliveryOrderRefID' => $dataDetail['deliveryOrder_RefID'] ?? '',
                    'doNumber' => $dataDetail['documentNumber'] ?? '-',
                    'type' => self::formatText($dataDetail['type'] ?? null),
                    'date' => $dataDetail['sys_Data_Entry_DateTimeTZ'] ?? null,
                    'dateUpdate' => $dataDetail['sys_Data_Edit_DateTimeTZ'] ?? null,
                    'deliveryFrom' => $dataDetail['deliveryFrom_NonRefID']['Address'] ?? '-',
                    'deliveryTo' => $dataDetail['deliveryTo_NonRefID']['Address'] ?? '-',
                    'budgetCode' => $dataDetail['combinedBudgetCode'] ?? null,
                    'budgetName' => $dataDetail['combinedBudgetName'] ?? null,
                    'subBudgetCode' => $dataDetail['combinedBudgetSectionCode'] ?? null,
                    'subBudgetName' => $dataDetail['combinedBudgetSectionName'] ?? null,
                    'requesterName' => $dataDetail['stockMovementRequesterName'] ?? null,
                    'status' => self::formatText($dataDetail['stockMovementStatus'] ?? null),
                    'requesterPosition' => $dataDetail['stockMovementRequesterPosition'] ?? null,
                    'fileID' => $dataDetail['log_FileUpload_Pointer_RefID'] ?? null,
                    'transporterName' => $dataDetail['transporterName'] ?? '-',
                    'transporterContactPerson' => $dataDetail['transporterContactPerson'] ?? '-',
                    'transporterPhone' => $dataDetail['transporterPhone'] ?? '-',
                    'transporterHandphone' => $dataDetail['transporterHandphone'] ?? '-',
                    'transporterFax' => $dataDetail['transporterFax'] ?? '-',
                    'transporterAddress' => $dataDetail['transporterAddress'] ?? '-',
                ],
                'textAreaFields' => [
                    'title' => 'Remark',
                    'text' => $dataDetail['remarks'] ?? '-',
                ],
                'components' => [
                    'detail' => 'Components.DeliveryOrderDetailDocument',
                    'table' => 'Components.DeliveryOrderDetailDocumentTable',
                    'headerRevision' => 'Components.DeliveryOrderDetailDocumentHeaderRevision',
                    'revision' => 'Components.DeliveryOrderDetailDocumentRevision',
                ],
                'resubmit' => [
                    'url' => 'DeliveryOrder.RevisionDeliveryOrderIndex',
                    'name' => 'do_RefID',
                    'value' => $dataDetail['deliveryOrder_RefID'] ?? ''
                ],
                'transactionType' => 'DELIVERY ORDER',
                'businessDocument_RefID' => $dataDetail['businessDocument_RefID'] ?? '',
            ],
            'General Journal Form' => [
                'dataHeader' => [
                    'dateUpdate' => null,
                    'type' => 'Posting', // Settlement, Adjustment, Fixed Asset, Posting
                ],
                // 'textAreaFields'    => [
                //     'title'         => 'Notes',
                //     'text'          => '-',
                // ],
                'components' => [
                    'detail' => 'Components.GeneralJournalDetailDocument',
                    'table' => 'Components.GeneralJournalDetailDocumentTable',
                ],
                'resubmit' => [
                    'url' => '',
                    'name' => '',
                    'value' => ''
                ],
                'transactionType' => 'GENERAL JOURNAL',
                'businessDocument_RefID' => '',
            ],
            'Journal Form' => [
                'dataHeader' => [
                    'dateUpdate' => null
                ],
                // 'textAreaFields'    => [
                //     'title'         => 'Notes',
                //     'text'          => '-',
                // ],
                'components' => [
                    'detail' => 'Components.JournalDetailDocument',
                    'table' => 'Components.JournalDetailDocumentTable',
                ],
                'resubmit' => [
                    'url' => '',
                    'name' => '',
                    'value' => ''
                ],
                'transactionType' => 'CASH & BANK',
                'businessDocument_RefID' => '',
            ],
            'Loan Form' => [
                'dataHeader' => [
                    'loanNumber' => $dataDetail['BusinessDocumentNumber'] ?? '-',
                    'budgetCode' => $dataDetail['CombinedBudgetCode'] ?? '-',
                    'budgetName' => $dataDetail['CombinedBudgetName'] ?? '-',
                    'loanType' => $dataDetail['LoanType'] ?? '-',
                    'creditors' => $dataDetail['CreditorName'] ?? '-',
                    'debitor' => $dataDetail['DebitorName'] ?? '-',
                    'currency' => $dataDetail['CurrencyName'] ?? '-',
                    'bankName' => $dataDetail['BankCode'] ?? '-',
                    'bankAccount' => $dataDetail['BankAccountNumber'] ?? '-',
                    'loanDate' => $dataDetail['LoanDate'] ?? '-',
                    'coaCode' => $dataDetail['COA_Code'] ?? '-',
                    'coaName' => $dataDetail['COA_Name'] ?? '-',
                    'principalLoan' => $dataDetail['PrincipleLoan'] ?? 0,
                    'lendingRate' => $dataDetail['LendingRate'] ?? 0,
                    'loanTerm' => $dataDetail['LoanTerm'] ?? 0,
                    'loanTotal' => $dataDetail['TotalLoan'] ?? 0,
                    'date' => $dataDetail['Date'] ?? null,
                    'dateUpdate' => $dataDetail['DateUpdate'] ?? null
                ],
                'textAreaFields' => [
                    'title' => 'Remark',
                    'text' => $dataDetail['Notes'] ?? '-',
                ],
                'components' => [
                    'detail' => 'Components.LoanDetailDocument',
                    'headerRevision' => 'Components.LoanDetailDocumentHeaderRevision',
                    'revision' => 'Components.LoanDetailDocumentRevision'
                ],
                'resubmit' => [
                    'url' => 'Loan.RevisionLoan',
                    'name' => 'modal_loan_id',
                    'value' => $dataDetail['Loan_RefID'] ?? ''
                ],
                'transactionType' => 'LOAN',
                'businessDocument_RefID' => $dataDetail['BusinessDocument_RefID'] ?? '',
            ],
            'Loan Settlement Form' => [
                'dataHeader' => [
                    'dateUpdate' => $dataDetail['DateUpdate'] ?? null,
                    'loanSettlementNumber' => $dataDetail['BusinessDocumentNumber'] ?? '-',
                    'loanNumber' => $dataDetail['Reference_Name'] ?? '-',
                    'loanType' => $dataDetail['LoanType'] ?? '-',
                    'budgetCode' => $dataDetail['CombinedBudgetCode'] ?? '',
                    'budgetName' => $dataDetail['CombinedBudgetName'] ?? '',
                    'loanPrincipal' => $dataDetail['PrincipleLoan'] ?? 0,
                    'lendingRate' => $dataDetail['LendingRate'] ?? 0,
                    'loanTerm' => $dataDetail['LoanTerm'] ?? 0,
                    'loanTotal' => $dataDetail['LoanTotal'] ?? 0,
                    'currency' => $dataDetail['ISOCode'] ?? '-',
                    'creditor' => $dataDetail['CreditorName'] ?? '-',
                    'debitor' => $dataDetail['DebitorName'] ?? '-',
                    'bankCode' => $dataDetail['BankCode'] ?? '-',
                    'accountNumber' => $dataDetail['BankAccountNumber'] ?? '-',
                    'accountName' => $dataDetail['BankAccountName'] ?? '-',
                    'settlementValue' => $dataDetail['PrincipleSettlement'] ?? 0,
                    'penaltyValue' => $dataDetail['PenaltySettlement'] ?? 0,
                    'interestValue' => $dataDetail['InterestSettlement'] ?? 0,
                    'coaPenaltyCode' => $dataDetail['COA_Penalty_Code'] ?? '',
                    'coaPenaltyName' => $dataDetail['COA_Penalty_Name'] ?? '',
                    'coaInterestCode' => $dataDetail['COA_Interest_Code'] ?? '',
                    'coaInterestName' => $dataDetail['COA_Interest_Name'] ?? ''
                ],
                'textAreaFields' => [
                    'title' => 'Remark',
                    'text' => $dataDetail['Notes'] ?? '-'
                ],
                'components' => [
                    'detail' => 'Components.LoanSettlementDetailDocument',
                    'headerRevision' => 'Components.LoanSettlementDetailDocumentHeaderRevision',
                    'additional_two' => 'Components.LoanSettlementDetailDocumentTable',
                    'revision' => 'Components.LoanSettlementDetailDocumentRevision'
                ],
                'resubmit' => [
                    'url' => 'LoanSettlement.RevisionLoanSettlement',
                    'name' => 'modal_loan_settlement_id',
                    'value' => $dataDetail['LoanSettlement_RefID'] ?? ''
                ],
                'transactionType' => 'LOAN SETTLEMENT',
                'businessDocument_RefID' => $dataDetail['BusinessDocument_RefID'] ?? ''
            ],
            'Modify Budget Form' => [
                'components' => [
                    'customDetail' => 'Components.ModifyBudget',
                ],
                'resubmit' => [
                    'url' => '',
                    'name' => '',
                    'value' => ''
                ],
                'transactionType' => 'MODIFY BUDGET',
                'businessDocument_RefID' => '',
            ],
            'Material Disposal Form' => [
                'dataHeader' => [
                    'dateUpdate' => null,
                    'date' => '2025-09-29 15:49:00.113 +0700',
                    'type' => 'ALL',
                    'warehouseName' => 'WH-MAPG - Head Office - Gudang Mampang',
                ],
                'components' => [
                    'detail' => 'Components.MaterialDisposalDetailDocument',
                    'additional' => 'Components.MaterialDisposalDetailDocumentTable',
                    'table' => 'Components.MaterialDisposalCardDetailDocument'
                ],
                'resubmit' => [
                    'url' => '',
                    'name' => '',
                    'value' => ''
                ],
                'transactionType' => 'MATERIAL DISPOSAL',
                'businessDocument_RefID' => '',
            ],
            'Payment Instruction Form' => [
                'dataHeader' => [
                    'documentNumber' => $dataDetail['documentNumber'] ?? null,
                    'date' => $dataDetail['date'] ?? null,
                    'dateUpdate' => $dataDetail['dateUpdate'] ?? null, // null or '2025-09-29 15:49:00.113 +0700'
                    'poNumber' => $dataDetail['po_Number'] ?? '-',
                    'currency' => $dataDetail['currencySymbol'] ?? null,
                    'supplierCode' => $dataDetail['supplierCode'] ?? null,
                    'supplierName' => $dataDetail['supplierName'] ?? null,
                    'supplierInvoiceNumber' => $dataDetail['supplierInvoiceNumber'] ?? null,
                    'supplierBankName' => $dataDetail['supplierBank_Name'] ?? null, // PAYMENT TO
                    'supplierBankAccount' => $dataDetail['supplierBank_Account'] ?? null, // PAYMENT TO
                    'supplierBankAccountName' => $dataDetail['supplierBank_AccountName'] ?? null, // PAYMENT TO
                    'receiptInvoiceOrigin' => self::formatResponse($dataDetail['receiptStatus'] ?? null),
                    'contractPOSigned' => self::formatResponse($dataDetail['contractStatus'] ?? null),
                    'VATOrigin' => self::formatResponse($dataDetail['vatStatus'] ?? null),
                    'VATValue' => $dataDetail['vatValue'] ?? null,
                    'VATNumber' => $dataDetail['vatNumber'] ?? null,
                    'FATPATDOOrigin' => self::formatResponse($dataDetail['fatPatDoStatus'] ?? null),
                    'asset' => self::formatResponse($dataDetail['assetStatus'] ?? null),
                    'category' => $dataDetail['assetCategory'] ?? null,
                    'depreciationMethod' => $dataDetail['depreciationMethod'] ?? null,
                    'depreciationRate' => $dataDetail['depreciationRate'] ?? null,
                    'depreciationYears' => $dataDetail['depreciationYears'] ?? null,
                    'depreciationCOACode' => $dataDetail['depreciationCOA_Code'] ?? null,
                    'depreciationCOAName' => $dataDetail['depreciationCOA_Name'] ?? null,
                    'deduction' => $dataDetail['deduction'] ?? null,
                    'assetCategoryCode' => $dataDetail['assetCategoryCode'] ?? null,
                    'assetCategoryName' => $dataDetail['assetCategoryName'] ?? null
                ],
                'textAreaFields' => [
                    'title' => 'Remark',
                    'text' => $dataDetail['notes'] ?? null,
                ],
                'components' => [
                    'detail' => 'Components.AccountPayableDetailDocument',
                    'table' => 'Components.AccountPayableDetailDocumentTable',
                    'headerRevision' => 'Components.AccountPayableDetailDocumentHeaderRevision',
                    'revision' => 'Components.AccountPayableDetailDocumentRevision',
                    'otherAdditional' => 'Components.AccountPayableDetailDocumentAdditional'
                ],
                'resubmit' => [
                    'url' => 'AccountPayable.RevisionAccountPayable',
                    'name' => 'modal_account_payable_id',
                    'value' => $dataDetail['paymentInstruction_RefID'] ?? '-',
                ],
                'transactionType' => 'ACCOUNT PAYABLE',
                'businessDocument_RefID' => $dataDetail['businessDocument_RefID'] ?? ''
            ],
            'Person Business Trip Form' => [
                'dataHeader' => [
                    'btNumber' => $dataDetail['DocumentNumber'] ?? '-',
                    'budgetCode' => $dataDetail['CombinedBudgetCode'] ?? '-',
                    'budgetName' => $dataDetail['CombinedBudgetName'] ?? '-',
                    'subBudgetCode' => $dataDetail['CombinedBudgetSectionCode'] ?? '-',
                    'subBudgetName' => $dataDetail['CombinedBudgetSectionName'] ?? '-',
                    'workCode' => $dataDetail['WorkCode'] ?? '-',
                    'workName' => $dataDetail['WorkName'] ?? '-',
                    'description' => '-',
                    'dateCommenceTravel' => $dataDetail['StartDateTimeTZ'] ?? '-',
                    'dateEndTravel' => $dataDetail['FinishDateTimeTZ'] ?? '-',
                    'brfDate' => $dataDetail['DocumentDateTimeTZ'] ?? '-',
                    'dateUpdate' => $dataDetail['DateUpdate'] ?? null,
                    'date' => $dataDetail['DocumentDateTimeTZ'] ?? null,
                    'fileID' => $dataDetail['Log_FileUpload_Pointer_RefID'] ?? null,
                    'contactPhone' => $dataDetail['RequesterWorkerContact'] ?? null,
                    'bankAccount' => '-',
                    'bankName' => '-',
                    'accountNumber' => '-',
                    'requesterName' => $dataDetail['RequesterWorkerName'] ?? '-',
                    'beneficiaryName' => '-',
                    'departingFrom' => $dataDetail['DeparturePoint'] ?? '-',
                    'destinationTo' => $dataDetail['DestinationPoint'] ?? '-',
                ],
                'dataAdditional' => [
                    'allowance' => '240000.00',
                    'transport' => '3450000.00',
                    'entertainment' => '100000.00',
                    'accommodation' => '0.00',
                    'other' => '100000.00',
                    'totalBRF' => '3890000.00'
                ],
                'components' => [
                    'detail' => 'Components.BusinessTripRequestDetailDocument',
                    'additional_two' => 'Components.BusinessTripRequestCostDetailDocument',
                    'information_two' => 'Components.BusinessTripRequestInformationDetailDocument',
                    'headerRevision' => 'Components.BusinessTripRequestDetailDocumentHeaderRevision',
                    'revision' => 'Components.BusinessTripRequestDetailDocumentRevision',
                    'information_revision' => 'Components.BusinessTripRequestDetailDocumentInformationRevision'
                ],
                'resubmit' => [
                    'url' => 'BusinessTripRequest.RevisionBusinessTripRequestIndex',
                    'name' => 'modal_business_trip_id',
                    'value' => $dataDetail['personBusinessTrip_RefID'] ?? '-',
                ],
                'transactionType' => 'BUSINESS TRIP',
                'businessDocument_RefID' => $dataDetail['BusinessDocument_RefID'] ?? '',
            ],
            'Person Business Trip Settlement Form' => [
                'dataHeader' => [
                    'btNumber' => $dataDetail['DocumentNumber'] ?? '-',
                    'budgetCode' => $dataDetail['CombinedBudgetCode'] ?? '-',
                    'budgetName' => $dataDetail['CombinedBudgetName'] ?? '-',
                    'subBudgetCode' => $dataDetail['CombinedBudgetSectionCode'] ?? '-',
                    'subBudgetName' => $dataDetail['CombinedBudgetSectionName'] ?? '-',
                    'fileID' => $dataDetail['Log_FileUpload_Pointer_RefID'] ?? null,
                    'description' => '820005-0000 (Travel & Fares/Business Trip)',
                    'dateCommenceTravel' => '-',
                    'dateEndTravel' => '-',
                    'brfDate' => '-',
                    'contactPhone' => '0896734873',
                    'date' => $dataDetail['DocumentDateTimeTZ'] ?? null,
                    'dateUpdate' => $dataDetail['DateUpdate'] ?? null,
                    'bankAccount' => '-',
                    'bankName' => '-',
                    'accountNumber' => '-',
                    'requesterName' => $dataDetail['RequesterWorkerName'] ?? '-',
                    'beneficiaryName' => '-',
                    'departingFrom' => '-',
                    'destinationTo' => '-',
                    'reasonToTravel' => '-',
                    'remark' => $dataDetail['Remarks'] ?? '-'
                ],
                'dataAdditional' => [
                    'allowance' => '240000.00',
                    'transport' => '3450000.00',
                    'entertainment' => '100000.00',
                    'accommodation' => '0.00',
                    'other' => '100000.00',
                    'totalBRF' => '3890000.00'
                ],
                'components' => [
                    'detail' => 'Components.BusinessTripSettlementDetailDocument',
                    'additional_two' => 'Components.BusinessTripSettlementCostDetailDocument',
                    'headerRevision' => 'Components.BusinessTripSettlementDetailDocumentHeaderRevision',
                    'revision' => 'Components.BusinessTripSettlementDetailDocumentRevision'
                ],
                'resubmit' => [
                    'url' => 'BusinessTripSettlement.RevisionBusinessTripSettlementIndex',
                    'name' => 'modal_business_trip_settlement_id',
                    'value' => $dataDetail['PersonBusinessTripSettlement_RefID'] ?? '-'
                ],
                'transactionType' => 'BUSINESS TRIP SETTLEMENT',
                'businessDocument_RefID' => $dataDetail['BusinessDocument_RefID'] ?? '',
            ],
            'Product Form' => [
                'dataHeader' => [
                    'dateUpdate' => null
                ],
                'components' => [
                    'detail' => 'Components.ProductDetailDocument',
                ],
                'resubmit' => [
                    'url' => '',
                    'name' => '',
                    'value' => ''
                ],
                'transactionType' => 'PRODUCT',
                'businessDocument_RefID' => '',
            ],
            'Purchase Order Form' => [
                'dataHeader' => [
                    'date' => $dataDetail['date'] ?? '-',
                    'dateUpdate' => $dataDetail['dateUpdate'] ?? null,
                    'purchaseOrderRefID' => $dataDetail['purchaseOrder_RefID'] ?? '-',
                    'poNumber' => $dataDetail['documentNumber'] ?? '-',
                    'budgetCode' => $dataDetail['combinedBudgetCode'] ?? null,
                    'budgetName' => $dataDetail['combinedBudgetName'] ?? null,
                    'subBudgetCode' => $dataDetail['combinedBudgetSectionCode'] ?? null,
                    'subBudgetName' => $dataDetail['combinedBudgetSectionName'] ?? null,
                    'deliveryTo' => $dataDetail['deliveryTo_NonRefID']['Address'] ?? '-',
                    'downPayment' => $dataDetail['downPayment'] ?? '-',
                    'termOfPayment' => $dataDetail['termOfPaymentName'] ?? '-',
                    'fileID' => $dataDetail['log_FileUpload_Pointer_RefID'] ?? null,
                    'supplierCode' => $dataDetail['supplierCode'] ?? '-',
                    'supplierName' => $dataDetail['supplierName'] ?? '',
                    'supplierAddress' => $dataDetail['supplierAddress'] ?? '',
                    'paymentNote' => $dataDetail['paymentNotes'] ?? '-',
                    'internalNote' => $dataDetail['internalNotes'] ?? '-',
                    'ppn' => $dataDetail['vatRatio'] ?? '-',
                    'totalPPN' => $dataDetail['tariffCurrencyValue'] ?? '-',
                ],
                'textAreaFields' => [
                    'title' => 'Remark',
                    'text' => $dataDetail['remarks'] ?? '-',
                ],
                'components' => [
                    'detail' => 'Components.PurchaseOrderDetailDocument',
                    'table' => 'Components.PurchaseOrderDetailDocumentTable',
                    'headerRevision' => 'Components.PurchaseOrderDetailDocumentHeaderRevision',
                    'revision' => 'Components.PurchaseOrderDetailDocumentRevision',
                ],
                'resubmit' => [
                    'url' => 'PurchaseOrder.edit',
                    'name' => 'purchaseOrder_RefID',
                    'value' => $dataDetail['purchaseOrder_RefID'] ?? ''
                ],
                'transactionType' => 'PURCHASE ORDER',
                'businessDocument_RefID' => $dataDetail['businessDocument_RefID'] ?? '',
            ],
            'Purchase Requisition Form' => [
                'dataHeader' => [
                    'purchaseRequestRefID' => $dataDetail['purchaseRequisition_RefID'] ?? null,
                    'dateUpdate' => $dataDetail['dateUpdate'] ?? null,
                    'prNumber' => $dataDetail['documentNumber'] ?? '-',
                    'budgetCode' => $dataDetail['combinedBudgetCode'] ?? null,
                    'budgetName' => $dataDetail['combinedBudgetName'] ?? null,
                    'subBudgetCode' => $dataDetail['combinedBudgetSectionCode'] ?? null,
                    'subBudgetName' => $dataDetail['combinedBudgetSectionName'] ?? null,
                    'fileID' => $dataDetail['log_FileUpload_Pointer_RefID'] ?? null,
                    'deliveryToCode' => $dataDetail['deliveryToCode'] ?? '-',
                    'deliveryToName' => $dataDetail['deliveryToName'] ?? '-',
                    'dateOfDelivery' => $dataDetail['deliveryDateTimeTZ'] ?? '-',
                    'note' => $dataDetail['notes'] ?? '-'
                ],
                'textAreaFields' => [
                    'title' => 'Remark',
                    'text' => $dataDetail['remarks'] ?? '-',
                ],
                'components' => [
                    'detail' => 'Components.PurchaseRequisitionDetailDocument',
                    'table' => 'Components.PurchaseRequisitionDetailDocumentTable',
                    'headerRevision' => 'Components.PurchaseRequisitionDetailDocumentHeaderRevision',
                    'revision' => 'Components.PurchaseRequisitionDetailDocumentRevision'
                ],
                'resubmit' => [
                    'url' => 'PurchaseRequisition.RevisionPurchaseRequest',
                    'name' => 'modal_purchase_requisition_id',
                    'value' => $dataDetail['purchaseRequisition_RefID'] ?? ''
                ],
                'transactionType' => 'PURCHASE REQUEST',
                'businessDocument_RefID' => $dataDetail['businessDocument_RefID'] ?? '',
            ],
            'Reimbursement Form' => [
                'dataHeader' => [
                    'remNumber' => $dataDetail['BusinessDocumentNumber'] ?? '-',
                    'date' => $dataDetail['Date'] ?? '-',
                    'dateUpdate' => $dataDetail['DateUpdate'] ?? null,
                    'fileID' => $dataDetail['Log_FileUpload_Pointer_RefID'] ?? null,
                    'customerVendorProject' => $dataDetail['RequesterCode'] ?? null,
                    'customerVendorName' => $dataDetail['RequesterName'] ?? null,
                    'currency' => $dataDetail['ProductUnitPriceCurrencyISOCode'] ?? null,
                    'budgetCode' => $dataDetail['CombinedBudgetCode'] ?? null,
                    'budgetName' => $dataDetail['CombinedBudgetName'] ?? null,
                    'subBudgetCode' => $dataDetail['CombinedBudgetSectionCode'] ?? null,
                    'subBudgetName' => $dataDetail['CombinedBudgetSectionName'] ?? null,
                    'beneficiaryName' => $dataDetail['BeneficiaryName'] ?? '-',
                    'bankName' => $dataDetail['BeneficiaryBankAcronym'] ?? '-',
                    'accountName' => $dataDetail['BeneficiaryBankAccountName'] ?? '',
                    'accountNumber' => $dataDetail['BeneficiaryBankAccountNumber'] ?? '',
                ],
                'textAreaFields' => [
                    'title' => 'Remark',
                    'text' => $dataDetail['Remarks_Header'] ?? null,
                ],
                'components' => [
                    'detail' => 'Components.ReimbursementDetailDocument',
                    'table' => 'Components.ReimbursementDetailDocumentTable',
                    'headerRevision' => 'Components.ReimbursementDetailDocumentHeaderRevision',
                    'revision' => 'Components.ReimbursementDetailDocumentRevision'
                ],
                'resubmit' => [
                    'url' => 'Reimbursement.RevisionReimbursement',
                    'name' => 'modal_reimbursement_id',
                    'value' => $dataDetail['Sys_ID_Header'] ?? ''
                ],
                'transactionType' => 'REIMBURSEMENT',
                'businessDocument_RefID' => $dataDetail['BusinessDocument_RefID'] ?? '',
            ],
            'Sales Invoice Form' => [
                'dataHeader' => [
                    'vat' => '-',
                    'date' => '2025-06-04 10:47:11.993084+07',
                    'dateUpdate' => null,
                    'fileID' => null,
                    'currency' => 'IDR',
                    'budgetCode' => 'Q000062',
                    'budgetName' => 'XL Microcell 2007',
                    'customer' => 'PLN UIP Jawa Barat'
                ],
                'textAreaFields' => [
                    'title' => 'Remark',
                    'text' => '-',
                ],
                'components' => [
                    'detail' => 'Components.InvoiceDetailDocument',
                    'table' => 'Components.InvoiceDetailDocumentTable',
                    'headerRevision' => 'Components.InvoiceDetailDocumentHeaderRevision',
                    'revision' => 'Components.InvoiceDetailDocumentRevision',
                ],
                'resubmit' => [
                    'url' => '',
                    'name' => '',
                    'value' => ''
                ],
                'transactionType' => 'INVOICE',
                'businessDocument_RefID' => '',
            ],
            'Sallary Allocation Form' => [
                'dataHeader' => [
                    'pic' => 'Suyanto',
                    'date' => '2025-06-04 10:47:11.993084+07',
                    'dateUpdate' => null,
                    'currency' => 'IDR',
                    'budgetCode' => 'Q000062',
                    'budgetName' => 'XL Microcell 2007',
                ],
                'textAreaFields' => [
                    'title' => 'Remark',
                    'text' => '-',
                ],
                'components' => [
                    'detail' => 'Components.SallaryAllocationDetailDocument',
                    'table' => 'Components.SallaryAllocationDetailDocumentTable',
                ],
                'resubmit' => [
                    'url' => '',
                    'name' => '',
                    'value' => ''
                ],
                'transactionType' => 'SALLARY ALLOCATION',
                'businessDocument_RefID' => '',
            ],
            'Customer Order Form' => [
                'dataHeader' => [
                    'date' => $dataDetail['Date'] ?? '-',
                    'dateUpdate' => $dataDetail['DateUpdate'] ?? null, // '2025-09-29 15:49:00.113 +0700'
                    'currencyCode' => $dataDetail['CurrencyISOCode'] ?? '',
                    'currencyName' => $dataDetail['CurrencyName'] ?? '',
                    'type' => $dataDetail['Type'] ?? null,
                    'fileID' => $dataDetail['Log_FileUpload_Pointer_RefID'] ?? null,
                    'budgetCode' => $dataDetail['CombinedBudgetCode'] ?? null,
                    'budgetName' => $dataDetail['CombinedBudgetName'] ?? null,
                    'vatStatus' => $dataDetail['VatStatus'] ?? '',
                    'vatRatio' => $dataDetail['VatRatio'] ?? ''
                ],
                'components' => [
                    'detail' => 'Components.CustomerOrderDetailDocument',
                    'table' => 'Components.CustomerOrderDetailDocumentTable',
                    // 'headerRevision'    => 'Components.CustomerOrderDetailDocumentHeaderRevision',
                    'revision' => 'Components.CustomerOrderDetailDocumentRevision',
                ],
                'resubmit' => [
                    'url' => "CustomerOrder.edit",
                    'name' => 'modal_customer_order_id',
                    'value' => $dataDetail['CustomerOrder_RefID'] ?? '-',
                ],
                'transactionType' => 'CUSTOMER ORDER',
                'businessDocument_RefID' => $dataDetail['BusinessDocument_RefID'] ?? '',
            ],
            'Supplier Form' => [
                'dataHeader' => [
                    'dateUpdate' => null
                ],
                'textAreaFields' => [
                    'title' => 'Remarks',
                    'text' => '-',
                ],
                'components' => [
                    'detail' => 'Components.SupplierDetailDocument',
                    'additional' => 'Components.SupplierCategoryDetailDocument'
                    // 'table' => 'Components.JournalDetailDocumentTable',
                ],
                'resubmit' => [
                    'url' => '',
                    'name' => '',
                    'value' => ''
                ],
                'transactionType' => 'SUPPLIER',
                'businessDocument_RefID' => '',
            ],
            'Stock Opname Form' => [
                'dataHeader' => [
                    'dateUpdate' => null,
                    'date' => '2025-09-29 15:49:00.113 +0700',
                    'type' => 'Warehouse',
                    'warehouseName' => 'WH-MAPG - Head Office - Gudang Mampang',
                ],
                'components' => [
                    'detail' => 'Components.StockOpnameDetailDocument',
                    'additional' => 'Components.StockOpnameDetailDocumentTable',
                    'table' => 'Components.StockOpnameCardDetailDocument'
                ],
                'resubmit' => [
                    'url' => '',
                    'name' => '',
                    'value' => ''
                ],
                'transactionType' => 'STOCK OPNAME',
                'businessDocument_RefID' => '',
            ],
            'Tax Recon Form' => [
                'dataHeader' => [
                    'date' => $dataDetail['date'] ?? null,
                    'dateUpdate' => $dataDetail['dateUpdate'] ?? null,
                    'authorizedCode' => $dataDetail['combinedBudgetCode_Header'] ?? '',
                    'authorizedName' => $dataDetail['combinedBudgetName_Header'] ?? '',
                    'timesheetNUmber' => $dataDetail['businessDocumentNumber'] ?? '-',
                    'onBehalfOf' => $dataDetail['personName'] ?? '-',
                    'taxType' => 'PREPAID WHT', // VAT OR WHT OR PREPAID WHT
                ],
                'components' => [
                    'detail' => 'Components.TaxReconDetailDocument',
                    'table' => 'Components.TaxReconDetailDocumentTable',
                ],
                'resubmit' => [
                    'url' => 'TaxRecon.Revision',
                    'name' => '',
                    'value' => ''
                ],
                'transactionType' => 'TAX RECONCILIATION',
                'businessDocument_RefID' => '',
            ],
            'Timesheet Form' => [
                'dataHeader' => [
                    'date' => $dataDetail['date'] ?? null,
                    'dateUpdate' => $dataDetail['dateUpdate'] ?? null,
                    'authorizedCode' => $dataDetail['combinedBudgetCode_Header'] ?? '',
                    'authorizedName' => $dataDetail['combinedBudgetName_Header'] ?? '',
                    'timesheetNUmber' => $dataDetail['businessDocumentNumber'] ?? '-',
                    'onBehalfOf' => $dataDetail['personName'] ?? '-',
                ],
                'components' => [
                    'detail' => 'Components.TimesheetDetailDocument',
                    'table' => 'Components.TimesheetDetailDocumentTable',
                ],
                'resubmit' => [
                    'url' => 'RevisionTimesheet.index',
                    'name' => 'timesheet_RefID',
                    'value' => ''
                ],
                'transactionType' => 'TIMESHEET',
                'businessDocument_RefID' => '74000000021491',
            ],
            'Warehouse Inbound Order Form' => [
                'dataHeader' => [
                    'budgetCode' => $dataDetail['combinedBudgetCode'] ?? null,
                    'budgetName' => $dataDetail['combinedBudgetName'] ?? null,
                    'subBudgetCode' => $dataDetail['combinedBudgetSectionCode'] ?? null,
                    'subBudgetName' => $dataDetail['combinedBudgetSectionName'] ?? null,
                    'materialReceive_RefID' => $dataDetail['warehouseInboundOrder_RefID'] ?? '-',
                    'date' => $dataDetail['date'] ?? '-',
                    'dateUpdate' => $dataDetail['dateUpdate'] ?? null,
                    'mrNumber' => $dataDetail['businessDocumentNumber'] ?? '-',
                    'doNumber' => $dataDetail['deliveryOrderNumber'] ?? '-',
                    'deliveryFrom' => $dataDetail['deliveryFrom_NonRefID']['Address'] ?? '-',
                    'deliveryTo' => $dataDetail['deliveryTo_NonRefID']['Address'] ?? '-',
                    'fileID' => $dataDetail['log_FileUpload_Pointer_RefID'] ?? null,
                ],
                'textAreaFields' => [
                    'title' => 'Remark',
                    'text' => $dataDetail['remarks'] ?? '-',
                ],
                'components' => [
                    'detail' => 'Components.MaterialReceiveDetailDocument',
                    'table' => 'Components.MaterialReceiveDetailDocumentTable',
                    'headerRevision' => 'Components.MaterialReceiveDetailDocumentHeaderRevision',
                    'revision' => 'Components.MaterialReceiveDetailDocumentRevision'
                ],
                'resubmit' => [
                    'url' => 'MaterialReceive.RevisionMaterialReceiveIndex',
                    'name' => 'modal_material_receive_id',
                    'value' => $dataDetail['warehouseInboundOrder_RefID'] ?? '-',
                ],
                'transactionType' => 'MATERIAL RECEIVE',
                'businessDocument_RefID' => $dataDetail['businessDocument_RefID'] ?? '',
            ],
            'Warehouse Outbound Order Form' => [
                'dataHeader' => [
                    'materialReturnNumber' => $dataDetail['BusinessDocumentNumber'] ?? null,
                    'date' => $dataDetail['Date'] ?? '-',
                    'dateUpdate' => $dataDetail['DateUpdate'] ?? null, // null or '2025-09-29 15:49:00.113 +0700'
                    'budgetCode' => $dataDetail['CombinedBudgetCode'] ?? null,
                    'budgetName' => $dataDetail['CombinedBudgetName'] ?? null,
                    'transporterName' => $dataDetail['TransporterName'] ?? '-',
                    'transporterContactPerson' => $dataDetail['TransporterContactPerson'] ?? '-',
                    'transporterPhone' => $dataDetail['TransporterPhone'] ?? '-',
                    'transporterHandphone' => $dataDetail['TransporterHandphone'] ?? '-',
                    'transporterFax' => $dataDetail['TransporterFax'] ?? '-',
                    'transporterAddress' => $dataDetail['TransporterAddress'] ?? '-',
                    'fileID' => $dataDetail['Log_FileUpload_Pointer_RefID'] ?? null
                ],
                'textAreaFields' => [
                    'title' => 'Remark',
                    'text' => $dataDetail['Remarks'] ?? null
                ],
                'components' => [
                    'detail' => 'Components.MaterialReturnDetailDocument',
                    'table' => 'Components.MaterialReturnDetailDocumentTable',
                    'headerRevision' => 'Components.MaterialReturnDetailDocumentHeaderRevision',
                    'revision' => 'Components.MaterialReturnDetailDocumentRevision',
                ],
                'resubmit' => [
                    'url' => 'MaterialReturn.RevisionMaterialReturnIndex',
                    'name' => 'material_return_id',
                    'value' => $dataDetail['WarehouseOutboundOrder_RefID'] ?? '-',
                ],
                'transactionType' => 'MATERIAL RETURN',
                'businessDocument_RefID' => $dataDetail['BusinessDocument_RefID'] ?? '',
            ],
        ];

        return $mapping[$documentType] ?? null;
    }

    public static function getHistoryPage(string $documentType): string
    {
        $mapping = [
            'Advance Form' => 'Documents.Transactions.LogTransaction.LogTransactionAdvance',
            'Advance Settlement Form' => 'Documents.Transactions.LogTransaction.LogTransactionAdvanceSettlement',
            'Budget Form' => 'Documents.Transactions.LogTransaction.LogTransactionBudget',
            'Credit Note Form' => 'Documents.Transactions.LogTransaction.LogTransactionCreditNote',
            'Debit Note Form' => 'Documents.Transactions.LogTransaction.LogTransactionDebitNote',
            'Delivery Order Form' => 'Documents.Transactions.LogTransaction.LogTransactionDeliveryOrder',
            'Journal Form' => 'Documents.Transactions.LogTransaction.LogTransactionJournal',
            'Loan Form' => 'Documents.Transactions.LogTransaction.LogTransactionCustomerOrder',
            'Loan Settlement Form' => 'Documents.Transactions.LogTransaction.LogTransactionCustomerOrder',
            'Payment Instruction Form' => 'Documents.Transactions.LogTransaction.LogTransactionAccountPayable',
            'Person Business Trip Form' => 'Documents.Transactions.LogTransaction.LogTransactionCustomerOrder',
            'Person Business Trip Settlement Form' => 'Documents.Transactions.LogTransaction.LogTransactionCustomerOrder',
            'Purchase Order Form' => 'Documents.Transactions.LogTransaction.LogTransactionPurchaseOrder',
            'Purchase Requisition Form' => 'Documents.Transactions.LogTransaction.LogTransactionPurchaseRequisition',
            'Reimbursement Form' => 'Documents.Transactions.LogTransaction.LogTransactionReimbursement',
            'Sales Invoice Form' => 'Documents.Transactions.LogTransaction.LogTransactionInvoice',
            'Customer Order Form' => 'Documents.Transactions.LogTransaction.LogTransactionCustomerOrder',
            'Tax Recon Form' => 'Documents.Transactions.LogTransaction.LogTransactionCustomerOrder',
            'Material Disposal Form' => 'Documents.Transactions.LogTransaction.LogTransactionCustomerOrder',
            'Warehouse Inbound Order Form' => 'Documents.Transactions.LogTransaction.LogTransactionMaterialReceive',
            'Warehouse Outbound Order Form' => 'Documents.Transactions.LogTransaction.LogTransactionMaterialReturn'
        ];

        return $mapping[$documentType] ?? null;
    }

    // - Loan
// - Loan Settlement
// - Modify Budget
// - Reimbursement
// - Sallary Allocation
// - Timesheet

}