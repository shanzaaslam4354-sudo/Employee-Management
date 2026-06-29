@extends('admin.app')

@section('content')

<div class="container">

<a href="{{ route('employees.create') }}"
class="btn btn-success mb-3">
Add Employee
</a>

<table class="table table-bordered">

<tr>
    <th>ID</th>
    <th>Employee ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Department</th>
    <th>Salary</th>
    <th>Action</th>
</tr>

@foreach($employees as $employee)

<tr>
    <td>{{ $employee->id }}</td>
    <td>{{ $employee->employee_id }}</td>
    <td>{{ $employee->name }}</td>
    <td>{{ $employee->email }}</td>
    <td>{{ $employee->department }}</td>
    <td>{{ $employee->salary }}</td>

    <td>
        <a href="{{ route('employees.show',$employee->id) }}" class="btn btn-info btn-sm"> View </a>

        <a href="{{ route('employees.edit',$employee->id) }}"
        class="btn btn-warning">
        Edit
        </a>

        <form action="{{ route('employees.destroy',$employee->id) }}"
              method="POST"
              style="display:inline">

            @csrf
            @method('DELETE')

            <button class="btn btn-danger">
                Delete
            </button>

        </form>

    </td>
</tr>

@endforeach

</table>

</div>

@endsection