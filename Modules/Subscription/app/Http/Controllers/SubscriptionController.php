<?php

namespace Modules\Subscription\Http\Controllers;

use App\Http\Controllers\Api\BaseApiController;
use Illuminate\Http\Request;
use Modules\Subscription\Models\Plan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Cashier\Subscription;

class SubscriptionController extends BaseApiController
{
    /**
     * Get all available plans
     */
    public function plans()
    {
        $plans = Plan::active()->get();
        return $this->successResponse($plans);
    }

    /**
     * Get current user's subscription
     */
    public function current()
    {
        $user = Auth::user();
        
        $subscription = $user->subscription('default');
        $plan = null;
        
        if ($subscription) {
            $plan = Plan::where('stripe_price_id', $subscription->stripe_price)->first();
    }

        return $this->successResponse([
            'subscription' => $subscription,
            'plan' => $plan,
            'on_trial' => $user->onTrial(),
            'subscribed' => $user->subscribed('default'),
            'on_grace_period' => $subscription ? $subscription->onGracePeriod() : false,
        ]);
    }

    /**
     * Subscribe to a plan
     */
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'payment_method' => 'required|string',
        ]);

        $user = Auth::user();
        $plan = Plan::findOrFail($validated['plan_id']);

        if (!$plan->stripe_price_id) {
            return $this->errorResponse('Plan is not configured with Stripe', 400);
    }

        try {
            // Create or update subscription
            if ($user->subscribed('default')) {
                $user->subscription('default')->swap($plan->stripe_price_id);
            } else {
                $user->newSubscription('default', $plan->stripe_price_id)
                    ->create($validated['payment_method']);
            }

            return $this->successResponse([
                'message' => 'Successfully subscribed to plan',
                'subscription' => $user->subscription('default'),
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    /**
     * Cancel subscription
     */
    public function cancel()
    {
        $user = Auth::user();

        if (!$user->subscribed('default')) {
            return $this->errorResponse('No active subscription found', 404);
        }

        try {
            $user->subscription('default')->cancel();
            
            return $this->successResponse([
                'message' => 'Subscription cancelled successfully',
                'subscription' => $user->subscription('default'),
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    /**
     * Resume subscription
     */
    public function resume()
    {
        $user = Auth::user();

        if (!$user->subscription('default') || !$user->subscription('default')->onGracePeriod()) {
            return $this->errorResponse('No subscription on grace period found', 404);
        }

        try {
            $user->subscription('default')->resume();
            
            return $this->successResponse([
                'message' => 'Subscription resumed successfully',
                'subscription' => $user->subscription('default'),
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    /**
     * Update payment method
     */
    public function updatePaymentMethod(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => 'required|string',
        ]);

        $user = Auth::user();

        try {
            $user->updateDefaultPaymentMethod($validated['payment_method']);
            
            return $this->successResponse([
                'message' => 'Payment method updated successfully',
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    /**
     * Get invoice history
     */
    public function invoices()
    {
        $user = Auth::user();
        $invoices = $user->invoices();

        return $this->successResponse($invoices);
    }

    /**
     * Get upcoming invoice
     */
    public function upcomingInvoice()
    {
        $user = Auth::user();

        if (!$user->subscribed('default')) {
            return $this->errorResponse('No active subscription found', 404);
        }

        try {
            $invoice = $user->upcomingInvoice();
            return $this->successResponse($invoice);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }
}
