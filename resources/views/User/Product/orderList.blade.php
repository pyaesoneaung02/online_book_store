@extends('User.layout.master')
@section('content')
<div class="container" style="margin-top:170px">
    <div class="row">
        <table class="table table-hover shadow-sm">
            <thead class="bg-primary text-white">
                <tr>
                    <th>Date</th>
                    <th>Order Code</th>
                    <th>Order Status</th>
                 </tr>
            </thead>
            @if (count($order) != 0)
            <tbody>
                @foreach ($order as $item )
                <tr>
                    <td>{{$item['created_at']->format('j-F-Y')}}</td>
                    <td>{{$item->order_code}}</td>
                    <td>
                        @if ($item->status== 0)
                            <span class="btn btn-warning btn-sm rounded shadow-sm">Order On Pending</span>
                        @elseif($item->status == 1)
                            <span class="btn btn-success btn-sm rounded shadow-sm">Accept Order</span><span class="text-success">Pease wait! Order on process</span>
                        @elseif($item->status == 2)
                            <span class="btn btn-danger btn-sm rounded shadow-sm">Reject Order</span>
                        @endif
                    </td>
                </tr>
                @endforeach

            </tbody>
            @else
               <h1 class="text-danger">You don't have any orders</h1>
            @endif
        </table>
    </div>

</div>


@endsection
