<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Services\ResourceAccessService;

class ResourceController extends Controller
{
    public function __construct(private ResourceAccessService $accessService) {}

    public function index()
    {
        $user = auth()->user();
        $resources = Resource::orderBy('minimum_membership_level')->get();

        return view('resources.index', compact('resources', 'user'));
    }

    public function useResource(Resource $resource)
    {
        $result = $this->accessService->useResource(auth()->user(), $resource);

        $type = $result['success'] ? 'success' : 'error';

        return back()->with($type, $result['message']);
    }

    public function myUsage()
    {
        $usages = auth()->user()->resourceUsages()
            ->with('resource')
            ->latest('used_at')
            ->paginate(20);

        return view('resources.my-usage', compact('usages'));
    }
}
