@extends('admin.app')

@section('content')

<div class="container">

<h2>Edit Employee</h2>

<form action="{{ route('employees.update',$employee->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <input type="text"
           name="employee_id"
           value="{{ $employee->employee_id }}"
           class="form-control mb-2">

    <input type="text"
           name="name"
           value="{{ $employee->name }}"
           class="form-control mb-2">

    <input type="email"
           name="email"
           value="{{ $employee->email }}"
           class="form-control mb-2">

    <input type="text"
           name="phone"
           value="{{ $employee->phone }}"
           class="form-control mb-2">

    <input type="text"
           name="department"
           value="{{ $employee->department }}"
           class="form-control mb-2">

    <input type="number"
           name="salary"
           value="{{ $employee->salary }}"
           class="form-control mb-2">

    <input type="date"
           name="joining_date"
           value="{{ $employee->joining_date }}"
           class="form-control mb-2">

    <button class="btn btn-primary">
        Update Employee
    </button>

</form>

</div>

@endsection