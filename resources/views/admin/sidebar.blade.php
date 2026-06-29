<div class="position-fixed top-0 start-0 vh-100"
     style="width:260px;background:#111827;">

    <div class="text-center text-white py-4 border-bottom">
        <h3 class="fw-bold">
            ADMIN
        </h3>
    </div>

    <ul class="nav flex-column mt-3">

        <li class="nav-item">
            <a href="/dashboard" class="nav-link text-white py-3 px-4">
                <i class="fa-solid fa-gauge me-2"></i>
                Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a href="/employees" class="nav-link text-white py-3 px-4">
                <i class="fa-solid fa-users me-2"></i>
                Employees
            </a>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link text-white py-3 px-4">
                <i class="fa-solid fa-building me-2"></i>
                Departments
            </a>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link text-white py-3 px-4">
                <i class="fa-solid fa-calendar-check me-2"></i>
                Attendance
            </a>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link text-white py-3 px-4">
                <i class="fa-solid fa-money-bill me-2"></i>
                Payroll
            </a>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link text-white py-3 px-4">
                <i class="fa-solid fa-gear me-2"></i>
                Settings
            </a>
        </li>

        <li class="nav-item px-3 mt-4">

       <form method="POST" action="{{ route('logout') }}">
    @csrf

    <button type="submit" class="btn btn-danger btn-sm">
        <i class="fas fa-sign-out-alt"></i> Logout
    </button>
</form>
        </li>

    </ul>

</div>