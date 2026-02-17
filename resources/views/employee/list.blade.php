{{-- @extends("layout.app")
@section("content")
<table class="table">
    <h1 class='text-center'>Employee Data Table</h1>
    <thead>
        <tr>
        <th scope="col">First Name</th>
        <th scope="col">Last Name</th>
        <th scope="col">Email</th>
        <th scope="col">Department</th>
        <th scope="col">Position</th>
        <th scope="col">Salary</th>
        <th scope="col">Hire Date</th>
        <th scope="col">Status</th>
        <th scope="col">City</th>
        <th scope="col">State</th>
        <th scope="col">Country</th>
        <th scope="col">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($edata as $sdata)
            <tr>
                <td scope="row">{{$sdata->first_name}}</td>
                <td>{{$sdata->last_name}}</td>
                <td>{{$sdata->email}}</td>
                <td scope="row">{{$sdata->department}}</td>
                <td>{{$sdata->position}}</td>
                <td>{{$sdata->salary}}</td>
                <td scope="row">{{$sdata->hire_date}}</td>
                <td>{{$sdata->status}}</td>
                <td>{{$sdata->city}}</td>
                <td scope="row">{{$sdata->state}}</td>
                <td>{{$sdata->country}}</td>
                {{-- <td>{{$sdata->salary}}</td> --}}
                {{-- <td>
                    <a href="{{route('student.edit')}}" class="text-decoration-none">
                        <button type='submit' class="btn btn-Success" value={{$sdata->id}} name='upd'>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-pencil-square" viewBox="0 0 16 16">
                                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75
                                2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0
                                .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                <path fill-rule="evenodd"
                                    d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0
                                    1.5-1.5v-6a.5.5 0 0 0-1
                                    0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0
                                    1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5
                                    0 0 0 0-1H2.5A1.5 1.5 0 0 0
                                    1 2.5z" />
                            </svg>
                        </button>
                    </a>
                    <a href="{{route('student.destroy')}}" class="text-decoration-none">
                        <button class="btn btn-danger" value={{$sdata->id}} name='del'>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-trash" viewBox="0 0 16 16">
                                <path
                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1
                                    0V6a.5.5 0 0 1 .5-.5m2.5
                                    0a.5.5 0 0 1 .5.5v6a.5.5 0
                                    0 1-1 0V6a.5.5 0 0 1
                                    .5-.5m3 .5a.5.5 0 0 0-1
                                    0v6a.5.5 0 0 0 1 0z" />
                                <path
                                    d="M14.5 3a1 1 0 0 1-1
                                    1H13v9a2 2 0 0 1-2
                                    2H5a2 2 0 0 1-2-2V4h-.5a1
                                    1 0 0 1-1-1V2a1 1 0 0 1
                                    1-1H6a1 1 0 0 1 1-1h2a1 1
                                    0 0 1 1 1h3.5a1 1 0 0 1 1
                                    1zM4.118 4 4 4.059V13a1 1
                                    0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882
                                    4zM2.5 3h11V2h-11z" />
                            </svg>
                        </button>
                    </a>
                </td>
            </tr>
        @endforeach
        <tr>
            <td colspan="12" align="center">
        <!-- Pagination Links -->
        {{ $edata->links('pagination::bootstrap-5') }}
            </td>
        </tr> --}}
        {{-- @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
                <script>
                Swal.fire({
                    title: "Good job!",
                    text: "You clicked the button!",
                    icon: "success"
                    });
                </script>
            </div>
        @endif --}}
    {{-- </tbody>
</table>
@endsection --}}
{{-- Table Rendering Using Ajax --}}
@extends("layout.app")
@section("content")
<div class='container'>
    <h1 class='text-center'>Employee Data Table</h1>
    <div class="card">
        <div class="card-header">
            <h3></h3>
        </div>
        <div class="card-body">
            <form id="filterForm" class="mb-4">
                <div class="row">
                    <div class="col-md-2 mb-2">
                        <input type="text" name="first_name" class="form-control" placeholder="First Name">
                    </div>
                    <div class="col-md-2 mb-2">
                        <input type="text" name="last_name" class="form-control" placeholder="Last Name">
                    </div>
                    <div class="col-md-3 mb-2">
                        <input type="text" name="email" class="form-control" placeholder="Email">
                    </div>
                    <div class="col-md-2 mb-2">
                        {{-- <input type="text" name="department" class="form-control" placeholder="Department"> --}}
                        <select name="department" class="form-select" id="dpt">
                            <option value="">Department</option>
                            {{-- <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                            <option value="Onleave">On Leave</option> --}}
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        {{-- <input type="text" name="position" class="form-control" placeholder="Position"> --}}
                        <select name="position" class="form-select" id="pst">
                            <option value="">Position</option>
                            {{-- <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                            <option value="Onleave">On Leave</option> --}}
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <select name="status" class="form-select w-100" id="sts">
                            <option value="">Status</option>
                            {{-- <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                            <option value="Onleave">On Leave</option> --}}
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <input type="text" name="city" class="form-control" placeholder="City">
                    </div>
                    <div class="col-md-2 mb-2">
                        <input type="text" name="state" class="form-control" placeholder="State">
                    </div>
                    <div class="col-md-3 mb-2">
                        <input type="text" name="country" class="form-control" placeholder="Country">
                    </div>
                    <div class="col-md-2 mb-2">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <table class="table table-dark table-hover" id="employeeTable">
        <thead>
            <tr>
                <th>First Name</th><th>Last Name</th><th>Email</th><th>Department</th>
                <th>Position</th><th>Salary</th><th>Hire Date</th><th>Status</th>
                <th>City</th><th>State</th><th>Country</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- AJAX-inserted rows go here -->
        </tbody>
    </table>
</div>
@endsection

<script
src="https://code.jquery.com/jquery-3.7.1.min.js"
integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
crossorigin="anonymous"></script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

@push('js')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.rtl.min.css" />

<script>
    // console.log('{{route('employee.show')}}');
    const url='{{route('employee.show')}}';
    const furl='{{route('employee.showfilters')}}';
    // let status=new Set();
    // let dept=new Set();
    // let post=new Set();
    // let contry=new Set();
    function loadFilters(filters={}){
        $.ajax({
            url:furl,
            type:"GET",
            data:filters,
            success: function (response){
                // console.log(response);
                let optionsHtml = '<option value="">Status</option>';
                response.status.forEach(function (status) {
                    // console.log(status);
                    optionsHtml += `<option value="${status.status}">${status.status}</option>`;
                    // optionsHtml += `<option value="${status}">${status}</option>`;
                // $('#sts').append(option);
                });
                $('#sts').html(optionsHtml);
                let deptOptions='<option value="">Department</option>';
                response.department.forEach(dpt=>{
                    // console.log(dpt);
                    deptOptions+=`<option value="${dpt.department}">${dpt.department}</option>`;
                    // deptOptions+=`<option value="${dpt}">${dpt}</option>`;
                });
                $('#dpt').html(deptOptions);
                let postOptions='<option value="">Position</option>';
                response.position.forEach(pt=>{
                    // console.log(pt);
                    postOptions+=`<option value="${pt.position}">${pt.position}</option>`;
                    // postOptions+=`<option value="${pt}">${pt}</option>`;
                });
                $('#pst').html(postOptions);
                $('.form-select').select2({theme:'bootstrap-5'});
            }
        })
    }
    function loadEmployees(filters = {}) {
        $.ajax({
            url: url, // your show route
            type: "GET",
            data: filters,
            // dataType: "json",
            success: function (response) {
                // console.log(response);
                let rows = '';
                response.forEach(function (emp) {
                    rows += `<tr>
                        <td>${emp.first_name}</td>
                        <td>${emp.last_name}</td>
                        <td>${emp.email}</td>
                        <td>${emp.department}</td>
                        <td>${emp.position}</td>
                        <td>${emp.salary}</td>
                        <td>${emp.hire_date}</td>
                        <td>${emp.status}</td>
                        <td>${emp.city}</td>
                        <td>${emp.state}</td>
                        <td>${emp.country}</td>
                        <td>
                        <div class="d-flex flex-row bd-highlight mb-3">
                            <button class="btn btn-success edit-btn " data-id="${emp.id}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-pencil-square" viewBox="0 0 16 16">
                                    <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75
                                    2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0
                                    .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                    <path fill-rule="evenodd"
                                        d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0
                                        1.5-1.5v-6a.5.5 0 0 0-1
                                        0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0
                                        1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5
                                        0 0 0 0-1H2.5A1.5 1.5 0 0 0
                                        1 2.5z" />
                                </svg>
                            </button>
                            <button class="btn btn-danger delete-btn " data-id="${emp.id}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-trash" viewBox="0 0 16 16">
                                <path
                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1
                                    0V6a.5.5 0 0 1 .5-.5m2.5
                                    0a.5.5 0 0 1 .5.5v6a.5.5 0
                                    0 1-1 0V6a.5.5 0 0 1
                                    .5-.5m3 .5a.5.5 0 0 0-1
                                    0v6a.5.5 0 0 0 1 0z" />
                                <path
                                    d="M14.5 3a1 1 0 0 1-1
                                    1H13v9a2 2 0 0 1-2
                                    2H5a2 2 0 0 1-2-2V4h-.5a1
                                    1 0 0 1-1-1V2a1 1 0 0 1
                                    1-1H6a1 1 0 0 1 1-1h2a1 1
                                    0 0 1 1 1h3.5a1 1 0 0 1 1
                                    1zM4.118 4 4 4.059V13a1 1
                                    0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882
                                    4zM2.5 3h11V2h-11z" />
                                </svg>
                            </button>
                        </div>
                        </td>
                        </tr>`;
                        // status.add(emp.status);
                        // dept.add(emp.department);
                        // post.add(emp.position);
                        // contry.add(emp.country);
                });
                $('#employeeTable').DataTable().clear().destroy();
                $('#employeeTable tbody').html(rows);
                $('#employeeTable').DataTable();
                // let optionsHtml = '<option value="">Status</option>';
                // status.forEach(status => {
                //     // console.log(status);
                //     optionsHtml += `<option value="${status}">${status}</option>`;
                // // $('#sts').append(option);
                // });
                // $('#sts').html(optionsHtml);
                // let deptOptions='<option value="">Department</option>';
                // dept.forEach(dpt=>{
                //     // console.log(dpt);
                //     deptOptions+=`<option value="${dpt}">${dpt}</option>`;
                // });
                // $('#dpt').html(deptOptions);
                // let postOptions='<option value="">Position</option>';
                // post.forEach(pt=>{
                //     // console.log(pt);
                //     postOptions+=`<option value="${pt}">${pt}</option>`;
                // });
                // $('#pst').html(postOptions);

            }
        });
    }

    // Initial load
    loadEmployees();
    loadFilters();
    // Filter form submit
    $('#filterForm').on('submit', function(e) {
        e.preventDefault();
        let filters = $(this).serialize();
        loadEmployees(filters);
        // loadFilters(filters);
    });

</script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush
