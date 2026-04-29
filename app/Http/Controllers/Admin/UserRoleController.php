<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserRoleController extends Controller
{
    public function index(): View
    {
        return view('admin.users', [
            'users' => User::query()->orderBy('name')->get(),
            'roles' => User::availableRoles(),
            'sections' => User::availableSections(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'role' => ['required', 'string', 'in:'.implode(',', array_keys(User::availableRoles()))],
        ]);

        $user->update([
            'role' => $request->string('role')->toString(),
        ]);

        return back()->with('status', 'user-role-updated');
    }

    public function storeRole(Request $request): RedirectResponse
    {
        $data = $this->validateRole($request, true);

        Role::query()->create($data);

        return back()->with('status', 'role-created');
    }

    public function updateRole(Request $request, string $roleKey): RedirectResponse
    {
        $role = Role::query()->where('key', $roleKey)->firstOrFail();
        $data = $this->validateRole($request, false, $roleKey);

        if ($roleKey !== $data['key']) {
            User::query()->where('role', $roleKey)->update(['role' => $data['key']]);
        }

        $role->update($data);

        return back()->with('status', 'role-updated');
    }

    /**
     * @return array{key: string, label: string, sections: array<int, string>}
     */
    protected function validateRole(Request $request, bool $isCreating, ?string $currentKey = null): array
    {
        $request->validate([
            'key' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9_-]+$/', $isCreating ? 'unique:roles,key' : 'unique:roles,key,'.$currentKey.',key'],
            'label' => ['required', 'string', 'max:255'],
            'sections' => ['nullable', 'array'],
            'sections.*' => ['string', 'in:'.implode(',', User::availableSections())],
            'grant_all' => ['nullable', 'boolean'],
        ]);

        $sections = $request->boolean('grant_all')
            ? ['*']
            : array_values(array_unique($request->input('sections', [])));

        if ($sections === []) {
            $sections = ['dashboard', 'profile'];
        }

        return [
            'key' => $request->string('key')->lower()->toString(),
            'label' => $request->string('label')->toString(),
            'sections' => $sections,
        ];
    }
}