<?php

namespace App\Http\Controllers\User;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Rating;
use App\Models\Comment;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Category;
use App\Models\ActionLog;
use Illuminate\Http\Request;
use App\Models\PaymentHistory;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ProductController extends Controller
{
    //

    public function productList(){
        $categories = Category::get();

        $products = Product::select('products.id', 'products.name','products.author', 'products.price', 'products.description', 'categories.name as category_name', 'products.photo')
            ->leftJoin('categories', 'categories.id', 'products.category_id')
            //search by name
            ->when(request('searchKey'),function($query){
                $query=$query->where('products.author','like','%'.request('searchKey').'%');
            })
            //order by name,price,created_at
            ->when(request('sortingType'),function($query){
               $sortRule = explode(",",request('sortingType'));
               $sortName ='products.' .$sortRule[0];
               $sortBy = $sortRule[1];
               $query = $query->orderBy($sortName,$sortBy);

            })
            ->when(request('categoryId'),function($query){
                $query->where('products.category_id',request('categoryId'));
            })
            ->paginate(6);
        return view('User.Product.productList',compact(['categories','products']));
    }

    public function productDetail(Request $request,$id){
        $categories = Category::get();

        $product = Product::select('products.id', 'products.name', 'products.price', 'products.description', 'categories.name as category_name', 'products.photo','products.stock as available_stock')
        ->leftJoin('categories', 'categories.id', 'products.category_id')
        ->where('products.id', $id)
        ->first();
    $productList = Product::select('products.id', 'products.name', 'products.price', 'products.description', 'categories.name as category_name', 'products.photo')
        ->leftJoin('categories', 'categories.id', 'products.category_id')
        ->where('categories.name', $product['category_name'])
        ->where('products.id', '!=', $product['id'])
        ->get();

        //comment
        $comment = Comment::select('comments.*','users.name as user_name','users.profile as user_profile')
        ->leftJoin('users','users.id','comments.user_id')
        ->where('comments.product_id',$id)
        ->orderBy('comments.created_at','desc')
        ->get();
        //rating
        $rating = Rating::where('ratings.product_id',$id)->avg('count');

        $userRating = Rating::where('ratings.product_id',$id)->where('ratings.user_id',Auth::user()->id)->first('count');
        $userRatings = $userRating == null? 0: $userRating['count'];
        $this->actionLog($id,Auth::user()->id,"seen");

        $viewers = Actionlog::where('product_id',$id)->where('action','seen')->get();
        $viewCount = count($viewers);



        return view('User.Product.productDetail',compact('product','categories','productList','comment','rating','userRatings','viewCount'));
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
        return to_route('product#cart');
    }
        //cart page
    public function cart(){
        $cart = Cart::select('products.id as product_id', 'carts.id as cart_id', 'products.photo', 'products.name', 'products.price', 'carts.qty')
        ->leftJoin('products', 'carts.product_id', 'products.id')
        ->where('carts.user_id', Auth::user()->id)
        ->get();

    $total = 0;
    foreach ($cart as $item) {
        $total += $item->price * $item->qty;
    }

        return view('User.Product.cart', compact('cart', 'total'));
    }

    //Cart delete
    public function cartDelete($id){
        Cart::where('id',$id)->delete();
        return back();


    }

//Product Api
public function ApiProductList()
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

    return view('User.Product.payment', compact('payment', 'orderProduct'));
}

    public function userOrder(Request $request)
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
        $orderProduct = Cart::get();
        foreach ($orderProduct as $item) {
            Order::create([
                'user_id' => $item['user_id'],
                'product_id' => $item['product_id'],
                'count' => $item['qty'],
                'status' => 0,
                'order_code' => $request->orderCode,
            ]);
            Cart::where('user_id', $item['user_id'])->where('product_id', $item['product_id'])->delete();
        }
        return to_route('order#list');
}
//orderlist page
public function orderList()
{
    $order = Order::where('user_id', Auth::user()->id)
                    ->orderBy('created_at','desc')
                    ->groupBy('order_code')
                    ->get();
    return view('User.Product.orderList',compact('order'));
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
    //private functions
    // Action log activity
    private function actionLog($productId,$userId,$actionLog){
        ActionLog::create([
            'user_id'=>$userId,
            'product_id'=>$productId,
            'action'=>$actionLog
        ]);

}
}
