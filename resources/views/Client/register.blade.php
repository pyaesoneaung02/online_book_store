<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Client Register Page</title>
    <link rel="stylesheet" href="{{ asset("Client/bootstrap/dist/css/bootstrap.min.css") }}">
</head>
<body>

<div class="container bg-dark p-3 rounded mt-5 col-7">
    <div class="col-6 offset-3 mt-1">
        <div>
            <h3 class="text-info">Sign up</h3>
        </div>
       <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="mb-3 form-control">
            User: <i class="fa-solid fa-user"></i>
            <input type="text" class="form-control @error('name')
                is-invalid
            @enderror" name="name" value="{{ old('name') }}" placeholder="Enter name">
            @error('name')
                <small class="invalid-feedback">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3 form-control">
            Email: <i class="fa-solid fa-envelope"></i>
            <input type="email" class="form-control @error('email')
                is-invalid
            @enderror" value="{{ old('email') }}" name="email" placeholder="Enter email">
            @error('email')
                <small class="invalid-feedback">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3 form-control">
            Password: <i class="fa-solid fa-lock"></i>
            <input type="password" class="form-control @error('password')
                is-invalid
            @enderror" name="password" placeholder="Enter password">
            @error('password')
                <small class="invalid-feedback">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3 form-control">
            Confirm Password: <i class="fa-solid fa-key"></i>
            <input type="password" class="form-control @error('password_comfirmation')
                is-invalid
            @enderror" name="password_confirmation" placeholder="Enter password">
            @error('password_confirmation')
                <small class="invalid-feedback">{{ $message }}</small>
            @enderror
        </div>
        <div>
            <input type="submit" class="btn btn-outline-primary rounded " value="Sign up">
        </div>
       </form>
        <div class="mt-2">
            <h6 class="text-success"> Already have an account? </h6><a href="{{url('/')}}"
                class="text-decoration-none d-block"><span class="text-success">Sign in Here!</span></a>
        </div>
    </div>
</div>
</body>
</html>
