<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Support\SystemHeartbeat;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * The whole authenticated area of the Lite kit: a dashboard that shows the
 * signed-in user's account state and the system heartbeats, plus a
 * self-service account-deactivation action that exercises the `is_active`
 * flag and the EnsureUserIsActive middleware.
 *
 * Route middleware (`auth`, `verified`, `user.active`) is applied in
 * routes/web.php rather than here.
 */
class AccountController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        abort_if($user === null, 403);

        return view('dashboard', [
            'user' => $user,
            'heartbeats' => [
                SystemHeartbeat::queueWorker(),
                SystemHeartbeat::scheduler(),
            ],
        ]);
    }

    public function deactivate(Request $request): RedirectResponse
    {
        $request->validate([
            'confirm' => ['accepted'],
        ]);

        $user = $request->user();
        abort_if($user === null, 403);

        $user->forceFill([
            'is_active' => false,
            'deactivated_at' => now(),
        ])->save();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('landing')
            ->with('status', 'Your account has been deactivated and you have been signed out. Contact support if you need it reactivated.');
    }
}
