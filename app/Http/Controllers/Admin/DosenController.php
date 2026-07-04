<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DosenController extends Controller
{
    public function index()
    {
        return view('admin.dosens.index');
    }

    public function create()
    {
        return view('admin.dosens.create');
    }

    public function store()
    {
        return redirect()->route('admin.dosens.index');
    }

    public function show($id)
    {
        return view('admin.dosens.show');
    }

    public function edit($id)
    {
        return view('admin.dosens.edit');
    }

    public function update($id)
    {
        return redirect()->route('admin.dosens.index');
    }

    public function destroy($id)
    {
        return redirect()->route('admin.dosens.index');
    }
}
