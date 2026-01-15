<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class PaymentController extends Controller
{
    //payment view
    public function payment(){
        $payment = Payment::orderBy('created_at','desc')->paginate(4);
          return view('admin.payment.payment',compact('payment'));
    }
    //payment method

    public function paymentMethod(Request $request){
        $this->paymentMethodCheckValidation($request);
        Payment::create([
            'account_name'=>$request->accountName,
            'account_number'=>$request->accountNumber,
            'account_type'=>$request->accountType,
        ]);
        Alert::success('success message','payment created successfully');
        return back();

    }
    //edit page
    public function editPage(Request $request,$id){
        $payment = Payment::where('id',$id)
                            ->get();
        return view('admin.payment.paymentEdit',compact('payment'));
    }

    // payment direct update
    public function editPayment(Request $request,$id){
            $request->validate([
                'accountName'=>'required',
                'accountType'=>'required',
                'accountNumber'=>'required'
            ]);
            Payment::where('id',$id)->update([
                'account_name'=>$request->accountName,
                'account_number'=>$request->accountNumber,
                'account_type'=>$request->accountType
            ]);
            Alert::success('update message','updated successfully');
            return redirect(route('payment'));


    }



    //payment delete
    public function deletePayment($id){
        Payment::where('id',$id)->delete();
        Alert::success('delete Message','Payment deleted successfully');
        return back();
    }


    //
    //private function

    private function paymentMethodCheckValidation($request){
        $request->validate([
            'accountName'=>'required',
            'accountNumber'=>'required|numeric',
            'accountType'=>'required',
        ]);
    }

}
