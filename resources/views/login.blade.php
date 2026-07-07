<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LARMAT RECRUITING AGENCY</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

<div class="container">

    <!-- Header -->
    <div class="row bg-secondary align-items-center py-2">

        <div class="col-md-3">
            <img src="logo.png" class="img-fluid" alt="Logo">
        </div>

        <div class="col-md-9">

            <nav class="navbar navbar-expand-lg navbar-dark">

                <div class="container-fluid">

                    <a class="navbar-brand" href="{{ route('home') }}">home</a>

                    <button class="navbar-toggler"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#navbarNav">

                        <span class="navbar-toggler-icon"></span>

                    </button>

                    <div class="collapse navbar-collapse" id="navbarNav">

                        <ul class="navbar-nav me-auto">

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('services') }}">services</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('contact') }}">contact</a>
                            </li>

                        </ul>

                        <ul class="navbar-nav">

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">Login</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">Sign Up</a>
                            </li>

                        </ul>

                    </div>

                </div>

            </nav>

        </div>

    </div>

    <!-- Welcome Card -->
    <div class="card mt-3">
        <div class="card-body">
            <h1 class="text-center">Login As a User to Your Account</h1>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row mt-3">

        <!-- Left Column -->
        <div class="col-md-12">

            <div class="card">
                {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

                <div class="card-body">

                    <h4>Login As a User to Your Account</h4>
                    <hr>

                    <form action="{{route('loginProcess')}}" method="post" >
                      <div class="row mb-3">
                        <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
                        <div class="col-sm-10">
                          <input type="email" class="form-control" id="inputEmail3" name="email">
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label for="inputPassword3" class="col-sm-2 col-form-label">Password</label>
                        <div class="col-sm-10">
                          <input type="password" class="form-control" id="inputPassword3" name="password">
                        </div>
                      </div>

                      <button type="submit" class="btn btn-primary">Sign in</button>
                    </form>

                </div>

            </div>

        </div>

    </div>

    <!-- Footer -->
    <hr>

    <div class="row bg-secondary text-white py-3">

        <div class="col-md-6 text-start">
            &copy; 2026
        </div>

        <div class="col-md-6 text-end">
            Powered by Blue Dev
        </div>

    </div>

</div>


</body>
</html>