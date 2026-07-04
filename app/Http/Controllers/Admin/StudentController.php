<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class StudentController extends Controller
{
    public function index()
    {
        return view('admin.students.index');
    }

    public function create()
    {
        return view('admin.students.create');
    }

    public function store()
    {
        return redirect()->route('admin.students.index');
    }

    public function show($id)
    {
        return view('admin.students.show');
    }

    public function edit($id)
    {
        return view('admin.students.edit');
    }

    public function update($id)
    {
        return redirect()->route('admin.students.index');
    }

    public function destroy($id)
    {
        return redirect()->route('admin.students.index');
    }
}
