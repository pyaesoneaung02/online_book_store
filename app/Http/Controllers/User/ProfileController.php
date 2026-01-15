<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class ProfileController extends Controller
{

    //profilePage
    public function profilePage(){
        return view('User.profile.profile');
    }
    //editProfile page
    public function editProfilePage(){
        return view('User.profile.editProfile');
    }

    //update profile
    public function updateProfile(Request $request){
        // dd($request->all());
        $this->profileValidationCheck($request);
       $data= $this->requestProfileData($request);
       if($request->hasFile('image')){

        //delete old image
        if(Auth::user()->profile != null){
            if(file_exists(public_path('profile/'.Auth::user()->profile))){
                unlink(public_path('profile/'.Auth::user()->profile));
            }
        }
            //store new image
            $fileName= uniqid() . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path().'/profile',$fileName);
            $data['profile']=$fileName;
       }else{
        $data['profile']=Auth::user()->profile;
       }
       User::where('id',Auth::user()->id)->update($data);

       Alert::success('success Message','profile updated successfully');
            return redirect(route('profile#Page'));
    }

    //passwordChangePage
    public function passwordChangePage(){
        return view('User.profile.changePassword');
    }
    public function passwordChange(Request $request){
        $this->passwordValidationCheck($request);
     $currentLoginPassword = Auth::user()->password;
     if(Hash::check($request->oldPassword,$currentLoginPassword)){
         User::where('id',Auth::user()->id)->update([
             'password'=>Hash::make($request->newPassword),
         ]);
         Alert::success('password change','password changed successfully');
     return redirect(route('userHome'));

     }else{
         Alert::error('Error Message','Old password is incorrect');
         return back();
     }

 }

    //private functions

    //PasswordValidationCheck
    private function passwordValidationCheck($request){
        $request->validate([
            'oldPassword'=>'required',
            'newPassword'=>'required|min:8|max:15',
            'confirmPassword'=>'required|same:newPassword'
        ]);
    }

    //Request ProfileData
    private function requestProfileData( $request){
        return [
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'address'=>$request->address,
        ];
    }

    //profileValidationCheck
    private function profileValidationCheck($request){
        $request->validate([
            'name'=>'required',
            'email'=>'required|unique:users,email,'.Auth::user()->id,
            'phone'=>'required|min:8|max:15,phone,'.Auth::user()->id,
            'image'=>'mimes:png,svg,jpeg,jpg,webp|file'

        ]);
    }

}

