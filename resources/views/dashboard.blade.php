@extends('admin.app')

@section('content')

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<div class="container-fluid py-4">

    <h2 class="mb-4 fw-bold text-dark">
        Employee Dashboard
    </h2>

    <div class="row g-4">

        <!-- Total Employees -->
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-lg dashboard-card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase">Total Employees</h6>
                            <h2 class="fw-bold">{{ $totalEmployees }}</h2>
                        </div>
                        <i class="fas fa-users fa-3x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Salary -->
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-lg dashboard-card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase">Total Salary</h6>
                            <h2 class="fw-bold">
                                Rs {{ number_format($totalSalary,2) }}
                            </h2>
                        </div>
                        <i class="fas fa-money-bill-wave fa-3x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Departments -->
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-lg dashboard-card bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase">Departments</h6>
                            <h2 class="fw-bold">{{ $departments }}</h2>
                        </div>
                        <i class="fas fa-building fa-3x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Employee Table -->

    <div class="card border-0 shadow-lg mt-4">

        <div class="card-header bg-dark text-white py-3">
            <h4 class="mb-0">
                Recent Employees
            </h4>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th>ID</th>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Salary</th>
                        </tr>

                    </thead>

                    <tbody>

                    @forelse($recentEmployees as $employee)

                        <tr>
                            <td>{{ $employee->id }}</td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $employee->employee_id }}
                                </span>
                            </td>

                            <td>{{ $employee->name }}</td>

                            <td>{{ $employee->email }}</td>

                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $employee->department }}
                                </span>
                            </td>

                            <td>
                                <strong class="text-success">
                                    Rs {{ number_format($employee->salary,2) }}
                                </strong>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center text-danger">
                                No Employees Found
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<style>

body{
    background:#f4f6f9;
}

.dashboard-card{
    border-radius:15px;
    transition:0.3s;
}

.dashboard-card:hover{
    transform:translateY(-5px);
}

.table{
    border-radius:10px;
    overflow:hidden;
}

.card{
    border-radius:15px;
}

</style>

@endsection