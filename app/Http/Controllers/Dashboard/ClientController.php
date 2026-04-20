<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function viewClient()
    {
        $client = User::where('status', '=', 'client')->get();
        return view('admin.viewClient', compact('client'));
    }
    public function searchClient(Request $request)
    {
        if ($request->search == '') {
            $client = User::where('status', '=', 'client')->get();
            return view('admin.viewClient', compact('client'));
        }
        $search =  strip_tags($request->search);
        $client = User::where('status', '=', 'client')
            ->where('name', 'like', "%$search%")
            // ->orWhere('email', 'like', "%$search%")
            ->get();
        return view('admin.viewClient', compact('client'));
    }
    public function deleteClient($id)
    {
        $client = User::find($id);
        $client->delete();
        return redirect()->back()->with('message', 'تم الحذف بنجاح');
    }
}
