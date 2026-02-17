@extends("layout.app")
@section("content")
<div class="frmcontainer container">
    <h1 class="text-center">Employee Registration</h1>
    <form method="post" action="{{route('employee.store')}}">
    @csrf
        <div class="row mb-3">
            <label for="inputfName" class="col-sm-2 col-form-label">First Name</label>
            <div class="col-sm-10">
                <input type="text" name="first_name" class="form-control" id="inputfName" placeholder="Enter Your First Name">
                @if ($errors->first('std_name'))
                    <div class="alert alert-danger">
                    {{ $errors->first('std_name') }}
                    </div>
                @endif
            </div>
        </div>
        <div class="row mb-3">
            <label for="inputlName" class="col-sm-2 col-form-label">Last Name</label>
            <div class="col-sm-10">
                <input type="text" name="last_name" class="form-control" id="inputlName" placeholder="Enter Your Last Name">
                @if ($errors->first('std_name'))
                    <div class="alert alert-danger">
                    {{ $errors->first('std_name') }}
                    </div>
                @endif
            </div>
        </div>
        <div class="row mb-3">
            <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
            <div class="col-sm-10">
                <input type="email" name="email" class="form-control" id="inputEmail" placeholder="Enter Your Email">
                @if ($errors->first('email'))
                    <div class="alert alert-danger">
                    {{ $errors->first('email') }}
                    </div>
                @endif
            </div>
        </div>
        <div class="row mb-3">
            <label for="inputDept" class="col-sm-2 col-form-label">Department</label>
            <div class="col-sm-10">
                <input type="text" name="department" class="form-control" id="inputDept" placeholder="Enter Your Department">
                @if ($errors->first('age'))
                    <div class="alert alert-danger">
                    {{ $errors->first('age') }}
                    </div>
                @endif
            </div>
        </div>
        <div class="row mb-3">
            <label for="inputGender" class="col-sm-2 col-form-label">Gender</label>
            <div class="col-sm-10">
                <input type="radio" name="gen" id="inputGender" placeholder="Male" value="Male">Male
                <input type="radio" name="gen" id="inputGender" placeholder="Male" value="Female">Female
                <input type="radio" name="gen" id="inputGender" placeholder="Male" value="other">Other
                @if ($errors->first('gen'))
                    <div class="alert alert-danger">
                    {{ $errors->first('gen') }}
                    </div>
                @endif
            </div>
        </div>

        <div class="row mb-3">
            <label for="inputStandard" class="col-sm-2 col-form-label">Standard</label>
            <div class="col-sm-10">
                <input type="number" name="standard" class="form-control" id="inputStandard" placeholder="Standard">
                @if ($errors->first('standard'))
                    <div class="alert alert-danger">
                    {{ $errors->first('standard') }}
                    </div>
                @endif
            </div>
        </div>
        <div class="row">
            <div class="col-sm-10 offset-sm-2">
                <button type="submit" name="sbt" class="btn btn-primary">Register</button>
            </div>
        </div>
        {{-- <h1>Create Post</h1> --}}

        {{-- @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif --}}
        @if(session('success'))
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
        @endif
    </form>
</div>
@endsection
