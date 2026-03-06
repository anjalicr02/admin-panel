@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Create Company</h2>

        <a href="{{ route('companies.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Card -->
    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('companies.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <!-- Company Name -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Name</label>
                    <input 
                        type="text" 
                        name="name" 
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Enter company name"
                        required
                    >
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="Enter company email"
                        required
                    >
                </div>

                <!-- Website -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Website</label>
                    <input 
                        type="text" 
                        name="website" 
                        class="form-control"
                        value="{{ old('website') }}"
                        placeholder="Enter company website"
                    >
                </div>

                <!-- Logo Upload -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Company Logo</label>
                    <input 
                        type="file" 
                        name="logo" 
                        class="form-control"
                        accept="image/*"
                    >
                    <small class="text-muted">
                        Upload company logo (jpg, png, jpeg)
                    </small>
                </div>

                <!-- Buttons -->
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-success">
                        Save
                    </button>

                    <a href="{{ route('companies.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection