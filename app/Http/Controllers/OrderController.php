<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\PaymentHistory;

class OrderController extends Controller
{
    //orderList Page
    public function orderListPage(Request $request){
        $orders = Order::
        select('orders.id','orders.order_code','users.name as user_name','orders.created_at','orders.status')
        ->leftJoin('users','users.id','orders.user_id')
        ->when(request('searchKey'),function($query){
            $query->whereAny(['orders.order_code','users.name'],'like','%'.request('searchKey').'%');
        })
        ->orderBy('orders.created_at','desc')
        ->groupBy('orders.order_code')
        ->get();


        return view('Admin.Order.list',compact('orders'));
    }

    public function orderDetails($orderCode){
        $orderProducts = Order::select('users.name as user_name','users.nick_name as user_nick_name','users.phone as user_phone','users.email as user_email','users.address as user_address',
                                        'products.name as product_name','products.id as product_id','products.stock as available_stock','products.price as product_price','products.photo as product_photo',
                                        'orders.count as order_count','orders.order_code as order_code','orders.created_at as order_created_at')
                                ->leftJoin('products','orders.product_id','products.id')
                                ->leftJoin('users','orders.user_id','users.id')
                                ->where('orders.order_code',$orderCode)
                                ->get();


        $paymentHistories = PaymentHistory::where('order_code',$orderCode)->first();

     $confirmStatus = [];
     $status = true;
        foreach($orderProducts as $item){
           array_push($confirmStatus,$item->available_stock < $item->order_count?false:true);
        }
        foreach($confirmStatus as $item){
            if($item == false){
                $status = false ; break;
            }
        }

        return view('Admin.Order.orderDetail',compact('orderProducts','paymentHistories','status'));
    }

    //chnageStatus
    public function changeStatus(Request $request){

        $order = Order::where('order_code',$request['order_code'])->update([
            'status'=>$request['status'],
        ]

        );
        return response()->json([
            'status' =>'success'
        ],200);
    }

    //confirm Order
    public function confirmOrder(Request $request){
            Order::where('order_code',$request[0]['order_code'])->update([
                'status' => 1
            ]);
            foreach($request->all() as $item){
                Product::where('id',$item['product_id'])->decrement('stock',$item['order_count']);
            }
            return response()->json([
                'status' =>'success'
            ],200);
    }

    //reject order
    public function rejectOrder(Request $request){
        Order::where('order_code',$request['orderCode'])->update([
            'status' => 2
        ]);
        return response()->json(['status' => 'success'],200);
    }

    //sale Information
    public function saleInformation(Request $request){
            $orders = Order::select('orders.created_at as created_at','orders.order_code as order_code','orders.status as order_status','users.name as user_name')
            ->leftJoin('users','users.id','orders.user_id')
            ->when(request('searchKey'),function($query){
                $query->whereAny(['orders.order_code','users.name'],'like','%'.request('searchKey').'%');
            })
            ->where('orders.status',1)
            ->groupBy('orders.order_code')
            ->orderBy('orders.created_at','desc')
            ->get();


        return view('Admin.saleRecord.saleInformation',compact('orders'));

    }

    //productSaleDetail
    public function productSaleDetail(Request $request,$orderCode){
            $productSaleDetails = Order::select('users.name as user_name','users.nick_name as user_nick_name','users.phone as user_phone','users.email as user_email','users.address as user_address',
                                        'products.name as product_name','products.id as product_id','products.stock as available_stock','products.price as product_price','products.photo as product_photo',
                                        'orders.count as order_count','orders.order_code as order_code','orders.created_at as order_created_at')
            ->leftJoin('users','orders.user_id','users.id')
            ->leftJoin('products','orders.product_id','products.id')
            ->where('orders.order_code',$orderCode)
            ->get();
            $paymentHistories = PaymentHistory::where('order_code',$orderCode)->first();

    // dd($productSaleDetails->toArray());
        return view('Admin.saleRecord.productSaleDetail',compact('productSaleDetails','paymentHistories'));
    }
}

