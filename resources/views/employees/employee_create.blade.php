@extends('layouts.app')

@section('content')

<div class="container">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Add Employee</h2>

        <a href="{{ route('employees.index') }}" class="btn btn-secondary">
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

            <form action="{{ route('employees.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">First Name</label>
                <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Last Name</label>
                <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Company</label>
                <select name="company_id" class="form-control" required>
                    <option value="">-- Select Company --</option>

                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" 
                        {{ old('company_id') == $company->id ? 'selected' : '' }}>
                            {{ $company->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
            </div>

            <!-- Buttons -->
            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-success">
                    Save
                </button>

                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

            </div>

            </form>

        </div>
    </div>

</div>

@endsection