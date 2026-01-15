<?php

namespace App\Http\Controllers\Admin;

use App\Models\Contact;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ContactController extends Controller
{
    //
    //Contact list for admin
    public function contactList(Request $request){
        $contactList = Contact::select('users.name as user_name','users.nick_name as user_nick_name','users.phone as user_phone','users.profile as user_photo','contacts.title as title','contacts.message as message','contacts.id as contact_id')
        ->leftJoin('users','users.id','contacts.user_id')
        ->orderBy('contacts.created_at','desc')
        ->get();


    return view('Admin.contact.contactlist',compact('contactList'));
}

public function contactDetail($id){
        $contactDetail = Contact::select('users.name as user_name','users.nick_name as user_nick_name','users.phone as user_phone','users.profile as user_photo','users.email as user_email','contacts.title as title','contacts.message as message','contacts.id as contact_id')
        ->leftJoin('users','users.id','contacts.user_id')
        ->where('contacts.id',$id)
        ->first();
        // dd($contactDetail->toArray());

    return view('Admin.contact.contactDetail',compact('contactDetail'));
}
}
