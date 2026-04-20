<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function viewDepart()
    {
        $depart = Department::all();
        return view('admin.viewdepart', compact('depart'));
    }

    public function searchDepart(Request $request)
    {
        if ($request->search == '') {
            $depart = Department::all();
            return view('admin.viewdepart', compact('depart'));
        }
        $search =  strip_tags($request->search);
        $depart = Department::where('depart_name', 'like', "%$search%")
            ->orWhere('depart_desc', 'like', "%$search%")
            ->get();
        return view('admin.viewdepart', compact('depart'));
    }
    public function addDepart()
    {
        return view('admin.addDepart');
    }
    public function storeDepart(Request $request)
    {
        $depart = new Department();
        $depart->depart_name = $request['depart_name'];
        $depart->depart_desc = $request['depart_desc'];

        if ($request->file('depart_image')) {
            if ($depart['depart_image'] != null) {
                $image_path = public_path($depart['depart_image']);
                unlink($image_path);
            }
            $filename = date('YmdHi') . $request->file('depart_image')->getClientOriginalName();
            $request->file('depart_image')->move(public_path('depart'), $filename);
            $depart['depart_image'] =  'depart/' . $filename;
        }
        $depart->save();
        return redirect()->back()->with('message', 'تم الاضافة بنجاح');
    }
    
    public function editDepart($id)
    {
        $depart = Department::find($id);
        return view('admin.updateDepart', compact('depart'));
    }
    public function deleteDepart($id)
    {
        $depart = Department::find($id);
        $depart->delete();
        return redirect()->back()->with('message', 'تم الحذف بنجاح');
    }
    public function updateDepart(Request $request, $id)
    {
        $depart = Department::find($id);
        $depart->depart_name = $request['depart_name'];
        $depart->depart_desc = $request['depart_desc'];

        if ($request->file('depart_image')) {
            if ($depart['depart_image'] != null) {
                $image_path = public_path($depart['depart_image']);
                unlink($image_path);
            }
            $filename = date('YmdHi') . $request->file('depart_image')->getClientOriginalName();
            $request->file('depart_image')->move(public_path('depart'), $filename);
            $depart['depart_image'] =  'depart/' . $filename;
        }
        $depart->save();
        return redirect()->back()->with('message', 'تم التعديل بنجاح');
    }
}
