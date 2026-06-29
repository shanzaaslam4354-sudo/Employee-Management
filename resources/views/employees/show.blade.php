@extends('admin.app')

@section('content')

<div class="container">

    <h2>Employee Details</h2>

    <table class="table table-bordered">

        <tr>
            <th>Employee ID</th>
            <td>{{ $employee->employee_id }}</td>
        </tr>

        <tr>
            <th>Name</th>
            <td>{{ $employee->name }}</td>
        </tr>

        <tr>
            <th>Email</th>
            <td>{{ $employee->email }}</td>
        </tr>

        <tr>
            <th>Phone</th>
            <td>{{ $employee->phone }}</td>
        </tr>

        <tr>
            <th>Department</th>
            <td>{{ $employee->department }}</td>
        </tr>

        <tr>
            <th>Salary</th>
            <td>{{ $employee->salary }}</td>
        </tr>

        <tr>
            <th>Joining Date</th>
            <td>{{ $employee->joining_date }}</td>
        </tr>

    </table>

    <a href="{{ route('employees.index') }}"
       class="btn btn-secondary">
        Back
    </a>

</div>

@endsection