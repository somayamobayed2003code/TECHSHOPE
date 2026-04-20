<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Evaluation;
use App\Models\Favorite;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ApiController extends Controller
{
    public function me(Request $request)
    {
        $user =  $request->user();
        return response()->json([
            'user' => $user,
        ], 200);
    }
    public function register(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if ($validator->fails()) {
            return new JsonResponse(['success' => false, 'message' => $validator->errors()], 422);
        }

        $user = User::create([
            'name'          => $request->all()['name'],
            'email'         => $request->all()['email'],
            'password'      => Hash::make($request->all()['password']),
        ]);


        return response()->json([
            'success' => true,
            'message' => 'Successful created user.',
            'user' => $user,
        ], 201);
    }


    public function login(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return new JsonResponse(['success' => false, 'message' => $validator->errors()], 422);
        }
        // Check email
        $user = User::where('email', $request->all()['email'])->first();

        // Check password
        if (!$user || !Hash::check($request->all()['password'], $user->password)) {
            return response([
                'message' => 'The password is incorrect'
            ], 401);
        }

        $token = $user->createToken('myapptoken')->plainTextToken;

        $response = [
            'success' => true,
            'user' => $user,
            'token' => $token
        ];

        return response($response, 200);
    }

    public function logout(Request $request)
    {

        $user = $request->user();
        $user->tokens()->delete();

        return response([
            'success' => true,
            'message' => 'Logged out'
        ], 200);
    }
    public function updateUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['nullable', 'string'],
            'phone' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'selfie' => ['nullable', 'image', 'mimes:jpg,png,jpeg,gif,svg'],
        ]);
        if ($validator->fails()) {
            return new JsonResponse(['success' => false, 'message' => $validator->errors()], 422);
        }
        $user = $request->user();
        if ($request['name'] != null) {
            $user['name'] = $request['name'];
        }
        if ($request['phone'] != null) {
            $user['phone'] = $request['phone'];
        }
        if ($request['address'] != null) {
            $user['address'] = $request['address'];
        }
        if ($request->file('selfie')) {
            if ($user['selfie'] != null) {
                $image_path = public_path($user['selfie']);
                unlink($image_path);
            }
            $filename = date('YmdHi') . $request->file('selfie')->getClientOriginalName();
            $request->file('selfie')->move(public_path('profile'), $filename);
            $user['selfie'] =  'profile/' . $filename;
        }
        $user->save();
        return response()->json([
            'message' => 'done'
        ], 200);
    }
    public function department()
    {
        $department = Department::all();
        return response()->json([
            'department' => $department
        ], 200);
    }
    public function product($id)
    {
        $department = Department::find($id);
        if (!$department) {
            return response()->json([
                'message' => "department not found"
            ], 404);
        }
        $product = Product::where('department_id', '=', $id)->get();
        return response()->json([
            'product' => $product
        ], 200);
    }
    public function showProduct($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json([
                'message' => "product not found"
            ], 404);
        }
        $sum = 0;
        $i = 0;
        $ev = Evaluation::where('product_id', '=', $id)->get();
        foreach ($ev as $k => $v) {
            $sum += $v['value'];
            $i++;
        }
        if ($i == 0) {
            return response()->json([
                'product' => $product,
                'evaluation' => null,
            ], 200);
        }
        $sum = ceil($sum / $i);
        return response()->json([
            'product' => $product,
            'evaluation' => $sum,
        ], 200);
    }
    public function favorite(Request $request)
    {
        $user =  $request->user();
        // $favorite = Favorite::find($id);

        $favorite = DB::table('products')
            ->select(
                'products.*',
                'favorites.id as favorite_id'
            )
            ->join('favorites', 'favorites.product_id', 'products.id')
            ->where('user_id', '=', $user['id'])
            ->get();
        if (!$favorite) {
            return response()->json([
                'message' => "favorite not found"
            ], 404);
        }
        return response()->json([
            'product' => $favorite,
        ], 200);
    }

    public function storeFavorite(Request $request, $product_id)
    {
        $user =  $request->user();
        $product = Product::find($product_id);
        if (!$product) {
            return response()->json([
                'message' => "product not found"
            ], 404);
        }

        $favorite = Favorite::where('product_id', '=', $product_id)
            ->where('user_id', '=', $user['id'])->get();
        if (count($favorite) > 0) {
            return response()->json([
                'message' => "You cannot adding this product twice"
            ], 401);
        }

        $new = new Favorite();
        // $new->value = $request['value'];
        $new->product_id = $product_id;
        $new->user_id = $user['id'];
        $new->save();
        return response()->json([
            'message' => 'done',
        ], 200);
    }
    public function evaluation(Request $request)
    {
        $user =  $request->user();
        $evaluation = DB::table('products')
            ->select(
                'products.*',
                'evaluations.id as evaluation_id'
            )
            ->join('evaluations', 'evaluations.product_id', 'products.id')
            ->where('user_id', '=', $user['id'])
            ->get();
        if (!$evaluation) {
            return response()->json([
                'message' => "evaluation not found"
            ], 404);
        }
        return response()->json([
            'evaluation' => $evaluation,
        ], 200);
    }
    public function deleteFavorite($id)
    {
        // $user =  $request->user();
        $favorite = Favorite::find($id);
        if (!$favorite) {
            return response()->json([
                'message' => "favorite not found"
            ], 404);
        }
        $favorite->delete();
        return response()->json([
            'message' => 'done',
        ], 200);
    }

    public function deleteEvaluation($id)
    {
        $evaluation = Evaluation::find($id);
        if (!$evaluation) {
            return response()->json([
                'message' => "evaluation not found"
            ], 404);
        }
        $evaluation->delete();
        return response()->json([
            'message' => "done"
        ], 200);
    }
    public function storeEvaluation(Request $request, $product_id)
    {
        $user =  $request->user();
        $validator = Validator::make($request->all(), [
            'value' => ['required', 'integer',],
        ]);

        if ($validator->fails()) {
            return new JsonResponse(['success' => false, 'message' => $validator->errors()], 422);
        }

        if ($request['value'] < 1 || $request['value'] > 5) {
            return response()->json([
                'message' => "please send value between 1-5"
            ], 401);
        }
        $ev = Evaluation::where('product_id', '=', $product_id)
            ->where('user_id', '=', $user['id'])->get();
        if (count($ev) > 0) {
            return response()->json([
                'message' => "You cannot review this product twice"
            ], 401);
        }

        $ev = new Evaluation();
        $ev->value = $request['value'];
        $ev->user_id = $user['id'];
        $ev->product_id = $product_id;
        $ev->save();

        return response()->json([
            'message' => "done"
        ], 200);
    }

    public function storeOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'address' => ['required', 'string',],
            'product_id' => ['required', 'integer',],
            'quantity' => ['required', 'integer',],
            // 'value' => ['required', 'integer',],
        ]);

        if ($validator->fails()) {
            return new JsonResponse(['success' => false, 'message' => $validator->errors()], 422);
        }
        $product = Product::find($request['product_id']);
        if (!$product) {
            return response()->json([
                'message' => "product not found"
            ], 404);
        }
        if ($request['quantity'] < 1) {
            return response()->json([
                'message' => "please send quantity <= 1"
            ], 401);
        }

        $user =  $request->user();
        $order = new Order();
        $order->address = $request['address'];
        $order->product_id = $request['product_id'];
        $order->quantity = $request['quantity'];
        $order->delivery = '2024-1-1';
        $order->total_price = 0;
        $order->user_id = $user['id'];
        $order->save();
        return response()->json([
            'message' => "done"
        ], 200);
    }
    public function getOrder(Request $request)
    {
        $user =  $request->user();
        $order = DB::table('products')
            ->select(
                'products.*',
                'orders.*'
            )
            ->join('orders', 'orders.product_id', 'products.id')
            ->where('user_id', '=', $user['id'])
            ->where('done', '=', true)
            ->get();

        return response()->json([
            'order' => $order,
        ], 200);
    }
}
