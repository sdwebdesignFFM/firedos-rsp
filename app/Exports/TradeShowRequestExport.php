<?php

namespace App\Exports;

use App\Models\TradeShowRequest;
use Maatwebsite\Excel\Concerns\FromCollection;

class TradeShowRequestExport implements FromCollection
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return TradeShowRequest::all();
    }
}
