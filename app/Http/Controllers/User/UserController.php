<?php

namespace App\Http\Controllers\User;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    //
    public function detailPage($id)
    {
        $product = Product::select('products.id', 'products.name', 'products.price', 'products.description', 'categories.name as category_name', 'products.photo','products.stock as available_stock')
            ->leftJoin('categories', 'categories.id', 'products.category_id')
            ->where('products.id', $id)
            ->first();
        $productList = Product::select('products.id', 'products.name', 'products.price', 'products.description', 'categories.name as category_name', 'products.photo')
            ->leftJoin('categories', 'categories.id', 'products.category_id')
            ->where('categories.name', $product['category_name'])
            ->where('products.id', '!=', $product['id'])
            ->get();

        $comment = Comment::select('comments.*','users.name as user_name','users.profile as user_profile')
        ->leftJoin('users','users.id','comments.user_id')
        ->where('comments.product_id',$id)
        ->orderBy('comments.created_at','desc')
        ->get();

        $rating = Rating::where('ratings.product_id',$id)->avg('count');

        $userRating = Rating::where('ratings.product_id',$id)->where('ratings.user_id',Auth::user()->id)->first('count');
        $userRatings = $userRating == null? 0: $userRating['count'];
        $this->actionLog($id,Auth::user()->id,"seen");

        $viewers = Actionlog::where('product_id',$id)->where('action','seen')->get();
        $viewCount = count($viewers);


        return view('user.home.detail', compact('product', 'productList','comment','rating','userRatings','viewCount'));
    }


    //Product add to cart
    public function addToCart(Request $request)
    {
        Cart::create([
            'user_id' => $request->userId,
            'product_id' => $request->productId,
            'qty' => $request->count,
        ]);
        $this->actionLog($request->productId,Auth::user()->id,'addtocart');
        return to_route('userHome');
    }

    //Cart Page
    public function cart()
    {
        $cart = Cart::select('products.id as product_id', 'carts.id as cart_id', 'products.photo', 'products.name', 'products.price', 'carts.qty')
            ->leftJoin('products', 'carts.product_id', 'products.id')
            ->where('carts.user_id', Auth::user()->id)
            ->get();
        $total = 0;
        foreach ($cart as $item) {
            $total += $item->price * $item->qty;
        }
        return view('user.home.cart', compact('cart', 'total'));
    }

    //Cart delete
    public function cartDelete(Request $request)
    {
        $cartId = $request->cartId;
        Cart::where('id', $cartId)->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'cart deleted successfully',
        ], 200);
    }

    //Product Api
    public function productList()
    {
        $product = Product::get();
        return response()->json([
            'data' => $product,
            'status' => 'success'
        ], 200);
    }

    //payment
    public function cartTemp(Request $request)
    {
        $orderArr = [];
        foreach ($request->all() as $item) {
            array_push($orderArr, [
                'user_id' => $item['user_id'],
                'product_id' => $item['product_id'],
                'count' => $item['qty'],
                'status' => 0,
                'order_code' => $item['order_code'],
                'total_amount' => $item['total_amount']
            ]);
        }
        Session::put('cartTemp', $orderArr);
        return response()->json([
            'status' => 'success'
        ], 200);
    }

    // payment page
    public function payment()
    {
        $payment = Payment::orderBy('account_type', 'asc')->get();
        $orderProduct = Session::get('cartTemp');

        return view('user.home.payment', compact('payment', 'orderProduct'));
    }

    //order
    public function order(Request $request)
    {
        $request->validate([
            'userName' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'paymentType' => 'required',
            'payslipImage' => 'required'
        ]);

        //store payment history data in database
        $paymentHistoryData = [
            'user_name' => $request->userName,
            'phone' => $request->phone,
            'address' => $request->address,
            'payment_method' => $request->paymentType,
            'order_code' => $request->orderCode,
            'total_amount' => $request->totalAmount
        ];
        if ($request->hasFile('payslipImage')) {
            $fileName = uniqid() . $request->file('payslipImage')->getClientOriginalName();
            $request->file('payslipImage')->move(public_path() . '/payslip/', $fileName);
            $paymentHistoryData['payslip_image'] = $fileName;
        }
        PaymentHistory::create($paymentHistoryData);

        //store order product in order table and clear cart
        $orderProduct = Session::get('cartTemp');


        foreach ($orderProduct as $item) {
            Order::create([
                'user_id' => $item['user_id'],
                'product_id' => $item['product_id'],
                'count' => $item['count'],
                'status' => $item['status'],
                'order_code' => $item['order_code']
            ]);
            Cart::where('user_id', $item['user_id'])->where('product_id', $item['product_id'])->delete();
        }


        return to_route('product#orderList');
    }
    //orderlist page
    public function orderList()
    {
        $order = Order::where('user_id', Auth::user()->id)
            ->groupBy('order_code')
            ->orderBy('created_at','desc')
            ->get();



        return view('user.home.orderList',compact('order'));
    }

    //Product Comment
    public function productComment(Request $request){
           Comment::create([
                'user_id' => Auth::user()->id,
                'product_id' => $request->productId,
                'message' => $request->customerComment
           ]);
           $this->actionLog($request->productId,Auth::user()->id,'comment');
           return back();
    }

    //Comment Delete
    public function commentDelete(Request $request,$id){
        Comment::where('id',$id)->delete();
        return back();
    }

    //Product Rating
    public function rating(Request $request){
      Rating::updateOrCreate([
        'user_id'=>Auth::user()->id,
        'product_id'=>$request->productId,
      ],[
        'product_id'=>$request->productId,
        'user_id'=>Auth::user()->id,
        'count'=>$request->productRating
      ]);
      $this->actionLog($request->productId,Auth::user()->id,'rating');
      return back();
    }

    // Action log activity
    private function actionLog($productId,$userId,$actionLog){
            Actionlog::create([
                'user_id'=>$userId,
                'product_id'=>$productId,
                'action'=>$actionLog
            ]);

    }
}
