<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ProgramStudyController extends Controller
{
    public function index()
    {
        return view('admin.program-studies.index');
    }

    public function create()
    {
        return view('admin.program-studies.create');
    }

    public function store()
    {
        return redirect()->route('admin.program-studies.index');
    }

    public function show($id)
    {
        return view('admin.program-studies.show');
    }

    public function edit($id)
    {
        return view('admin.program-studies.edit');
    }

    public function update($id)
    {
        return redirect()->route('admin.program-studies.index');
    }

    public function destroy($id)
    {
        return redirect()->route('admin.program-studies.index');
    }
}
