<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use App\Models\Order;
use App\Models\Comment;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    //
    //direct view user home page

    public function categoryList($categoryId = null)
    {
        $categories = Category::get();
        // if(request('sortingType')){
        //     dd(explode(",",request('sortingType')));
        // }
        $products = Product::select('products.id', 'products.name', 'products.price', 'products.description', 'categories.name as category_name', 'products.photo')
            ->leftJoin('categories', 'categories.id', 'products.category_id')
            //search by name
            ->when(request('searchKey'),function($query){
                $query=$query->where('products.name','like','%'.request('searchKey').'%');
            })
            ->when(request('categoryId'),function($query){
                $query->where('products.category_id',request('categoryId'));
            })
           ->get();
           $comments = Comment::where('user_id',Auth::user()->id)->get();
           $orders = Order::where('user_id',Auth::user()->id)->groupBy('order_code')->where('status','1')->get();
           $owner = User::where('role','superadmin')->first();

        return view('User.home.userHome', compact('products','categories','comments','orders','owner'));
    }
}
