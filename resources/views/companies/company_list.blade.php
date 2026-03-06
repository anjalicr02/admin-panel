@extends('layouts.app')

@section('content')

<div class="container">

    <!-- Title -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Companies</h2>

        <a href="{{ route('companies.create') }}" class="btn btn-primary">
            Add Company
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

    <!-- Companies Table -->
    <table class="table table-bordered table-striped text-center align-middle">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Website</th>
                <th>Logo</th>
                <th>Total Employees</th>
                <th width="200">Action</th>
            </tr>
        </thead>

        <tbody>

        @forelse($companies as $company)

        <tr>

            <td>{{ $company->id }}</td>
            <td class="fw-semibold">{{ $company->name }}</td>
            <td>{{ $company->email }}</td>
            <td>{{ $company->website }}</td>
            <td>
            @if($company->logo)
                <img src="{{ asset('logos/'.$company->logo) }}" width="60">
            @else
                No Logo
            @endif
            </td>
            <td>{{ $company->employees_count }}</td>

            <td>

                <a href="{{ route('companies.edit',$company->id) }}" 
                   class="btn btn-warning btn-sm">
                   Edit
                </a>

                <form action="{{ route('companies.destroy',$company->id) }}" 
                      method="POST" 
                      style="display:inline"
                      onsubmit="return confirm('Are you sure you want to delete this company?')">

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
            <td colspan="7" class="text-danger fw-bold text-center">
                No Companies Found
            </td>
        </tr>

        @endforelse

        </tbody>

    </table>

    <!-- Pagination Center -->
    <div class="d-flex justify-content-center">
        {{ $companies->links() }}
    </div>

</div>

@endsection