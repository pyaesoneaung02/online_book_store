@extends('User.layout.master')

@section('content')
<div class="container-fulid py-5 my-5 hero-header">
    {{-- Begin page heading --}}

    <div class="">
        <div class="row">
            <div class="col offset-2 me-5">
                <a href="{{ route('profile#Page')}}" class="btn btn-sm bg-dark text-white mb-3">back</a>
                <div class="card ">
                    <div class="card-body shadow ">
                        <form action="{{ route('password#Change')}}" method="POST">
                            @csrf
                            <div class="col-md-4 mb-3">
                                <label for="" class="form-label">Old password</label>
                                <input type="password" name="oldPassword" class="form-control @error('oldPassword')
                                    is-invalid
                                @enderror" >
                                @error('oldPassword')
                                    <small class="invalid-feedback">{{ $message}}</small>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="" class="form-label">New password</label>
                                <input type="password" name="newPassword" class="form-control @error('newPassword')
                                    is-invalid
                                @enderror" >
                                @error('newPassword')
                                    <small class="invalid-feedback">{{ $message}}</small>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="" class="form-label">Confirm password</label>
                                <input type="password" name="confirmPassword" class="form-control @error('confirmPassword')
                                    is-invalid
                                @enderror" >
                                @error('confirmPassword')
                                    <small class="invalid-feedback">{{ $message}}</small>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <input type="submit" class="form-control btn btn-outline-dark" value="Change">
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
