<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShortUrlRequest;
use App\Services\ShortUrlService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Illuminate\View\View;

class ShortUrlController extends Controller
{
    public function __construct(private readonly ShortUrlService $shortUrlService)
    {
    }

    public function index(Request $request): View
    {
        return view('short-urls.index', [
            'shortUrls' => $this->shortUrlService->visibleFor($request->user()),
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->canCreateShortUrls(), 403);

        return view('short-urls.create');
    }

    public function store(StoreShortUrlRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $this->shortUrlService->createFor($request->user(), $validated['original_url']);
        } catch (InvalidArgumentException $exception) {
            return back()
                ->withInput()
                ->withErrors(['original_url' => $exception->getMessage()]);
        }

        return redirect()
            ->route('dashboard')
            ->with('status', 'Short URL created.');
    }

    public function redirect(string $shortCode): RedirectResponse
    {
        $shortUrl = $this->shortUrlService->findByCode($shortCode);

        return redirect()->away($shortUrl->original_url);
    }
}
