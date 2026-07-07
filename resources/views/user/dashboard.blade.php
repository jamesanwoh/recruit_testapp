<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-start mb-4">

        <div>
            <h2>Your Profile Details</h2>

            <a href="{{ route('user.logout') }}" class="btn btn-danger mt-2">
                Logout
            </a>
        </div>

        <div class="text-center">

            @if(Auth::user()->profile_picture)
                <img
                    src="{{ asset('uploads/profile_pictures/' . Auth::user()->profile_picture) }}"
                    class="rounded-circle border border-3 shadow"
                    width="150"
                    height="150"
                    style="object-fit:cover;"
                    alt="Profile Picture">
            @else
                <img
                    src="{{ asset('/assets/img/default_avatar.jpg') }}"
                    class="rounded-circle border border-3 shadow"
                    width="150"
                    height="150"
                    style="object-fit:cover;"
                    alt="Default Avatar">
            @endif

            <div class="mt-2">
                <a href="#uploadAvatar">Change Avatar</a>
            </div>

        </div>

    </div>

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

    {{-- Success --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-3">
        <label class="form-label">First Name</label>
        <input
            type="text"
            class="form-control"
            value="{{ $user->first_name }}"
            readonly>
    </div>

    <div class="mb-3">
        <label class="form-label">Last Name</label>
        <input
            type="text"
            class="form-control"
            value="{{ $user->last_name }}"
            readonly>
    </div>

    <div class="mb-3">
        <label class="form-label">Phone Number</label>
        <input
            type="text"
            class="form-control"
            value="{{ $user->phone }}"
            readonly>
    </div>

    <div class="mb-3">
        <label class="form-label">Address</label>
        <input
            type="text"
            class="form-control"
            value="{{ $user->address }}"
            readonly>
    </div>

    <hr>

    <h4 id="uploadAvatar">Upload Profile Picture</h4>

    <form action="{{ route('user.addpicture') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <input
                type="file"
                name="profile_picture"
                class="form-control">
        </div>

        <button class="btn btn-primary">
            Upload Picture
        </button>

    </form>

    <hr class="my-5">

    <h2>Available Job List</h2>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>UUID</th>
                <th>Job Title</th>
                <th>Job Description</th>
                <th>Start Date</th>
                <th>End Date</th>
            </tr>
        </thead>

        <tbody>

        @forelse ($jobs as $index => $job)

            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $job->uuid }}</td>
                <td>{{ $job->job_title }}</td>
                <td>{{ $job->job_description }}</td>
                <td>{{ $job->start_date }}</td>
                <td>{{ $job->end_date }}</td>
            </tr>

        @empty

            <tr>
                <td colspan="6" class="text-center">
                    No records found.
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>