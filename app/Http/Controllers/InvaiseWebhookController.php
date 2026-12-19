<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Invaise\Model\WebhookEvent;

// Receives invAIse webhooks; the invaise.webhook middleware already checked the signature (invaise #764).
class InvaiseWebhookController extends Controller
{
    public function __invoke(Request $request)
    {
        /** @var WebhookEvent $event */
        $event = $request->attributes->get('invaise_event');

        // Retries keep the same event id: handle each id once.
        if (!Cache::add('invaise-event:' . $event->id, true, now()->addDays(4))) {
            return response()->noContent();
        }

        // Answer within 10 seconds; dispatch a queued job for slow work.
        match ($event->type) {
            'subscription.created', 'subscription.activated', 'subscription.reactivated'
                => Log::info("[invaise] give access: {$event->customer['email']} ({$event->product['name']})"),
            'subscription.suspended', 'subscription.ended'
                => Log::info("[invaise] remove access: {$event->customer['email']}"),
            'license.activated', 'license.deactivated'
                => Log::info("[invaise] {$event->type} {$event->license['key']} on {$event->data['domain']}"),
            default => Log::info("[invaise] {$event->type} {$event->id}"),
        };

        return response()->noContent();
    }
}
