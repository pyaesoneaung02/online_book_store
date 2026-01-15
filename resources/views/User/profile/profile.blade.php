@extends('User.layout.master')

@section('content')
    {{-- Begin Page Content --}}
    <div class="container-fluid py-5 mb-5 hero-header">
        {{-- DataTales Eample --}}
        <div class="card shadow mb-4 col">
            <div class="card-header py-3">
                <div class="">
                    <div class="">
                        <h6 class="m-0 font-weight-bold text-danger">Account Information</h6>
                    </div>
                </div>
            </div>
            <form action="">
                @csrf
                <div class="card-body">
                    <div class="row ">
                        <div class="col-sm-12">

                            <img class="img-profile img-img-thumbnail w-50 " id="output" src="{{ asset(Auth::user()->profile == null? 'Admin/assets/images/users/1.jpg': 'profile/'.Auth::user()->profile)}}">


                        </div>
                        <div class="col">
                            <div class="row mt-3">
                                <label for="" class="text-danger">Name:</label>
                                <div class="col h5">{{ Auth::user()->name == null ? Auth::user()->nickname :  Auth::user()->name}}</div>
                            </div>

                            <div class="row mt-3">
                                <label for="" class="text-danger">Email:</label>
                                <div class="col h5">{{  Auth::user()->email == null ? '...' :  Auth::user()->email}}</div>
                            </div>


                                <div class="row mt-3">
                                    <label for="" class="text-danger">Phone:</label>
                                    <div class="col h5">{{  Auth::user()->phone == null ? '...' :  Auth::user()->phone}}</div>

                                </div>
                                <div class="row mt-3">
                                    <label for="" class="text-danger">Address:</label>
                                    <div class="col h5">{{  Auth::user()->address == null ? '...' :  Auth::user()->address}}</div>
                                </div>
                                <div class="row mt-3">
                                    <label for="" class="text-danger">Role:</label>
                                    <div class="col h5 text-danger">{{  Auth::user()->role}}</div>
                                </div>
                                <a href="{{ route('passwordChange#Page')}}" class="btn bg-danger text-white btn-sm mt-3 shadow-sm"><i class="fa fa-lock"></i>Change Password</a>
                                <a href="{{ route('editProfile#Page')}}" class="btn bg-danger text-white btn-sm mt-3 shadow-sm"><i class="fa-solid fa-pen-to-square"></i>Edit Profile</a>

                        </div>
                    </div>
                </div>

            </form>
        </div>
            </div>
@endsection
