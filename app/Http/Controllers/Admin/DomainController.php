<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DomainController extends Controller
{
    public function index()
    {
        return view('admin.domains.index');
    }

    public function create()
    {
        return view('admin.domains.create');
    }

    public function store()
    {
        return redirect()->route('admin.domains.index');
    }

    public function show($id)
    {
        return view('admin.domains.show');
    }

    public function edit($id)
    {
        return view('admin.domains.edit');
    }

    public function update($id)
    {
        return redirect()->route('admin.domains.index');
    }

    public function destroy($id)
    {
        return redirect()->route('admin.domains.index');
    }
}
