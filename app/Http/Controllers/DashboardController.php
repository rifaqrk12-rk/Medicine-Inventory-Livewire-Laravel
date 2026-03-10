<?php

namespace App\Http\Controllers;

use App\Models\purchase_med;
use App\Models\medicine;
use App\Models\supplier;
use Carbon\Carbon;

use Illuminate\Http\Request;

class DashboardController extends Controller
{


    public function index()
    {

        $month = Carbon::now()->month;
        $year = Carbon::now()->year;


        $totalpurchasemedicine = purchase_med::whereMonth('billdate', $month)
            ->whereYear('billdate', $year)
            ->count();


        $totalpurchaseamount = purchase_med::whereMonth('billdate', $month)->whereYear('billdate', $year)->sum('total_price');

        $totalsuppier = supplier::whereMonth('created_at', $month)->whereYear('created_at', $year)->count();

        return view('dashboard', compact('totalpurchaseamount', 'totalpurchasemedicine', 'totalsuppier'));
    }
}
