<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        body{
            background:#f4f6f9;
            overflow-x:hidden;
        }

        .topbar{
            background:#ffffff;
            height:70px;
            padding:0 30px;
            box-shadow:0 2px 10px rgba(0,0,0,.08);
            margin-left:260px;
        }

        .content{
            margin-left:260px;
            padding:30px;
        }
    </style>
</head>

<body>

<div class="topbar d-flex justify-content-between align-items-center">

    <h4 class="m-0 fw-bold">
        Employee Management System
    </h4>

    {{-- <div>
        <span class="fw-bold">
            {{ Auth::user()->name }}
        </span>
    </div> --}}

</div>