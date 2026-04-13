<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreResourceRequest;
use App\Models\Resource;

class AdminResourceController extends Controller
{
    public function index()
    {
        $resources = Resource::withCount('usages')->orderBy('minimum_membership_level')->get();

        return view('admin.resources.index', compact('resources'));
    }

    public function create()
    {
        return view('admin.resources.create');
    }

    public function store(StoreResourceRequest $request)
    {
        Resource::create($request->validated());

        return redirect()->route('admin.resources.index')->with('success', 'Resource created successfully.');
    }

    public function edit(Resource $resource)
    {
        return view('admin.resources.edit', compact('resource'));
    }

    public function update(StoreResourceRequest $request, Resource $resource)
    {
        $resource->update($request->validated());

        return redirect()->route('admin.resources.index')->with('success', 'Resource updated successfully.');
    }

    public function destroy(Resource $resource)
    {
        $resource->delete();

        return redirect()->route('admin.resources.index')->with('success', 'Resource decommissioned successfully.');
    }
}
