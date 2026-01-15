<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use App\Models\Contact;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class ContactController extends Controller
{
    //contact page

    public function contact(){
        $owner = User::where('role','superadmin')->first();

        return view('User.Contact.contact',compact('owner'));
    }

    //Contact to Admin
    public function sendReport(Request $request){
        if($request->reportTitle != null && $request->reportDescription != null){
            Contact::create([
                'user_id'=>$request->userId,
                'title' =>$request->reportTitle,
                'message' =>$request->reportDescription
            ]);
            Alert::success('success message','report successfully');
            return back();
        }else{

            return back();
        }
    }



}
