<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actions Form</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Action Form</h2>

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

    <form method="POST" action="{{ route('recruiter/updateEdit', $edit->id) }}">
        @csrf

        <div class="mb-3">
            <label for="job_title" class="form-label">Job Title</label>
            <input
                type="text"
                class="form-control"
                id="job_title"
                name="job_title"
                value="{{ $edit->job_title }}">

                <input type="hidden" name="id" value="{{ $edit->id }}">
        </div>

        <div class="mb-3">
            <label for="job_description" class="form-label">Job Description</label>
            <input
                type="textarea"
                class="form-control"
                id="job_description"
                name="job_description"
                value="{{ $edit->job_description }}"
            >
        </div>

        <div class="mb-3">
            <label for="start_date" class="form-label">Start Date</label>
            <input
                type="date"
                class="form-control"
                id="start_date"
                name="start_date"
                value="{{ $edit->start_date }}"
            >
        </div>

        <div class="mb-3">
            <label for="end_date" class="form-label">End Date</label>
            <input
                type="date"
                class="form-control"
                id="end_date"
                name="end_date"
                value="{{ $edit->end_date }}"
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Submit
        </button>
    </form>

    <hr class="my-5">


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>