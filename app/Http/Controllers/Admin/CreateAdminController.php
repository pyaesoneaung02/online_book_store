<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class CreateAdminController extends Controller
{
    //

    public function CreateAdminView(){
        return view('Admin.CreateAdmin.create');
    }
    public function CreateAdmin(Request $request){
        $this->CreateAdminAccountValidationCheck($request);
        $data=$this->RequestAdminAccountData($request);
        User::create($data);
        Alert::success('success message','Admin account created successfully');
        return to_route('admin#list#view');

    }
    public function AdminListView(){

        $data = User::select('id','name','email','address','phone','created_at','role','provider')
                        ->whereIn('role',['admin','superadmin'])
                        ->when(request('searchKey'),function($query){
                            $query->whereAny(['name','email','address','phone','provider'],'like','%'.request('searchKey').'%');
            })
                        ->get();

        // dd($data->toArray());

        return view('Admin.CreateAdmin.list',compact('data'));
    }

    public function DeleteAdmin($id){
        User::where('id',$id)->delete();
        Alert::success('delete success','Admin account deleted successfully');
        return back();
    }
    public function UserListView(){
        $userData = User::select('id','name','email','address','phone','created_at','role','provider')
        ->whereIn('role',['user'])
        ->when(request('searchKey'),function($query){
            $query->whereAny(['name','email','address','phone','provider'],'like','%'.request('searchKey').'%');
            })
       ->get();
        return view('User.home.list',compact('userData'));
    }

    //Here are private functions
    private function RequestAdminAccountData($request){
        return[
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=>'admin',

        ];
    }
    private function CreateAdminAccountValidationCheck($request){
        $request->validate([
            'name'=>'required|min:3|max:30',
            'email'=>'required|unique:users,email',
            'password'=>'required|min:6|max:15',
            'password_confirmation'=>'required|same:password',
        ]);
}
}
