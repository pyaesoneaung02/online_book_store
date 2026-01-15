<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{
    //

    public function CreateProductView(){
        $categories = Category::get();
        return view('Admin.Product.createPage',compact('categories'));
    }

    //create books
    public function CreateProduct(Request $request)
    {
        $this->ProductValidationCheck($request, "create");
        $product = $this->GetProductData($request);
        if ($request->hasFile('photo')) {
            $fileName = uniqid() . $request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path() . '/product/', $fileName);
            $product['photo'] = $fileName;
        }
        Product::create($product);
        Alert::success('book create', 'book created successfully');
       return back();
    }
    //Product list
    public function ProductList($amt = 'default'){
        $products = Product::select('categories.name as category_name', 'products.id', 'products.name', 'products.photo', 'products.price', 'products.category_id', 'products.stock','products.author')
            ->leftJoin('categories', 'products.category_id', 'categories.id')
            ->when(request('searchKey'), function ($query) {
                $query->whereAny(['categories.name', 'products.name'], 'like', '%' . request('searchKey') . '%');
            });
        if ($amt != 'default') {
            $products = $products->where('stock', '<=', 3);
        }
        $products = $products->orderBy('products.created_at', 'desc')->get()->toArray();



        return view('Admin.Product.productList', compact('products'));
    }
    //update Page
    public function UpdatePage($id)
    {
        $categories = Category::get();
        $products = Product::where('id', $id)->first();

        return view('Admin.Product.update', compact('products', 'categories'));
    }
    //update product
    public function UpdateProduct(Request $request)
    {

        $this->ProductValidationCheck($request, "update");

        $products = $this->GetProductData($request);

        if ($request->hasFile('photo')) {

            if (file_exists(public_path('product/' . $request->oldPhoto))) {

                unlink(public_path('product/' . $request->oldPhoto));
            }
            $fileName = uniqid() . $request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path() . '/product/', $fileName);
            $products['photo'] = $fileName;
        } else {
            $products['photo'] = $request->oldPhoto;
        }


        Product::where('id', $request->productId)->update($products);
        Alert::success('update success', 'updated successfully');
        return to_route('product#list');
    }
    //delete product
    public function DeleteProduct($id)
    {
        Product::where('id', $id)->delete();
        Alert::success('delete product', 'product deleted successfully');
        return to_route('product#list');
    }
    //product detail Page
    public function DetailPage(Request $request, $id)
    {

        $products = Product::select('categories.name as category_name', 'products.id', 'products.name', 'products.photo', 'products.price', 'products.category_id', 'products.stock','products.description')
                                ->leftJoin('categories', 'products.category_id', 'categories.id')
                                ->where('products.id', $id)->first();

return view('Admin.Product.detail', compact('products'));
    }

    //here are private functions
    private function GetProductData($request)
    {
        return [
            'name' => $request->productName,
            'author' => $request->author,
            'category_id' => $request->categoryId,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,

        ];
    }

    private function ProductValidationCheck($request, $action)
    {
        $rules = [

            'productName' => 'required',
            'categoryId' => 'required',
            'author' => 'required',
            'price' => 'required|numeric|min:1',
            'stock' => 'required|numeric|max:999',
            'description' => 'required|max:5000'
        ];
        $rules['photo'] = $action == 'create' ? 'required|mimes:png,jpg,jpeg,svg,webp|file' : 'mimes:png,jpg,jpeg,svg,webp|file';
        $messages = [];

        $request->validate($rules, $messages);
    }
}
