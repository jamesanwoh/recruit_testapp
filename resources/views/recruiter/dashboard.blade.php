<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Create Job Form</h2>

    <a href="{{ route('recruiter.logout') }}" class="btn btn-danger">Logout</a>
    <br/>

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

    <form method="POST" action="{{ route('recruiter.createJob') }}">
        @csrf

        <div class="mb-3">
            <label for="first_name" class="form-label">Job Title</label>
            <input
                type="text"
                class="form-control"
                id="job_title"
                name="job_title"
                value="{{ old('job_title') }}"
            >
        </div>

        <div class="mb-3">
            <label for="last_name" class="form-label">Job Description</label>
            <input
                type="textarea"
                class="form-control"
                id="job_description"
                name="job_description"
                value="{{ old('job_description') }}"
            >
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Start Date</label>
            <input
                type="date"
                class="form-control"
                id="start_date"
                name="start_date"
                value="{{ old('start_date') }}" 
            >
            <div class="form-text">
                We'll never share your email with anyone else.
            </div>
        </div>

         <div class="mb-3">
            <label for="email" class="form-label">End Date</label>
            <input
                type="date"
                class="form-control"
                id="end_date"
                name="end_date"
                value="{{ old('end_date') }}"   
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Submit
        </button>
    </form>

    <hr class="my-5">

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
           <tr>
                <th>#</th>
                <th>UUID</th>
                <th>Job Title</th>
                <th>Job Description</th>
                <th>Start Date</th>
                <th>End Date</th>
                <!-- <th>Edit</th>
                <th>Delete</th> -->
            </tr>
        </thead>
        <tbody>
            @forelse ($jobs ?? [] as $index => $job)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $job->uuid }}</td>
                    <td>{{ $job->job_title }}</td>
                    <td>{{ $job->job_description }}</td>
                    <td>{{ $job->start_date }}</td>
                    <td>{{ $job->end_date }}</td>
                    <!-- <td> <a href="{{ route('recruiter.update', $job->id) }}" class="btn btn-warning btn-sm">Edit</a></td>
                    <td>
    <form action="{{ route('recruiter.delete', $job->id) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-danger btn-sm"
            onclick="return confirm('Are you sure you want to delete this record?')">
            Delete
        </button>
    </form>
</td> -->
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">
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