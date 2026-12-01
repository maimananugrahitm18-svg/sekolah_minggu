<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ChildManagementController extends Controller
{
    public function index(Request $request): View
    {
        $classes = SchoolClass::where('status', 'active')->get();

        $children = Child::with(['user', 'schoolClass'])
            ->when($request->class_id, fn ($q, $id) => $q->where('class_id', $id))
            ->when($request->search, function ($q, $s) {
                $q->where('nickname', 'like', "%{$s}%")
                    ->orWhere('participant_code', 'like', "%{$s}%");
            })
            ->latest()
            ->paginate(20);

        return view('admin.children.index', compact('children', 'classes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'nickname' => ['required', 'string', 'max:60'],
            'participant_code' => ['required', 'string', 'max:32', 'alpha_num', 'unique:children,participant_code'],
            'pin' => ['required', 'string', 'min:4', 'max:12'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'avatar' => ['nullable', 'string', 'max:32'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $code = strtoupper(trim($validated['participant_code']));

        DB::transaction(function () use ($validated, $code) {
            $user = User::create([
                'name' => $validated['name'],
                'username' => $code,
                'password' => Hash::make($validated['pin']),
                'role' => 'child',
                'status' => $validated['status'],
            ]);

            Child::create([
                'user_id' => $user->id,
                'class_id' => $validated['class_id'] ?? null,
                'participant_code' => $code,
                'nickname' => $validated['nickname'],
                'avatar' => $validated['avatar'] ?: 'lamb',
                'status' => $validated['status'],
            ]);
        });

        return back()->with('success', 'Data anak berhasil ditambahkan.');
    }

    public function update(Request $request, Child $child): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'nickname' => ['required', 'string', 'max:60'],
            'participant_code' => ['required', 'string', 'max:32', 'alpha_num', Rule::unique('children', 'participant_code')->ignore($child->id)],
            'pin' => ['nullable', 'string', 'min:4', 'max:12'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'avatar' => ['nullable', 'string', 'max:32'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $code = strtoupper(trim($validated['participant_code']));

        DB::transaction(function () use ($validated, $child, $code) {
            $userData = [
                'name' => $validated['name'],
                'username' => $code,
                'status' => $validated['status'],
            ];

            if (! empty($validated['pin'])) {
                $userData['password'] = Hash::make($validated['pin']);
            }

            $child->user->update($userData);

            $child->update([
                'class_id' => $validated['class_id'] ?? null,
                'participant_code' => $code,
                'nickname' => $validated['nickname'],
                'avatar' => $validated['avatar'] ?: $child->avatar,
                'status' => $validated['status'],
            ]);
        });

        return back()->with('success', 'Data anak berhasil diperbarui.');
    }

    public function destroy(Child $child): RedirectResponse
    {
        $child->user->delete();

        return back()->with('success', 'Data anak berhasil dihapus.');
    }
}
