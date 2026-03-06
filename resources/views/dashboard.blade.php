@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Dashboard</h2>

    <!-- Companies Active/Inactive Counts -->
    <h4>Total Employees Per Company</h4>

    <table class="table table-bordered mb-4">
        <thead class="table-dark">
            <tr>
                <th>Company</th>
                <th>Active Employees</th>
                <th>Inactive Employees</th>
            </tr>
        </thead>
        <tbody>
            @forelse($companies as $company)
            <tr>
                <td>{{ $company->name }}</td>
                <td>
                    <span class="badge bg-success">
                        {{ $company->active_count }}
                    </span>
                </td>
                <td>
                    <span class="badge bg-secondary">
                        {{ $company->inactive_count }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center text-muted">
                    No company data available
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>


    <!-- Filters -->
    <h4>Employees</h4>

    <form method="GET" class="mb-3">
        <div class="row">

            <div class="col-md-3">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search Employee"
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <select name="company_id" class="form-control">
                    <option value="">Select Company</option>

                    @foreach($allCompanies as $company)
                    <option value="{{ $company->id }}"
                        {{ request('company_id') == $company->id ? 'selected' : '' }}>
                        {{ $company->name }}
                    </option>
                    @endforeach

                </select>
            </div>

            <div class="col-md-2">
                <select name="status" class="form-control">
                    <option value="">All Status</option>

                    <option value="active"
                        {{ request('status') == 'active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="inactive"
                        {{ request('status') == 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>
            </div>

            <div class="col-md-4">
                <button class="btn btn-primary">
                    Filter
                </button>

                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                    Reset
                </a>
            </div>

        </div>
    </form>


    <!-- Employee Table -->
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Employee Name</th>
                <th>Company</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Status</th>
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
                    @if($employee->status == 'active')
                        <span class="badge bg-success">
                            Active
                        </span>
                    @else
                        <span class="badge bg-secondary">
                            Inactive
                        </span>
                    @endif
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="6" class="text-center text-muted">
                    No employee data found
                </td>
            </tr>
            @endforelse
        </tbody>

    </table>

    <!-- Pagination -->
    {{ $employees->withQueryString()->links() }}

</div>
@endsection