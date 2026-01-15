@extends('Admin.layout.master')

@section('content')
    <div class="container-fluid">
        @if (count($contactList) != 0)
        <div class="row">
            @foreach ($contactList as $item )
            <div class="col-md-4 col-sm-2">
                <div class="card mx-2 my-3" style="width: 18rem;">
                    <img src="{{ asset($item->user_photo == null? 'Admin/assets/images/users/1.jpg': 'profile/'.$item->user_photo)}}" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">{{$item->title}}</h5>
                        <p class="card-text">{{Str::words($item->message, 10, ' >>>');}}</p>
                        <a href="{{route('contactDetail',$item->contact_id)}}" class="btn btn-primary">see more</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
            <h1 class="text-danger">There is no contact lists</h1>
        @endif
    </div>
@endsection
