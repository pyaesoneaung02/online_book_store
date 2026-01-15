@extends('User.layout.master')

@section('content')
    <div class="checkout">
        <div class="container-fluid">
           <form action="{{ route('user#order') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-lg-8">

                    <div class="checkout-inner">
                        <div class="billing-address">
                            <h2>Billing Address</h2>
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Name</label>
                                    <input type="text" name="userName" id=""
                                        class="form-control @error('userName') is-invalid

                                                @enderror"
                                        readonly value="{{ Auth::user()->name }}" placeholder="Enter username...">
                                    @error('userName')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>


                                <div class="col-md-6">
                                    <label>Mobile No</label>
                                    <input type="text" name="phone" id=""
                                        class="form-control @error('phone') is-invalid

                                                @enderror"
                                        value="{{ old('phone', Auth::user()->phone) }}" placeholder="09xxxxxxxxx...">
                                    @error('phone')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label>Order Code</label>
                                    <input class="form-control" type="text" name="orderCode" placeholder="Order Code" readonly
                                        value="{{ $orderProduct[0]['order_code'] }}">
                                        <input type="hidden" name="totalAmount" value="{{ $orderProduct[0]['total_amount']}}">
                                </div>
                                <div class="col-md-6">
                                    <label>Payslip Image</label>
                                    <input type="file" name="payslipImage" id=""
                                            class="form-control @error('payslipImage')
                                        is-invalid
                                    @enderror">
                                        @error('payslipImage')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                </div>
                                <div class="col-md-12">
                                    <select name="paymentType"
                                        class="form-select @error('paymentType')
                                    is-invalid
                                @enderror">


                                        @error('paymentType')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                        <option value="">Choose Payment Method</option>

                                        @foreach ($payment as $item)
                                            <option value="{{ $item->account_type }}" @if (old('paymentType') == $item->account_type) selected

                                            @endif >{{ $item->account_type }}
                                            </option>
                                        @endforeach


                                    </select>
                                </div>

                                <div class="col-md-12">
                                    <label>Address</label>
                                    <input type="text" name="address" id=""
                                        class="form-control @error('address')
                                                    is-invalid
                                                @enderror"
                                        value="{{ old('address', Auth::user()->address) }}" placeholder="Enter address...">
                                    @error('address')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>



                            </div>
                        </div>


                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="checkout-inner">
                        <div class="checkout-summary">
                            <h1>Cart Total</h1>

                            <p class="sub-total">Sub Total<span>{{ $orderProduct[0]['total_amount'] }}$</span></p>

                            <h2 >Grand Total<span>{{ $orderProduct[0]['total_amount']}}$</span></h2>
                        </div>

                        <div class="checkout-payment">
                            <div class="payment-methods">
                                <h1>Payment Methods</h1>
                                <div class="payment-method">
                                    @foreach ($payment as $item)
                                <div class="mb-1">
                                    <b>{{ $item->account_type }}</b>(Name: {{ $item->account_name }})
                                </div>
                                Account: {{ $item->account_number }}
                                <hr>
                            @endforeach

                                </div>

                            </div>
                            <div class="checkout-btn">
                                <button type="submit">Place Order</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
           </form>
        </div>
    </div>
@endsection
