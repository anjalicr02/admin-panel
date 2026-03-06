@extends('layouts.app')

@section('content')

<div class="container">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Edit Employee</h2>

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

            <form action="{{ route('employees.update', $employee->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-bold">First Name</label>
                <input type="text" name="first_name" 
                       value="{{ old('first_name',$employee->first_name) }}" 
                       class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Last Name</label>
                <input type="text" name="last_name" 
                       value="{{ old('last_name',$employee->last_name) }}" 
                       class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Company</label>
                <select name="company_id" class="form-control">

                    @foreach($companies as $company)

                    <option value="{{ $company->id }}"
                    {{ old('company_id',$employee->company_id) == $company->id ? 'selected' : '' }}>

                    {{ $company->name }}

                    </option>

                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="email" 
                       value="{{ old('email',$employee->email) }}" 
                       class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Phone</label>
                <input type="text" name="phone" 
                       value="{{ old('phone',$employee->phone) }}" 
                       class="form-control">
            </div>

            <!-- Buttons -->
            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-primary">
                    Update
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