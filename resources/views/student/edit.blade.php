@extends("layout.app")
@section("content")
<div class="frmcontainer container">
    <h1 class="text-center">Student Data Updation</h1>
    <form method="get" action="{{route('student.update')}}">
        @csrf

    <div class="row mb-3">
            <input type="number" name="id" class="form-control" id="inputID" placeholder="Enter Your ID to Update" value={{$std->id}} hidden>
            <label for="inputName" class="col-sm-2 col-form-label">Name</label>
            <div class="col-sm-10">
                <input type="text" name="std_name" class="form-control" id="inputName" placeholder="Enter Your Name" value={{$std->name}}>
                @if ($errors->first('std_name'))
                    <div class="alert alert-danger">
                    {{ $errors->first('std_name') }}
                    </div>
                @endif
            </div>
        </div>
        <div class="row mb-3">
            <label for="inputAge" class="col-sm-2 col-form-label">Age</label>
            <div class="col-sm-10">
                <input type="number" name="age" class="form-control" id="inputAge" placeholder="Enter Your Age" value={{$std->age}}>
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
            <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
            <div class="col-sm-10">
                <input type="email" name="email" class="form-control" id="inputEmail" placeholder="Enter Your Email" value={{$std->email}}>
                @if ($errors->first('email'))
                    <div class="alert alert-danger">
                    {{ $errors->first('email') }}
                    </div>
                @endif
            </div>
        </div>
        <div class="row mb-3">
            <label for="inputStandard" class="col-sm-2 col-form-label">Standard</label>
            <div class="col-sm-10">
                <input type="number" name="standard" class="form-control" id="inputStandard" placeholder="Standard" value={{$std->standard}}>
                @if ($errors->first('standard'))
                    <div class="alert alert-danger">
                    {{ $errors->first('standard') }}
                    </div>
                @endif
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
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
