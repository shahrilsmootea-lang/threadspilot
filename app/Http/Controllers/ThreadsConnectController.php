<?php

namespace App\Http\Controllers;

use App\Contracts\ThreadsClientInterface;
use App\Models\ThreadsAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ThreadsConnectController extends Controller
{
    public function redirect(Request $request, ThreadsClientInterface $threads): RedirectResponse
    {
        $state = Str::random(40);
        $request->session()->put('threads_oauth_state', $state);

        return redirect()->away($threads->getAuthorizeUrl($state));
    }

    public function callback(Request $request, ThreadsClientInterface $threads): RedirectResponse
    {
        $code = $request->query('code', 'fake-code');

        $data = $threads->exchangeCode($code);

        $accountLimit = Auth::user()->subscription?->plan?->threads_accounts_limit ?? 1;

        if (Auth::user()->threadsAccounts()->count() >= $accountLimit) {
            return redirect()->route('register')->withErrors([
                'threads' => "Plan anda hanya membenarkan {$accountLimit} akaun Threads. Upgrade untuk tambah lagi.",
            ]);
        }

        ThreadsAccount::updateOrCreate(
            ['user_id' => Auth::id(), 'threads_user_id' => $data['user_id']],
            [
                'username' => '@'.$data['username'],
                'access_token' => $data['access_token'],
                'token_expires_at' => now()->addSeconds($data['expires_in']),
                'status' => 'connected',
                'avatar_color' => collect(['#185FA5', '#FAC775', '#1E9E5A', '#B9791F'])->random(),
                'connected_at' => now(),
            ]
        );

        return redirect()->route('register');
    }

    /**
     * Skrin consent tiruan — hanya wujud untuk THREADS_FAKE_MODE=true supaya alur
     * connect boleh diuji tempatan tanpa Meta App yang diluluskan.
     */
    public function fakeConsent(Request $request): \Illuminate\Contracts\View\View|RedirectResponse
    {
        if (! config('services.threads.fake')) {
            abort(404);
        }

        if ($request->has('approve')) {
            return redirect()->route('auth.threads.callback', ['code' => 'fake-code-'.Str::random(8)]);
        }

        return view('threads.fake-consent', ['state' => $request->query('state')]);
    }
}
