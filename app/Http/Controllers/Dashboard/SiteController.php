<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Site;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function viewsite()
    {
        $site = Site::first();
        return view('admin.viewSite', compact('site'));
    }
    public function updateSite(Request $request)
    {
        $site = Site::first();
        $site->site_name = $request['site_name'];
        $site->site_address =  $request['site_address'];
        $site->site_desc =  $request['site_desc'];
        $site->site_phone = $request['site_phone'];
        $site->save();
        return redirect()->back()->with('message', 'تم التعديل بنجاح');
    }
}
