@extends('Admin.layout.master')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between my-2 py-5">
        @if (count($orders) != 0)
        <div>
            <div class="">
                <form action="{{route('orderList#page')}}" method="GET">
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
                        <th>Action</th>
                        <th>Status Sign</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $item )
                   <tr>
                    <input type="hidden" value="{{ $item->order_code}}" class="orderCode">
                    <td>{{ $item->created_at->format('j-F-Y')}}</td>
                    <td><a href="{{ route('orderDetails#page',$item->order_code)}}" class="text-decoration-none">{{ $item->order_code}}</a></td>
                    <td>{{ $item->user_name}}</td>
                    <td>

                        <select name="" id="" class="form-select statusChange">
                            <option value="0" @if ($item->status == 0) selected @endif>Pending</option>
                            <option value="1" @if ($item->status == 1) selected @endif>Accept</option>
                            <option value="2" @if ($item->status == 2) selected @endif>Reject</option>
                        </select>
                    </td>
                    <td>
                        @if ($item->status == 0)
                            <span class="text-warning"><i class="fa-solid fa-clock"></i></span>
                        @endif
                        @if ($item->status == 1)
                            <span class="text-success"><i class="fa-solid fa-check"></i></span>
                        @endif
                        @if ($item->status == 2)
                            <span class="text-danger"><i class="fa-solid fa-circle-xmark"></i></span>
                        @endif
                    </td>
                   </tr>
                    @endforeach

                </tbody>
            </table>

        </div>

        @else
        <div class="input-group">
            <div>
                <a href="{{ route('orderList#page') }}" class="btn bg-dark text-white">back</a>
            </div>
            <div class="text-danger h1">
                There is no orders!!
            </div>
        </div>

        @endif
    </div>
</div>
@endsection
@section('scriptSource')
    <script>
        $(document).ready(function(){
            $('.statusChange').change(function(){
               $changeStatus = $(this).val();
               $orderCode = $(this).parents("tr").find('.orderCode').val();
               $changeData = {
                'order_code' : $orderCode,
                'status' : $changeStatus
               };
               $.ajax({
                type : 'get',
                url : '/changeStatus',
                data : $changeData,
                dataType : 'json',
                success : function(res){
                    res.status == 'success'? location.reload(): '';
                }

               })

            })
        })
    </script>
@endsection
