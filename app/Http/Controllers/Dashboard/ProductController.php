<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Evaluation;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function viewProduct()
    {
        $product = DB::table('products')
            ->select(
                'products.*',
                'departments.depart_name',
            )
            ->join('departments', 'departments.id', 'products.department_id')
            ->get();
        return view('admin.viewProduct', compact('product'));
    }
    public function searchProduct(Request $request)
    {
        if ($request->search == '') {
            $product = DB::table('products')
                ->select(
                    'products.*',
                    'departments.depart_name',
                )
                ->join('departments', 'departments.id', 'products.department_id')
                ->get();
            return view('admin.viewProduct', compact('product'));
        }
        $search =  strip_tags($request->search);
        $product = DB::table('products')
            ->select(
                'products.*',
                'departments.depart_name',
            )
            ->join('departments', 'departments.id', 'products.department_id')
            ->where('products.name', 'like', "%$search%")
            ->orWhere('products.desc', 'like', "%$search%")
            ->get();
        
        return view('admin.viewProduct', compact('product'));
    }
    public function addProduct()
    {
        $depart = Department::all();
        return view('admin.addProduct', compact('depart'));
    }
    public function storeProduct(Request $request)
    {
        $product = new Product();
        $product['name'] = $request['name'];
        $product['desc'] = $request['desc'];
        $product['price'] = $request['price'];
        $product['color'] = $request['color'];
        $product['discount'] = $request['discount'];
        if ($request->file('image')) {
            if ($product['image'] != null) {
                $image_path = public_path($product['image']);
                unlink($image_path);
            }
            $filename = date('YmdHi') . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('product'), $filename);
            $product['image'] =  'product/' . $filename;
        }
        $product['department_id'] = $request['department_id'];
        $product->save();
        return redirect()->back()->with('message', 'تم الاضافة بنجاح');
    }
    public function deleteProduct($id)
    {
        $product = Product::find($id);
        $product->delete();
        return redirect()->back()->with('message', 'تم الحذف بنجاح');
    }
    public function editProduct($id)
    {
        $product = Product::find($id);
        $depart = Department::all();
        return view('admin.updateProduct', compact('product', 'depart'));
    }
    public function updateProduct(Request $request, $id)
    {
        $product = Product::find($id);
        $product['name'] = $request['name'];
        $product['desc'] = $request['desc'];
        $product['price'] = $request['price'];
        $product['color'] = $request['color'];
        $product['discount'] = $request['discount'];
        if ($request->file('image')) {
            if ($product['image'] != null) {
                $image_path = public_path($product['image']);
                unlink($image_path);
            }
            $filename = date('YmdHi') . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('product'), $filename);
            $product['image'] =  'product/' . $filename;
        }
        $product['department_id'] = $request['department_id'];
        $product->save();
        return redirect()->back()->with('message', 'تم التعديل بنجاح');
    }
}
