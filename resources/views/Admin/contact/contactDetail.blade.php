@extends('Admin.layout.master')

@section('content')
<div class="container-fluid">
    <div class="row">

        <div class="col-6 offset-3">
            <a href="{{route('contactList')}}">Back</a>
            <div class="w-100" style="width: 18rem;">
                <img src="{{ asset($contactDetail->user_photo == null? 'Admin/assets/images/users/1.jpg': 'profile/'.$contactDetail->user_photo)}}" class="img-profile img-thumbnail" alt="profile.">
                <div>
                    <h5>Customer Name : {{ $contactDetail->user_name == null ? $contactDetail->user_nick_name :  $contactDetail->user_name}}</h5>
                    <h5>Customer phone : {{ $contactDetail->user_phone}}</h5>
                    <h5>Customer email : {{ $contactDetail->user_email}}</h5>

                </div>
                <div class="card-body">
                    <h5 class="card-title">{{$contactDetail->title}}</h5>
                    <p class="card-text">{{$contactDetail->message}}</p>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection
