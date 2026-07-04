<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class EnrollmentController extends Controller
{
    public function index()
    {
        return view('admin.enrollments.index');
    }

    public function create()
    {
        return view('admin.enrollments.create');
    }

    public function store()
    {
        return redirect()->route('admin.enrollments.index');
    }

    public function show($id)
    {
        return view('admin.enrollments.show');
    }

    public function edit($id)
    {
        return view('admin.enrollments.edit');
    }

    public function update($id)
    {
        return redirect()->route('admin.enrollments.index');
    }

    public function destroy($id)
    {
        return redirect()->route('admin.enrollments.index');
    }
}
