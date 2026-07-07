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
            <h1 class="text-center">Welcome to LARMAT RECRUITING AGENCY</h1>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row mt-3">

        <!-- Left Column -->
        <div class="col-md-6">

            <div class="card">

            <div class="card-body">

                    <h4>Are you a recruiter?</h4>
                    <hr>

                    <p>Click the button below to register Your organisation</p>

                    <a href="{{route('register_company')}}"><button
                        type="button"
                        class="btn btn-primary" >


                        Register As Recruiter

                    </button></a>

                    <a href="{{route('login_company')}}"><button
                        type="button"
                        class="btn btn-secondary" >


                        Login as recruiter

                    </button></a>

                </div>

                <div class="card-body">

                    <h4>View Avaliable Jobs</h4>
                    <hr>
                  @forelse ($jobs ?? [] as $index => $job)
                    {{ $index + 1 }}. {{ $job->job_title }} <br>
                    {{ $job->job_description }} <br>
                    {{ $job->start_date }} - {{ $job->end_date }} <br>
                  @empty
                    <p>No jobs available.</p>
                  @endforelse
                    <!-- <button
                        type="button"
                        class="btn btn-primary" 
                        data-bs-toggle="modal"
                        data-bs-target="#projectModal">

                        Click Here for More

                    </button> -->

                </div>



            </div>

        </div>

        <!-- Right Column -->
        <div class="col-md-6">

            <div class="card mb-3">

                <div class="card-body">

                    <h5>What We Do</h5>
                    <hr>

                    One of these projects is very valuable because each design can take you somewhere new.

                </div>

            </div>

            <div class="card">

                <div class="card-body">

                    <h5>About Us</h5>
                    <hr>

                    A lot is happening because technology continues to grow rapidly.<br><br>

                    Hi! I'm glad to meet you.<br>
                    My name is Michael Victor.<br>
                    This page showcases my projects and experience.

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

<!-- Modal -->
<div class="modal fade" id="projectModal" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">Note</h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                Pay before service = <strong>$1000</strong> per click.

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    Close

                </button>

                <a href="Bootstrap9.html" class="btn btn-primary">
                    Next
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>