<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function home()
    {
        $depart = DB::table('departments')->count();
        $product = DB::table('products')->count();
        $order = DB::table('orders')->count();
        $client = DB::table('users')->where('status', '=', 'client')->count();
        return view('admin.index', compact('depart', 'product', 'client','order'));
    }
}
