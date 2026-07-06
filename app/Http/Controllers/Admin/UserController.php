<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->whereIn('role', ['admin', 'customer'])
            ->when($request->role, fn ($query, $role) => $query->where('role', $role))
            ->when($request->search, function ($query, $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User()]);
    }

    public function store(AdminUserRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $data['email_verified_at'] = now();
        User::create($data);

        return redirect()->route('admin.users.index')->with('status', 'User created successfully.');
    }

    public function edit(User $user): View
    {
        abort_if($user->isSuperAdmin(), 403);

        return view('admin.users.form', compact('user'));
    }

    public function update(AdminUserRequest $request, User $user): RedirectResponse
    {
        abort_if($user->isSuperAdmin(), 403);

        $user->update($this->payload($request));

        return redirect()->route('admin.users.index')->with('status', 'User updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_if($user->isSuperAdmin(), 403);
        $user->update(['is_active' => false]);

        return back()->with('status', 'User disabled successfully.');
    }

    private function payload(AdminUserRequest $request): array
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        unset($data['password_confirmation']);

        return $data;
    }
}
