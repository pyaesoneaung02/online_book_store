<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Category;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class CategoryController extends Controller
{
    //

    public function CategoryList(){
        $categories = Category::paginate(3);
        return view('Admin.Category.list',compact('categories'));
    }

    public function CreateCategory(Request $request){
        $this->ValidationCheck($request);
        Category::create([
            'name'=>$request->categoryName,
        ]);
        Alert::success('success message','category created successfully');

        return back();
    }

    public function DeleteCategory($id){

            Category::where('id',$id)->delete();
            Alert::success('success message','category deleted successfully');
            return back();


    }

    public function UpdateCategoryView($id){
        $category = Category::where('id',$id)->first();


       return view('Admin.Category.update',compact('category'));
    }

    public function UpdateCategory(Request $request,$id){
        $this->ValidationCheck($request);

        Category::where('id',$id)->update([
            'name'=>$request->categoryName,
            'updated_at'=>Carbon::now(),
        ]);

        Alert::success('success','category updated successfully');
        return to_route('category#list');
}


    //Here are private functions

    private function ValidationCheck($request){
        $request->validate([
            'categoryName' =>'required',
        ]);
    }
}
