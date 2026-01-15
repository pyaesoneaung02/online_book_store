@extends('Admin.layout.master')

@section('content')
<div class="container-fulid">
    {{-- Begin page heading --}}

    <div class="">
        <div class="row">
            <div class="col-5 offset-2">
                <a href="{{ route('category#list')}}" class="btn btn-sm bg-dark text-white mb-3 mt-2">back</a>
                <div class="card ">
                    <div class="card-body shadow ">
                        <form action="{{ route('change#password')}}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="" class="form-label">Old password</label>
                                <input type="password" name="oldPassword" class="form-control @error('oldPassword')
                                    is-invalid
                                @enderror" >
                                @error('oldPassword')
                                    <small class="invalid-feedback">{{ $message}}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">New password</label>
                                <input type="password" name="newPassword" class="form-control @error('newPassword')
                                    is-invalid
                                @enderror" >
                                @error('newPassword')
                                    <small class="invalid-feedback">{{ $message}}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">Confirm password</label>
                                <input type="password" name="confirmPassword" class="form-control @error('confirmPassword')
                                    is-invalid
                                @enderror" >
                                @error('confirmPassword')
                                    <small class="invalid-feedback">{{ $message}}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <input type="submit" class="form-control btn btn-outline-secondary" value="Change">
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
