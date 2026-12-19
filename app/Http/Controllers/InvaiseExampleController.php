<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Invaise\Exception\ApiException;
use Invaise\Exception\ConnectionException;
use Invaise\Invaise;

// invAIse SDK example (invaise #764): hosted checkout and licence keys. The secrets stay on the server.
class InvaiseExampleController extends Controller
{
    public function __construct(private readonly Invaise $invaise)
    {
    }

    public function index(Request $request)
    {
        return view('invaise', ['checkout' => $request->query('checkout'), 'result' => session('result')]);
    }

    public function checkout(Request $request)
    {
        try {
            $session = $this->invaise->checkout->start([
                'activity_id' => (int) env('INVAISE_PRODUCT_ID'),
                'quantity' => max(1, (int) $request->input('quantity', 1)),
                'success_url' => url('/?checkout=success'),
                'cancel_url' => url('/?checkout=cancelled'),
            ]);
        } catch (ApiException $e) {
            // e.g. 410 not_on_sale, 409 checkout_paused (the body has a message for the buyer)
            return back()->with('result', ['error' => $e->errorCode, 'message' => $e->getMessage()]);
        }

        return redirect()->away($session->checkoutUrl, 303);
    }

    public function license(Request $request)
    {
        $data = $request->validate([
            'action' => 'required|in:activate,validate,deactivate',
            'license_key' => 'required|string|max:200',
            'domain' => 'nullable|string|max:255',
        ]);
        $domain = $data['domain'] ?? null;

        try {
            $result = match ($data['action']) {
                'activate' => $this->invaise->licenses->activate($data['license_key'], (string) $domain)->raw,
                'deactivate' => $this->invaise->licenses->deactivate($data['license_key'], (string) $domain),
                // leave the domain empty for a SaaS product ("licence check without domain activation")
                default => $this->invaise->licenses->validate($data['license_key'], $domain)->raw,
            };
        } catch (ConnectionException $e) {
            // invAIse not reachable: let a paying customer in and log it.
            Log::warning('invAIse unreachable, licence check skipped: ' . $e->getMessage());
            $result = ['valid' => true, 'status' => 'unchecked'];
        } catch (ApiException $e) {
            $result = ['error' => $e->errorCode, 'message' => $e->getMessage()];
        }

        return $request->expectsJson() ? response()->json($result) : back()->with('result', $result);
    }
}
