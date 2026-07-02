<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Link;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LinkApiController extends Controller
{
    /**
     * List all links belonging to the authenticated user.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $links = Auth::user()
            ->links()
            ->withCount('transitions')
            ->latest()
            ->get()
            ->map(fn (Link $link) => $this->formatLink($link));

        return response()->json($links);
    }

    /**
     * Create a new short link.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'original_url' => ['required', 'url', 'max:2048'],
        ]);

        $link = Auth::user()->links()->create([
            'original_url' => $validated['original_url'],
        ]);

        $link->loadCount('transitions');

        return response()->json($this->formatLink($link), 201);
    }

    /**
     * Show link details and statistics.
     *
     * @param Link $link
     * @return JsonResponse
     */
    public function show(Link $link): JsonResponse
    {
        $this->authorizeOwnership($link);

        $link->loadCount('transitions');

        $analytics = [
            'browsers' => $link->transitions()
                ->selectRaw('browser, COUNT(*) as count')
                ->groupBy('browser')
                ->orderByDesc('count')
                ->get(),
            'countries' => $link->transitions()
                ->selectRaw('country, COUNT(*) as count')
                ->groupBy('country')
                ->orderByDesc('count')
                ->get(),
            'referrers' => $link->transitions()
                ->selectRaw('referrer, COUNT(*) as count')
                ->groupBy('referrer')
                ->orderByDesc('count')
                ->get(),
            'timeline' => $link->transitions()
                ->selectRaw('DATE(created_at) as date, COUNT(*) as clicks')
                ->groupByRaw('DATE(created_at)')
                ->orderBy('date')
                ->get(),
        ];

        $data = $this->formatLink($link);
        $data['analytics'] = $analytics;

        return response()->json($data);
    }

    /**
     * Update a link's original URL.
     *
     * @param Request $request
     * @param Link $link
     * @return JsonResponse
     */
    public function update(Request $request, Link $link): JsonResponse
    {
        $this->authorizeOwnership($link);

        $validated = $request->validate([
            'original_url' => ['required', 'url', 'max:2048'],
        ]);

        $link->update($validated);
        $link->loadCount('transitions');

        return response()->json($this->formatLink($link));
    }

    /**
     * Delete a link and all its transitions.
     *
     * @param Link $link
     * @return JsonResponse
     */
    public function destroy(Link $link): JsonResponse
    {
        $this->authorizeOwnership($link);

        $link->delete();

        return response()->json(null, 204);
    }

    /**
     * Ensure the authenticated user owns the link.
     *
     * @param Link $link
     * @return void
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function authorizeOwnership(Link $link): void
    {
        if ($link->user_id !== Auth::id()) {
            abort(403, 'You do not own this link.');
        }
    }

    /**
     * Format a link model into a JSON-friendly array.
     *
     * @param Link $link
     * @return array<string, mixed>
     */
    private function formatLink(Link $link): array
    {
        return [
            'id'           => $link->id,
            'original_url' => $link->original_url,
            'code'         => $link->code,
            'short_url'    => $link->short_url,
            'clicks_count' => $link->transitions_count ?? 0,
            'created_at'   => $link->created_at?->toIso8601String(),
            'updated_at'   => $link->updated_at?->toIso8601String(),
        ];
    }
}
