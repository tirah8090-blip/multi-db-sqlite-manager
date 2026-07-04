<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AcademicYearController extends Controller
{
    public function index()
    {
        return view('admin.academic-years.index');
    }

    public function create()
    {
        return view('admin.academic-years.create');
    }

    public function store()
    {
        return redirect()->route('admin.academic-years.index');
    }

    public function show($id)
    {
        return view('admin.academic-years.show');
    }

    public function edit($id)
    {
        return view('admin.academic-years.edit');
    }

    public function update($id)
    {
        return redirect()->route('admin.academic-years.index');
    }

    public function destroy($id)
    {
        return redirect()->route('admin.academic-years.index');
    }
}
