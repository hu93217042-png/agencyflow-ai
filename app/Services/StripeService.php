<?php
namespace App\Services;

use App\Models\Agency;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Carbon\Carbon;
use Stripe\StripeClient;

class StripeService
{
    private StripeClient $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret'));
    }

    public function createCustomer(Agency $agency): string
    {
        $customer = $this->stripe->customers->create([
            'name'  => $agency->name,
            'email' => $agency->email,
            'metadata' => ['agency_id' => $agency->id],
        ]);
        return $customer->id;
    }

    public function createCheckoutSession(Agency $agency, SubscriptionPlan $plan, string $cycle): array
    {
        $priceId = $cycle === 'yearly'
            ? $plan->stripe_price_yearly_id
            : $plan->stripe_price_monthly_id;

        $session = $this->stripe->checkout->sessions->create([
            'mode'        => 'subscription',
            'line_items'  => [['price' => $priceId, 'quantity' => 1]],
            'success_url' => route('billing.success').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'  => route('billing.cancel'),
            'metadata'    => ['agency_id' => $agency->id, 'plan_id' => $plan->id],
        ]);

        return ['url' => $session->url, 'session_id' => $session->id];
    }

    public function handleWebhook(array $payload, string $signature): void
    {
        $event = \Stripe\Webhook::constructEvent(
            json_encode($payload),
            $signature,
            config('services.stripe.webhook_secret')
        );

        match ($event->type) {
            'invoice.paid'                   => $this->handleInvoicePaid($event->data->object),
            'customer.subscription.deleted'  => $this->handleSubscriptionDeleted($event->data->object),
            'customer.subscription.updated'  => $this->handleSubscriptionUpdated($event->data->object),
            default                          => null,
        };
    }

    private function handleInvoicePaid(object $invoice): void
    {
        $sub = Subscription::where('payment_reference', $invoice->subscription)->first();
        if ($sub) {
            $sub->update(['status' => 'active']);
            \App\Models\PaymentTransaction::create([
                'agency_id'              => $sub->agency_id,
                'subscription_id'        => $sub->id,
                'gateway'                => 'stripe',
                'gateway_transaction_id' => $invoice->id,
                'amount'                 => $invoice->amount_paid / 100,
                'currency'               => strtoupper($invoice->currency),
                'status'                 => 'completed',
            ]);
        }
    }

    private function handleSubscriptionDeleted(object $sub): void
    {
        Subscription::where('payment_reference', $sub->id)
            ->update(['status' => 'cancelled', 'cancelled_at' => now()]);
    }

    private function handleSubscriptionUpdated(object $sub): void
    {
        Subscription::where('payment_reference', $sub->id)
            ->update(['status' => $sub->status, 'ends_at' => \Carbon\Carbon::createFromTimestamp($sub->current_period_end)]);
    }
}
