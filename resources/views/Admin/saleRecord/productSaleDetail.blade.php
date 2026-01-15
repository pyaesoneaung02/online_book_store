@extends('Admin.layout.master')

@section('content')
    <div class="container-fluid">
        <a href="{{route('saleInformation')}}"><i class="fa-solid fa-arrow-left-log"></i>Back</a>
        <div class="row">
            <div class="card col-5 shadow-sm m-4 col">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-5">Name:</div>
                        <div class="col-7">{{$paymentHistories->user_name}}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Phone:</div>
                        <div class="col-7">@if ($paymentHistories->phone != $productSaleDetails[0]->user_phone)  {{ $paymentHistories->phone}}/ @endif
                            {{$productSaleDetails[0]->user_phone}}
                       </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Addr:</div>
                        <div class="col-7">  {{ $paymentHistories->address}}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Order Code:</div>
                        <div class="col-7 " id="orderCode">{{$paymentHistories->order_code}}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Order Date:</div>
                        <div class="col-7">{{$paymentHistories->created_at}}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Total Price:</div>
                        <div class="col-7">{{$paymentHistories->total_amount}}mmk <br>
                            <small class="text-danger ms-1">(Contain delivery fees)</small>
                        </div>

                    </div>
                </div>
            </div>
            <div class="card col-5 shadow-sm m-4 col">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-5">Phone Number:</div>
                        <div class="col-7">{{$paymentHistories->phone}}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Payment Method:</div>
                        <div class="col-7">{{$paymentHistories->payment_method}}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Purchase Date:</div>
                        <div class="col-7">{{$paymentHistories->created_at->format('j-F-Y h:m')}}</div>
                    </div>
                    <div class="row mb-3">
                        <img style="width: 150px" src="{{ asset('payslip/' . $paymentHistories->payslip_image)}}" alt="">
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <div class="d-flex justify-content-between">
                    <div class="class">
                        <h6 class="m-0 font-weight-bold text-primary">Order Board</h6>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover shadow-sm " id="productTable" width="100%" cellspacing="0">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Product Price</th>
                                <th>Order Qty </th>
                                <th>Available Stock</th>
                                <th>Total Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($productSaleDetails as $item)
                                <tr>
                                    <input type="hidden" name="" class="productId" value="{{$item->product_id}}">
                                    <input type="hidden" name="" class="orderCount" value="{{$item->order_count}}">
                                    <td>
                                        <img src="{{asset('product/' . $item->product_photo)}}" alt="Product Photo" class="img-thumbnail w-50">
                                    </td>
                                    <td>{{$item->product_name}}</td>
                                    <td>{{$item->product_price}}mmk</td>
                                    <td>{{$item->order_count}}@if($item->available_stock < $item->order_count) <span class="text-danger">(Out of stock)</span>@endif</td>
                                    <td class="text-primary">{{$item->available_stock}}</td>
                                    <td>{{$item->product_price * $item->order_count}}mmk</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection




