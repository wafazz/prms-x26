<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePassengerRequest;
use App\Http\Requests\UpdatePassengerRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PassengerController extends Controller
{
    public function index()
    {
        $passengers = User::where('role', 'passenger')
            ->withCount('resourceUsages')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.passengers.index', compact('passengers'));
    }

    public function create()
    {
        return view('admin.passengers.create');
    }

    public function store(StorePassengerRequest $request)
    {
        User::create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => Hash::make($request->validated('password')),
            'role' => 'passenger',
            'membership_level' => $request->validated('membership_level'),
        ]);

        return redirect()->route('admin.passengers.index')->with('success', 'Passenger created successfully.');
    }

    public function show(User $passenger)
    {
        $passenger->loadCount('resourceUsages');
        $recentUsage = $passenger->resourceUsages()->with('resource')->latest('used_at')->limit(10)->get();

        return view('admin.passengers.show', compact('passenger', 'recentUsage'));
    }

    public function edit(User $passenger)
    {
        return view('admin.passengers.edit', compact('passenger'));
    }

    public function update(UpdatePassengerRequest $request, User $passenger)
    {
        $passenger->update($request->validated());

        return redirect()->route('admin.passengers.index')->with('success', 'Passenger updated successfully.');
    }

    public function destroy(User $passenger)
    {
        $passenger->delete();

        return redirect()->route('admin.passengers.index')->with('success', 'Passenger removed successfully.');
    }

    public function updateMembership(Request $request, User $passenger)
    {
        $validated = $request->validate([
            'membership_level' => 'required|in:silver,gold,platinum',
        ]);

        $oldLevel = $passenger->membership_level;
        $passenger->update(['membership_level' => $validated['membership_level']]);

        $action = (User::HIERARCHY[$validated['membership_level']] > User::HIERARCHY[$oldLevel]) ? 'upgraded' : 'downgraded';

        return back()->with('success', "{$passenger->name} {$action} to " . ucfirst($validated['membership_level']) . ".");
    }
}
