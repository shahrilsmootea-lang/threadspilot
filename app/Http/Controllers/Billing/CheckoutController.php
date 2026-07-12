<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\Chip\ChipPurchaseService;
use App\Services\Chip\SubscriptionActivationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function store(Plan $plan, ChipPurchaseService $purchases): RedirectResponse
    {
        $result = $purchases->createSubscriptionPurchase(Auth::user(), $plan);

        Subscription::create([
            'user_id' => Auth::id(),
            'plan_id' => $plan->id,
            'chip_purchase_id' => $result['purchase_id'],
            'status' => 'pending',
        ]);

        return redirect()->away($result['checkout_url']);
    }

    public function success(): RedirectResponse
    {
        return redirect()->route('tetapan')->with('status', 'Pembayaran berjaya! Langganan anda sedang diaktifkan.');
    }

    public function failure(): RedirectResponse
    {
        return redirect()->route('harga')->withErrors(['checkout' => 'Pembayaran tidak berjaya. Sila cuba semula.']);
    }

    /**
     * Skrin checkout tiruan — hanya wujud untuk CHIP_FAKE_MODE=true supaya alur
     * langganan boleh diuji tempatan tanpa akaun CHIP sebenar.
     */
    public function fakeCheckout(Plan $plan): View
    {
        abort_unless(config('services.chip.fake'), 404);

        return view('billing.fake-checkout', ['plan' => $plan]);
    }

    public function fakeCheckoutConfirm(Plan $plan, SubscriptionActivationService $activation): RedirectResponse
    {
        abort_unless(config('services.chip.fake'), 404);

        $subscription = Subscription::where('user_id', Auth::id())
            ->where('plan_id', $plan->id)
            ->where('status', 'pending')
            ->latest()
            ->firstOrFail();

        $activation->activate($subscription, ['id' => $subscription->chip_purchase_id, 'payment_method' => 'fpx (simulasi)']);

        return redirect()->route('tetapan')->with('status', "Langganan {$plan->name} diaktifkan! (mod ujian)");
    }
}
