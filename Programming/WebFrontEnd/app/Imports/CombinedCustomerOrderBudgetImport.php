<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;

class CombinedCustomerOrderBudgetImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        // $data = [];

        // foreach ($rows as $key => $row) {
        //     if ($key === 0) continue;

        //     $data[] = [
        //         'sub_budget'        => $row[0],
        //         'work_id'           => $row[1],
        //         'product_id'        => $row[2],
        //         'product_name'      => $row[3],
        //         'qty_co'            => $row[4],
        //         'price_co'          => $row[5],
        //         'total_co'          => $row[6],
        //         'currency_co'       => $row[7],
        //         'qty_budget'        => $row[8],
        //         'price_budget'      => $row[9],
        //         'total_budget'      => $row[10],
        //         'currency_budget'   => $row[11]
        //     ];
        // }

        return $rows;
    }
}
