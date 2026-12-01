<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Services\AvatarService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * User Accounts: list, create and edit, with a profile picture on edit (TFA7).
 */
class UserController extends Controller
{
    /**
     * GET /users — shows each user's prepared avatar (or the placeholder).
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $users = User::query()
            ->search($search)
            ->orderBy('full_name')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users', 'search'));
    }

    /**
     * GET /users/create — the empty form.
     */
    public function create(): View
    {
        return view('users.create', ['user' => new User]);
    }

    /**
     * POST /users — StoreUserRequest checks username (required, unique) and full name.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        User::create($request->validated());

        return redirect()->route('users.index')->with('status', 'User added.');
    }

    /**
     * GET /users/{user}/edit — the form, pre-filled, with the profile picture field.
     */
    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    /**
     * PUT /users/{user} — validate, prepare and store a new avatar if one was
     * chosen, then save. Only the avatar's path is written to the database.
     */
    public function update(UpdateUserRequest $request, User $user, AvatarService $avatars): RedirectResponse
    {
        $data = $request->safe()->only(['username', 'full_name']);

        if ($request->hasFile('avatar')) {
            $oldPath = $user->avatar;
            $data['avatar'] = $avatars->store($request->file('avatar'));
            $avatars->delete($oldPath);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('status', 'Changes saved.');
    }
}
