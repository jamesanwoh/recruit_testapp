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
            <h1 class="text-center">Do You Need A Job? Register Your Account</h1>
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

                    <h4>Register Here To Signup</h4>
                    <hr>

              <form action="{{route('create')}}" method="post" class="row g-3" enctype="multipart/form-data">
                   @csrf
              <div class="col-md-6">
                <label for="inputEmail4" class="form-label">First Name</label>
                <input type="text" class="form-control" id="" name="first_name">
              </div>
              <div class="col-md-6">
                <label for="inputEmail4" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="" name="last_name">
              </div>
              <div class="col-md-6">
                <label for="inputEmail4" class="form-label">Email</label>
                <input type="email" class="form-control" id="inputEmail4" name="email">
              </div>
              <div class="col-md-6">
                <label for="inputEmail4" class="form-label">Phone</label>
                <input type="number" class="form-control" id="inputEmail4" name="phone">
              </div>
              <div class="col-md-6">
                <label for="inputPassword4" class="form-label">Password</label>
                <input type="password" class="form-control" id="inputPassword4" name="password">
              </div>
               <!-- <div class="col-md-6">
                <label for="inputFile" class="form-label">Upload your profile picture</label>
                <input type="file" class="form-control" name="profile_picture">
              </div> -->
              <div class="col-md-6">
                <label for="inputAddress" class="form-label">Address</label>
                <input type="text" class="form-control" id="inputAddress" placeholder="1234 Main St" name="address">
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-primary">Register</button>
              </div>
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