@extends('Admin.layout.master')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between my-2">

        <div>
            <div class="py-5">
                <form action="{{route('saleInformation')}}" method="GET">
                    @csrf
                <div class="d-flex justify-content-center">
                    <input type="text" name="searchKey" value="{{request('searchKey')}}" class="form-control" placeholder="Enter search key...">
                <button type="submit" class="btn"><i class="fa fa-search"></i></button>
                </div>
            </form>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <table class="table table-hover shadow-sm">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>Date</th>
                        <th>Order Code</th>
                        <th>User Name</th>
                        <th>Order Status</th>
                    </tr>
                </thead>

                <tbody>
                    @if(count($orders) != 0)
                    @foreach ($orders as $item )
                   <tr>
                    <input type="hidden" value="{{ $item->order_code}}" class="orderCode" name="orderCode">
                    <td>{{ $item->created_at->format('j-F-Y')}}</td>
                    <td><a href="{{ route('productSaleDetail',$item->order_code)}}" class="text-decoration-none">{{ $item->order_code}}</a></td>
                    <td>{{ $item->user_name}}</td>
                    <td>@if($item->order_status == 1) <span class="text-success">Accepted Order</span> @endif</td>
                    </tr>
                    @endforeach
                    @else
                    <h1 class="text-danger">There is no Sale Records!!</h1>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
