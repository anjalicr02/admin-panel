@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Employees</h2>

    <!-- Search Filter -->
    <form method="GET" action="{{ route('employees.index') }}" class="row mb-3">

        <div class="col-md-4">
            <select name="company_id" class="form-control">
                <option value="">Search by Company</option>

                @foreach($companies as $company)
                    <option value="{{ $company->id }}"
                        {{ request('company_id') == $company->id ? 'selected' : '' }}>
                        {{ $company->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">Search</button>

            <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                Back
            </a>
        </div>

    </form>

    <!-- Add Employee Button -->
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('employees.create') }}" class="btn btn-primary fw-bold">
            Add Employee
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Error Message -->
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- Employee Table -->
    <table class="table table-bordered">

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Company</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        @forelse($employees as $employee)

            <tr>
                <td>{{ $employee->id }}</td>

                <td>
                    {{ $employee->first_name }} {{ $employee->last_name }}
                </td>

                <td>
                    {{ $employee->company->name ?? '-' }}
                </td>

                <td>{{ $employee->email }}</td>

                <td>{{ $employee->phone }}</td>

                <td>

                    <a href="{{ route('employees.edit',$employee->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('employees.destroy',$employee->id) }}"
                          method="POST"
                          style="display:inline"
                          onsubmit="return confirm('Are you sure you want to delete this employee?')">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="6" class="text-center text-danger fw-bold">
                    No Employee Details Found
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

    <!-- Pagination -->
    {{ $employees->links() }}

</div>

@endsection