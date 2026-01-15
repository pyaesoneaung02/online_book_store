<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Client Login Page</title>
    <link rel="stylesheet" href="{{ asset('Client/bootstrap/dist/css/bootstrap.min.css') }}">
</head>

<body>

    <div class="container bg-secondary p-3 rounded mt-5 col-7">
        <div class="col-6 offset-3 mt-3">
            <div>
                <h3 class="text-info">Sign in</h3>
            </div>
            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-3 form-control">
                    Email: <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email')
                        is-invalid
                    @enderror" placeholder="Enter email">
                    @error('email')
                        <small class="invalid-feedback">{{$message}}</small>
                    @enderror
                </div>
                <div class="mb-3 form-control">
                    Password: <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" class="form-control @error('password')
                        is-invalid
                    @enderror" placeholder="Enter password">
                    @error('password')
                        <small class="invalid-feedback">{{ $message }}</small>
                    @enderror
                </div>
                <div>
                    <input type="submit" class="btn btn-outline-primary rounded " value="Sign in">
                </div>
            </form>

            <div class="mt-2">
                <a href="{{ url('auth/google/redirect') }}">Login with google</a>


            </div>
            <div class="mt-2">
               <h6 class="text-white"> Don't have any account? </h6><a href="{{ route('client#register') }}" class="text-decoration-none d-block"><span class="text-primary">Sign Up Here!</span></a>
            </div>
        </div>
    </div>

</body>

</html>
