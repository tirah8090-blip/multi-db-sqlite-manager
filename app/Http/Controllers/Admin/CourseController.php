<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class CourseController extends Controller
{
    public function index()
    {
        return view('admin.courses.index');
    }

    public function create()
    {
        return view('admin.courses.create');
    }

    public function store()
    {
        return redirect()->route('admin.courses.index');
    }

    public function show($id)
    {
        return view('admin.courses.show');
    }

    public function edit($id)
    {
        return view('admin.courses.edit');
    }

    public function update($id)
    {
        return redirect()->route('admin.courses.index');
    }

    public function destroy($id)
    {
        return redirect()->route('admin.courses.index');
    }
}
