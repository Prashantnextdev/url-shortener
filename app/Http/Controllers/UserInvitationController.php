<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserInvitationRequest;
use App\Models\Company;
use App\Services\UserInvitationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class UserInvitationController extends Controller
{
    public function __construct(private readonly UserInvitationService $invitationService)
    {
    }

    public function create(Request $request): View
    {
        $roles = $this->invitationService->availableRolesFor($request->user());

        abort_if($roles === [], 403);

        return view('users.invite', [
            'companies' => $request->user()->isSuperAdmin() ? Company::orderBy('name')->get() : collect(),
            'roles' => $roles,
        ]);
    }

    public function store(StoreUserInvitationRequest $request): RedirectResponse
    {
        try {
            $this->invitationService->invite($request->user(), $request->validated());
        } catch (InvalidArgumentException $exception) {
            return back()
                ->withInput()
                ->withErrors(['company_id' => $exception->getMessage()]);
        }

        return redirect()
            ->route('dashboard')
            ->with('status', 'User is created.');
    }
}
