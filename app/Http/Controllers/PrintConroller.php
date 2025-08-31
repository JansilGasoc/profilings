<?php

namespace App\Http\Controllers;

use App\Models\Purok1;
use Illuminate\Http\Request;

class PrintConroller extends Controller
{
    //
    public function purok1PrintBulk(Request $request)
    {
        $ids = explode(',', $request->query('ids'));
        $records = Purok1::whereIn('id', $ids)
            ->orderBy('house_hold_no')
            ->get()
            ->groupBy('house_hold_no');

        return view('Purok1.print_bulk', compact('records'));
    }
}
