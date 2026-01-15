<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ClientLoginController extends Controller
{
    //

    public function ClientLogin(){
        return view('Client.login');
    }

    public function AdminHome(){
        $users = User::where('role','user')->get();
        $admins = User::where('role','admin')->orWhere('role','superadmin')->get();
        $orders = Order::get();
        $pendingOrders = Order::where('status','0')->groupBy('order_code')->get();
        $acceptedOrders = Order::where('status','1')->groupBy('order_code')->get();
        $rejectedOrders = Order::where('status','2')->groupBy('order_code')->get();


        return view('Admin.home.adminHome',compact('users','admins','orders','pendingOrders','acceptedOrders','rejectedOrders'));
    }
    public function UserHome(){
        return to_route('category#list#user');
}
}
