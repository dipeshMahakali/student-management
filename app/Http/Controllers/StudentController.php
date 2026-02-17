<?php

namespace App\Http\Controllers;

use Illuminate\Support\Arr;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // dd('test');
        return view("student.index");
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        // dd($request->std_name);
        // $stdName=$request->std_name;
        // $age=$request->age;
        $request->validate([
            'std_name' => 'required',
            'age' =>'required|numeric',
            'gen' =>'required',
            'email' =>'required|email',
            'standard'=>'required'
        ]);
        // dd("All Fields are validate.");
        // $aray=Arr::crossJoin([$request->std_name,$request->age,$request->gen,$request->email,$request->standard]);
        // $arr=Arr::collapse($aray);
        $arr=[
            'name' => $request->std_name,
            'age' =>$request->age,
            'gender' =>$request->gen,
            'email' =>$request->email,
            'standard'=>$request->standard
        ];
        // dd($arr);
        Student::create($arr);
        // dd("Datasaved Successfully");
        return redirect('/student')->with('success', 'Data inserted Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        //
        $stdata=Student::select('id','name','age','email')->get();
        return view("student.list", compact('stdata'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        //
        // dd("edit button clicked");
        // dd("edit button clicked",$request->upd);
        $std=Student::find($request->upd);
        // dd($std->id);
        // $std->id=$request->input('id');
        // dd($request->all());
        if($std){
            return view("student.edit", compact('std'));
        }
        else{
            return view('student.edit');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        //
        // dd("update button clicked",$request->id);
        $std=Student::find($request->id);
        // dd($std->name=$request->std_name);
        $request->validate([
            'std_name' => 'required',
            'age' =>'required|numeric',
            'gen' =>'required',
            'email' =>'required|email',
            'standard'=>'required'
        ]);
        // dd("All Fields are validate.");
        // $aray=Arr::crossJoin([$request->std_name,$request->age,$request->gen,$request->email,$request->standard]);
        // $arr=Arr::collapse($aray);
        $arr=[
            'name' => $request->std_name,
            'age' =>$request->age,
            'gender' =>$request->gen,
            'email' =>$request->email,
            'standard'=>$request->standard
        ];
        if($std){
            $std->update($arr);
            return redirect('/student/show')->with('success', 'Data Updated Successfully!');
        }
        else{
            $std=[
            'name' => ' ',
            'age' =>'',
            'gender' =>'',
            'email' =>'',
            'standard'=>''
            ];
            return view("student.edit", compact('std'))->with('error',"There is no data");;
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        //
        // dd($request->del);
        // $dstd=Student::find($request->del);
        $dstd=Student::find($request->id);
        // dd($dstd);
        // if ($dstd) {
        //     $dstd->delete();
        //     return view('student.index');
        // }
        if ($dstd) {
            $dstd->delete();
            $stdata=Student::select('id','name','age','email')->get();
        return view("student.list", compact('stdata'));
        }
    }
}
