<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Student;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return view('employee.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        //
        // return view('employee.list');
        return view('employee.list');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function showfilters(Request $request){
        // dd("Lets group by filters");
        // Example using Eloquent:
    // $sts = Employee::groupBy('status')->selectRaw('status')->get();
    // $sts = Employee::groupBy(['status','department','position'])->selectRaw('status,department,position')->get();
    // $groupedData = Employee::select('status', 'department','position')->groupBy('status', 'department','position')->get();
    $stats=Employee::groupBy('status')->selectRaw('status')->get();
    $dept=Employee::groupBy('department')->selectRaw('department')->get();
    $post=Employee::groupBy('position')->selectRaw('position')->get();
    // dd($sts->toArray());
    $filt=response()->json([
            'status' => $stats,
            'department' => $dept,
            'position' => $post,
            // $stats,$dept,$post
    ]);
    // dd($filt['status']);
    // return response()->json($sts);
    return $filt;
    }
    public function show(Request $request)
    {
        //
        // $edata=Employee::all();
        // $edata=Employee::paginate(5);
        // Employee::applyFilters($filters);
        // $edata=Employee::all();
        // // dd($edata);
        // return response()->json($edata);
        // return response()->json(['data' => $edata]);
        // $edt= response()->json($edata);
        // // return view('employee.list', compact('edata'));
        // return view('employee.list', compact('edt'));
        // dd($request->filled('department'));
        $query = Employee::query();

    if ($request->filled('first_name')) {
        $query->where('first_name', 'like', '%' . $request->first_name . '%');
    }

    if ($request->filled('last_name')) {
        $query->where('last_name', 'like', '%' . $request->last_name . '%');
    }

    if ($request->filled('email')) {
        $query->where('email', 'like', '%' . $request->email . '%');
    }

    if ($request->filled('department')) {
        $query->where('department', 'like', '%' . $request->department . '%');
    }

    if ($request->filled('position')) {
        $query->where('position', 'like', '%' . $request->position . '%');
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    if ($request->filled('city')) {
        $query->where('city', 'like', '%' . $request->city . '%');
    }

    if ($request->filled('state')) {
        $query->where('state', 'like', '%' . $request->state . '%');
    }

    if ($request->filled('country')) {
        $query->where('country', 'like', '%' . $request->country . '%');
    }

    return response()->json($query->get());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
