@extends('admin.app')

@section('content')

<div class="container">
    <h2>Add Employee</h2>

    <form action="{{ route('employees.store') }}" method="POST">
        @csrf

        <input type="text" name="employee_id" class="form-control mb-2" placeholder="Employee ID">

        <input type="text" name="name" class="form-control mb-2" placeholder="Name">

        <input type="email" name="email" class="form-control mb-2" placeholder="Email">

        <input type="text" name="phone" class="form-control mb-2" placeholder="Phone">

        <input type="text" name="department" class="form-control mb-2" placeholder="Department">

        <input type="number" name="salary" class="form-control mb-2" placeholder="Salary">

        <input type="date" name="joining_date" class="form-control mb-2">

        <button class="btn btn-primary">
            Save Employee
        </button>
    </form>

</div>

@endsection