<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Admin Panel')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>

        body{
            background:#f4f6f9;
            overflow-x:hidden;
        }

        .topbar{
            background:#fff;
            height:70px;
            padding:0 30px;
            box-shadow:0 2px 10px rgba(0,0,0,.08);
            margin-left:260px;
        }

        .content{
            margin-left:260px;
            padding:30px;
            min-height:calc(100vh - 130px);
        }

        .sidebar{
            width:260px;
            background:#111827;
            height:100vh;
            position:fixed;
            left:0;
            top:0;
        }

        .sidebar .nav-link{
            color:white;
            padding:14px 25px;
            transition:.3s;
        }

        .sidebar .nav-link:hover{
            background:#2563eb;
            color:white;
        }

        footer{
            margin-left:260px;
            background:white;
            padding:15px;
            text-align:center;
            border-top:1px solid #ddd;
        }

    </style>

    @stack('css')

</head>

<body>

    {{-- Sidebar --}}
    @include('admin.sidebar')

    {{-- Header --}}
    @include('admin.header')

    {{-- Main Content --}}
    <div class="content">
        @yield('content')
    </div>

    {{-- Footer --}}
    @include('admin.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('js')

</body>
</html>