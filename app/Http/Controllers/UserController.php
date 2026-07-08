<?php

namespace App\Http\Controllers;

use App\Services\UserDirectoryService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private readonly UserDirectoryService $userDirectoryService)
    {
    }

    public function index(Request $request): View
    {
        return view('users.index', [
            'users' => $this->userDirectoryService->visibleFor($request->user()),
        ]);
    }
}
