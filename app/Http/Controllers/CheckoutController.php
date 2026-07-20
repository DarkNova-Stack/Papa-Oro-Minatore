<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Checkout;
use App\Models\CheckoutItem;
use App\Models\PromoCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class CheckoutController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    public function show()
    {
        $rawCart = session('cart', []);
        if (empty($rawCart)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $cart = [];
        if (is_array($rawCart)) {
            if (array_keys($rawCart) !== range(0, count($rawCart) - 1)) {
                $cart = $rawCart;
            } else {
                $first = reset($rawCart);
                if (is_array($first)) {
                    if (isset($first['book_id'])) {
                        foreach ($rawCart as $item) $cart[$item['book_id']] = ($item['qty'] ?? 1);
                    } elseif (isset($first['id'])) {
                        foreach ($rawCart as $item) $cart[$item['id']] = ($item['qty'] ?? 1);
                    }
                } else {
                    foreach ($rawCart as $id) $cart[$id] = 1;
                }
            }
        }

        $bookIds = array_keys($cart);
        $books = Book::whereIn('id', $bookIds)->get()->keyBy('id');

        $cartItems = [];
        $subtotal = 0;

        foreach ($cart as $bookId => $qty) {
            $book = $books[$bookId] ?? null;
            if (!$book) continue;
            $qty = max(1, (int) $qty);
            $lineTotal = $book->price * $qty;
            $subtotal += $lineTotal;
            $cartItems[] = (object) [
                'book' => $book,
                'quantity' => $qty,
                'unit_price' => $book->price,
                'total_price' => $lineTotal,
            ];
        }

        if (empty($cartItems)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $total = $subtotal;

        $paymentIntent = PaymentIntent::create([
            'amount' => round($total * 100),
            'currency' => 'usd',
            'automatic_payment_methods' => ['enabled' => true],
        ]);

        return view('checkout', compact('cartItems', 'subtotal', 'total', 'paymentIntent'));
    }

    public function validatePromo(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'payment_intent_id' => 'required|string',
            'subtotal' => 'required|numeric|min:0',
        ]);

        $promo = PromoCode::where('code', strtoupper($request->code))->first();

        if (!$promo || !$promo->isValid()) {
            return response()->json(['valid' => false, 'message' => 'Invalid or expired promo code.'], 422);
        }

        $subtotal = (float) $request->subtotal;
        $discountAmount = round($subtotal * ($promo->discount / 100), 2);
        $newTotal = $subtotal - $discountAmount;

        try {
            // ===== SAVE PROMO CODE INTO STRIPE METADATA =====
            PaymentIntent::update($request->payment_intent_id, [
                'amount' => round($newTotal * 100),
                'metadata' => [
                    'promo_code' => $promo->code,
                    'discount_percent' => $promo->discount,
                    'original_subtotal' => $subtotal,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['valid' => false, 'message' => 'Could not update payment amount.'], 500);
        }

        return response()->json([
            'valid' => true,
            'promo_code' => $promo->code,
            'discount_percent' => $promo->discount,
            'discount_amount' => $discountAmount,
            'new_total' => $newTotal,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'nullable|email',
            'firstName' => 'nullable|string|max:100',
            'lastName' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
            'address' => 'required|string|max:255',
            'address2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip' => 'required|string|max:20',
            'country' => 'required|string|max:2',
            'cardName' => 'required|string|max:100',
            'notes' => 'nullable|string|max:1000',
            'newsletter' => 'nullable|boolean',
            'terms' => 'required|accepted',
            'stripe_payment_intent_id' => 'required|string',
            'promo_code' => 'nullable|string',
        ]);

        // Cart normalization
        $rawCart = session('cart', []);
        $cart = [];
        if (is_array($rawCart)) {
            if (array_keys($rawCart) !== range(0, count($rawCart) - 1)) {
                $cart = $rawCart;
            } else {
                $first = reset($rawCart);
                if (is_array($first)) {
                    if (isset($first['book_id'])) {
                        foreach ($rawCart as $item) $cart[$item['book_id']] = ($item['qty'] ?? 1);
                    } elseif (isset($first['id'])) {
                        foreach ($rawCart as $item) $cart[$item['id']] = ($item['qty'] ?? 1);
                    }
                } else {
                    foreach ($rawCart as $id) $cart[$id] = 1;
                }
            }
        }

        $bookIds = array_keys($cart);
        $books = Book::whereIn('id', $bookIds)->get()->keyBy('id');

        $subtotal = 0;
        $cartItems = [];

        foreach ($cart as $bookId => $qty) {
            $book = $books[$bookId] ?? null;
            if (!$book) continue;
            $qty = max(1, (int) $qty);
            $lineTotal = $book->price * $qty;
            $subtotal += $lineTotal;
            $cartItems[] = ['book' => $book, 'qty' => $qty, 'line_total' => $lineTotal];
        }

        if (empty($cartItems)) {
            return response()->json(['error' => 'Cart is empty'], 400);
        }

        $total = $subtotal;

        // Verify Stripe PaymentIntent
        try {
            $intent = PaymentIntent::retrieve($validated['stripe_payment_intent_id']);
            if ($intent->status !== 'succeeded') {
                return response()->json(['error' => 'Payment not completed. Please try again.'], 400);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Payment verification failed.'], 400);
        }

        // ===== READ PROMO CODE FROM STRIPE METADATA =====
        $promoCode = null;
        $discountAmount = null;

        $stripePromoCode = $intent->metadata['promo_code'] ?? null;
        if ($stripePromoCode) {
            $promoCode = PromoCode::where('code', strtoupper($stripePromoCode))->first();
            if ($promoCode && $promoCode->isValid()) {
                $discountAmount = round($subtotal * ($promoCode->discount / 100), 2);
                $total = $subtotal - $discountAmount;
                $promoCode->incrementUsage();
            }
        }
        // ================================================

        // Save to DB
        DB::beginTransaction();
        try {
            $checkout = Checkout::create([
                'user_id' => auth()->id(),
                'email' => $validated['email'] ?? auth()->user()->email ?? null,
                'first_name' => $validated['firstName'] ?? null,
                'last_name' => $validated['lastName'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'],
                'address2' => $validated['address2'] ?? null,
                'city' => $validated['city'],
                'state' => $validated['state'],
                'zip' => $validated['zip'],
                'country' => $validated['country'],
                'card_name' => $validated['cardName'],
                'notes' => $validated['notes'] ?? null,
                'newsletter' => $validated['newsletter'] ?? false,
                'terms_accepted' => true,
                'subtotal' => $subtotal,
                'total' => $total,
                'status' => 'paid',
                'stripe_payment_intent_id' => $validated['stripe_payment_intent_id'],
                'promo_code_id' => $promoCode?->id,
                'discount_amount' => $discountAmount,
            ]);

            foreach ($cartItems as $item) {
                CheckoutItem::create([
                    'checkout_id' => $checkout->id,
                    'book_id' => $item['book']->id,
                    'book_name' => $item['book']->title,
                    'quantity' => $item['qty'],
                    'unit_price' => $item['book']->price,
                    'total_price' => $item['line_total'],
                ]);
            }

            DB::commit();
            session()->forget('cart');

            return response()->json([
                'success' => true,
                'redirect' => route('checkout.success'),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Something went wrong. Please try again.'], 500);
        }
    }

    public function success()
    {
        $checkout = Checkout::with(['items', 'promoCode'])
            ->where('user_id', auth()->id())
            ->latest()
            ->first();

        return view('Confirmation', compact('checkout'));
    }
}
