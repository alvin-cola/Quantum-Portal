<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Document;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PortalController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'pinned' => Announcement::published()->where('is_pinned', true)->latest('published_at')->first(),
            'latest' => Announcement::published()->latest('published_at')->limit(3)->get(),
            'documents' => Document::latest()->limit(3)->get(),
            'stats' => [
                'announcements' => Announcement::published()->count(),
                'resources' => Document::count(),
            ],
        ]);
    }

    public function announcement(Announcement $announcement)
    {
        abort_unless($announcement->published_at && $announcement->published_at->isPast(), 404);

        return view('pages.announcement', ['announcement' => $announcement]);
    }

    /** Local-disk downloads in development. On AWS files are served by S3. */
    public function download(Document $document)
    {
        abort_unless(config('portal.resources_disk') === 'local', 404);

        return Storage::disk('local')->download($document->path, $document->original_name);
    }

    /**
     * Machine-readable status used by the pipeline's smoke test to confirm
     * that the commit it just deployed is the one now serving traffic.
     */
    public function health(): JsonResponse
    {
        try {
            DB::select('select 1');
            $database = 'ok';
        } catch (Throwable) {
            $database = 'error';
        }

        return response()->json([
            'status' => $database === 'ok' ? 'ok' : 'degraded',
            'app' => config('portal.name'),
            'version' => config('portal.version'),
            'build_sha' => config('portal.build_sha'),
            'build_time' => config('portal.build_time'),
            'database' => $database,
        ], $database === 'ok' ? 200 : 503);
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('home');
    }
}
