@extends('Admin.layout.master')

@section('content')
<div class="container-fluid">
    {{-- DataTales Eample --}}
    <div class="card shadow mb-4 col">
        <div class="card-header py-3">
            <div class="">
                <div class="">
                    <h6 class="m-0 font-weight-bold text-primary">Account Information</h6>
                </div>
            </div>
        </div>
        <form action="">
            @csrf
            <div class="card-body">
                <div class="row ">
                    <div class="col-3">

                        <img class="img-profile img-img-thumbnail w-100 rounded shadow-sm " id="output" src="{{ asset(Auth::user()->profile == null? 'Admin/assets/images/users/1.jpg': 'profile/'.Auth::user()->profile)}}">


                    </div>
                    <div class="col">
                        <div class="row mt-3">

                            <span class="h4 text-primary">Name:</span><div class="col h5">{{ Auth::user()->name == null ? Auth::user()->nickname :  Auth::user()->name}}</div>
                        </div>

                        <div class="row mt-3">

                            <span class="h4 text-primary">Email:</span><div class="col h5">{{  Auth::user()->email == null ? '...' :  Auth::user()->email}}</div>
                        </div>


                            <div class="row mt-3">

                                <span class="h4 text-primary">Phone:</span> <div class="col h5">{{  Auth::user()->phone == null ? '...' :  Auth::user()->phone}}</div>

                            </div>
                            <div class="row mt-3">

                                <span class="h4 text-primary">Address:</span> <div class="col h5">{{  Auth::user()->address == null ? '...' :  Auth::user()->address}}</div>
                            </div>
                            <div class="row mt-3">

                                <span class="h4 text-primary">Role:</span><div class="col h5 text-danger">{{  Auth::user()->role}}</div>
                            </div>
                            <a href="{{ route('change#password#view')}}" class="btn bg-dark text-white btn-sm mt-3 shadow-sm rounded"><i class="fa-solid fa-lock"></i>Change Password</a>
                            <a href="{{ route('edit#profile#view') }}" class="btn bg-primary text-white btn-sm mt-3 shadow-sm rounded"><i class="fa-solid fa-pen-to-square"></i>Edit Profile</a>

                    </div>
                </div>
            </div>

        </form>
    </div>
        </div>
@endsection
