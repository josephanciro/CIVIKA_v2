<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->select('id', 'name', 'email', 'role', 'created_at');

        if ($search = $request->string('search')->toString()) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
        }

        $role = $request->string('role')->toString();
        if (in_array($role, User::ROLES, true)) {
            if ($role === User::ROLE_USER) {
                // "user" also covers empty/old roles
                $query->where(fn ($q) => $q
                    ->whereNotIn('role', [User::ROLE_ADMIN, User::ROLE_PROJECT_MANAGER, User::ROLE_APPROVER])
                    ->orWhereNull('role'));
            } else {
                $query->where('role', $role);
            }
        }

        // Count of members per role (for the cards at the top)
        $counts = array_fill_keys(User::ROLES, 0);
        foreach (User::selectRaw('role, COUNT(*) as total')->groupBy('role')->get() as $row) {
            $key = in_array($row->role, User::ROLES, true) ? $row->role : User::ROLE_USER;
            $counts[$key] += (int) $row->total;
        }

        return view('teams.index', [
            'members' => $query->orderBy('name')->paginate(10)->withQueryString(),
            'counts' => $counts,
        ]);
    }

        public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:30'],
            'email' => ['required', 'email', 'min:3', 'max:30', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:16'],
            'role' => ['required', Rule::in(User::ROLES)],
        ]);

        User::create($validated); // the password is hashed automatically

        return redirect()->route('teams.index')
            ->with('status', 'Account created for ' . $validated['name'] . '.');
    }

    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(User::ROLES)],
        ]);

        if ($user->is(auth()->user()) && $validated['role'] !== User::ROLE_ADMIN) {
            return back()->withErrors(['role' => 'You cannot remove your own admin role.']);
        }

        $user->update(['role' => $validated['role']]);

        return back()->with('status', $user->name . "'s role was updated.");
    }
}