<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function viewOrder()
    {
        $order = DB::table('products')
            ->select(
                'products.*',
                'orders.*',
                'orders.id as myId',
                'departments.*'
            )
            ->join('orders', 'orders.product_id', 'products.id')
            ->join('departments', 'products.department_id', 'departments.id')
            ->where('done', '=', false)
            ->get();
        return view('admin.viewOrder', compact('order'));
    }
    public function doneOrder(Request $request, $id)
    {
        // return $id;
        $order = Order::find($id);
        // dd($order);
        $order['done'] = true;
        $product_id = $order->product_id;
        $product = Product::find($product_id);
        if ($product['discount'] == 0) {
            $total = $product['price'] * $order['quantity'];
        } else {
            // $totalPrice += $value['cart_quantity'] * ($product['product_price'] + ($product['product_price'] * ($tax_percent / 100)));
            $total = $order['quantity'] * ($product['price'] - ($product['price'] * ($product['discount'] / 100)));
        }
        $order->total_price = $total;
        $order->delivery = $request['delivery'];
        $order->save();
        return redirect()->back()->with('message', 'تم العملية بنجاح');
    }
    public function viewOrderDone(){
        $order = DB::table('products')
            ->select(
                'products.*',
                'orders.*',
                'orders.id as myId',
                'departments.*'
            )
            ->join('orders', 'orders.product_id', 'products.id')
            ->join('departments', 'products.department_id', 'departments.id')
            ->where('done', '=', true)
            ->get();
        return view('admin.viewOrderDone', compact('order')); 
    }
    public function deleteOrder($id){
        $order=Order::find($id);
        $order->delete();
        return redirect()->back()->with('message', 'تم الحذف بنجاح');

    }
}
