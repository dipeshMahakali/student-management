<div class="m-4">
    <nav class="navbar navbar-expand-lg navbar-light bg-dark">
        <div class="container-fluid">
            <a href="#" class="navbar-brand text-white">Shree Mahakali</a>
            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Student
                    </button>
                    <ul class="dropdown-menu">
                        <li><a href="{{route('student.index')}}" class="nav-item nav-link active">Add Student</a></li>
                        <li><a href="{{route('student.list')}}" class="nav-item nav-link ">Student List</a></li>
                        {{-- <li><a href="{{route('student.edit')}}" class="nav-item nav-link ">Edit Student</a></li> --}}
                        {{-- <li><a href="#" class="nav-item nav-link " tabindex="-1">Reports</a></li> --}}
                    </ul>
                </div>
                &nbsp;&nbsp;&nbsp;
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Employee
                    </button>
                    <ul class="dropdown-menu">
                        <li><a href="{{route('employee.index')}}" class="nav-item nav-link active">Add Employee</a></li>
                        <li><a href="{{route('employee.list')}}" class="nav-item nav-link ">Employee List</a></li>
                        {{-- <li><a href="{{route('student.edit')}}" class="nav-item nav-link ">Edit Student</a></li> --}}
                        {{-- <li><a href="#" class="nav-item nav-link " tabindex="-1">Reports</a></li> --}}
                    </ul>
                </div>
                <div class="navbar-nav ms-auto">
                    <a href="#" class="nav-item nav-link text-white">Login</a>
                </div>
            </div>
        </div>
    </nav>
</div>
