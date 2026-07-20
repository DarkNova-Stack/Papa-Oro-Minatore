<?php

namespace App\Http\Controllers;

use App\Models\Checkout;
use App\Models\CheckoutItem;
use App\Models\DigitalProduct;
use Illuminate\Http\Request;
use Stripe\PaymentIntent;
use Stripe\Stripe;

use Illuminate\Support\Facades\DB;
use App\Models\PromoCode;
class CartController extends Controller
{
    private function cartKey(): string
    {
        return auth()->check() ? 'cart_'.auth()->id() : 'cart';
    }

    public function index()
    {
        $cart = session()->get($this->cartKey(), []);
        $productIds = array_keys($cart);

        $products = DigitalProduct::with(['activity', 'book'])
            ->whereIn('id', $productIds)
            ->get();

        $cartItems = [];
        $subtotal = 0;
        $totalItems = 0;

        foreach ($products as $product) {
            $qty = $cart[$product->id]['quantity'] ?? 1;
            $itemTotal = $product->price * $qty;
            $subtotal += $itemTotal;
            $totalItems += $qty;

            $cartItems[] = [
                'product' => $product,
                'quantity' => $qty,
                'total' => $itemTotal,
            ];
        }

        return view('Cart', compact('cartItems', 'subtotal', 'totalItems'));
    }

    public function add(Request $request, DigitalProduct $product)
    {
        $cart = session()->get($this->cartKey(), []);
        $currentQty = $cart[$product->id]['quantity'] ?? 0;
        $cart[$product->id] = ['quantity' => $currentQty + 1];
        session()->put($this->cartKey(), $cart);

        $cartCount = array_sum(array_column($cart, 'quantity'));

        return response()->json([
            'success' => true,
            'message' => 'Added to cart!',
            'cartCount' => $cartCount,
        ]);
    }

    public function update(Request $request, DigitalProduct $product)
    {
        $qty = max(1, intval($request->get('quantity', 1)));
        $cart = session()->get($this->cartKey(), []);
        $cart[$product->id] = ['quantity' => $qty];
        session()->put($this->cartKey(), $cart);

        $productIds = array_keys($cart);
        $products = DigitalProduct::whereIn('id', $productIds)->get()->keyBy('id');

        $subtotal = 0;
        $totalItems = 0;
        $itemTotal = 0;

        foreach ($cart as $id => $item) {
            $p = $products[$id] ?? null;
            if ($p) {
                $lineTotal = $p->price * $item['quantity'];
                $subtotal += $lineTotal;
                $totalItems += $item['quantity'];
                if ($id == $product->id) {
                    $itemTotal = $lineTotal;
                }
            }
        }

        return response()->json([
            'success' => true,
            'itemTotal' => number_format($itemTotal, 2),
            'subtotal' => number_format($subtotal, 2),
            'total' => number_format($subtotal, 2),
            'totalItems' => $totalItems,
        ]);
    }

    public function remove(DigitalProduct $product)
    {
        $cart = session()->get($this->cartKey(), []);
        unset($cart[$product->id]);
        session()->put($this->cartKey(), $cart);

        $productIds = array_keys($cart);
        $products = DigitalProduct::whereIn('id', $productIds)->get()->keyBy('id');

        $subtotal = 0;
        $totalItems = 0;

        foreach ($cart as $id => $item) {
            $p = $products[$id] ?? null;
            if ($p) {
                $subtotal += $p->price * $item['quantity'];
                $totalItems += $item['quantity'];
            }
        }

        return response()->json([
            'success' => true,
            'subtotal' => number_format($subtotal, 2),
            'total' => number_format($subtotal, 2),
            'totalItems' => $totalItems,
            'cartCount' => $totalItems,
        ]);
    }

    public function count()
    {
        $cart = session()->get($this->cartKey(), []);
        $count = array_sum(array_column($cart, 'quantity'));

        return response()->json(['count' => $count]);
    }

    public function checkout()
    {
        $cart = session()->get($this->cartKey(), []);

        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $productIds = array_keys($cart);
        $products = DigitalProduct::whereIn('id', $productIds)->get()->keyBy('id');

        $cartItems = [];
        $subtotal = 0;
        $itemCount = 0;

        foreach ($cart as $productId => $item) {
            $product = $products[$productId] ?? null;
            if (! $product) {
                continue;
            }

            $qty = $item['quantity'] ?? 1;
            $lineTotal = $product->price * $qty;
            $subtotal += $lineTotal;
            $itemCount += $qty;

            $cartItems[] = (object) [
                'product' => $product,
                'quantity' => $qty,
                'unit_price' => $product->price,
                'total_price' => $lineTotal,
            ];
        }

        if (empty($cartItems)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $total = $subtotal;

        Stripe::setApiKey(config('services.stripe.secret'));
        $paymentIntent = PaymentIntent::create([
            'amount' => round($total * 100),
            'currency' => 'usd',
            'automatic_payment_methods' => ['enabled' => true],
        ]);

        return view('Checkout', compact('cartItems', 'subtotal', 'total', 'itemCount', 'paymentIntent'));
    }

        public function checkoutStore(Request $request)
    {
        $validated = $request->validate([
            'address' => 'required|string|max:255',
            'address2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip' => 'required|string|max:20',
            'country' => 'required|string|max:2',
            'cardName' => 'required|string|max:100',
            'terms' => 'required|accepted',
            'stripe_payment_intent_id' => 'required|string',
            'promo_code' => 'nullable|string',
        ]);

        $user = auth()->user();
        $newsletter = $request->boolean('newsletter');

        $cart = session()->get($this->cartKey(), []);
        if (empty($cart)) {
            return response()->json(['error' => 'Your cart is empty.'], 400);
        }

        $productIds = array_keys($cart);
        $products = DigitalProduct::whereIn('id', $productIds)->get()->keyBy('id');

        $subtotal = 0;
        $cartItems = [];

        foreach ($cart as $productId => $item) {
            $product = $products[$productId] ?? null;
            if (!$product) continue;
            $qty = $item['quantity'] ?? 1;
            $lineTotal = $product->price * $qty;
            $subtotal += $lineTotal;
            $cartItems[] = ['product' => $product, 'qty' => $qty, 'line_total' => $lineTotal];
        }

        if (empty($cartItems)) {
            return response()->json(['error' => 'Cart items not found.'], 400);
        }

        $total = $subtotal;

        // ===== PROMO CODE LOGIC — THE MISSING BLOCK =====
    $promoCode = null;
    $discountAmount = null;

    // Try request first, then Stripe metadata fallback
    $codeToUse = $request->input('promo_code');

    if (!$codeToUse) {
        try {
            \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
            $intent = \Stripe\PaymentIntent::retrieve($validated['stripe_payment_intent_id']);
            $codeToUse = $intent->metadata['promo_code'] ?? null;
        } catch (\Exception $e) {}
    }

    if ($codeToUse) {
        $promoCode = \App\Models\PromoCode::where('code', strtoupper($codeToUse))->first();
        if ($promoCode && $promoCode->isValid()) {
            $discountAmount = round($subtotal * ($promoCode->discount / 100), 2);
            $total = $subtotal - $discountAmount;
            $promoCode->incrementUsage();
        }
    }

        // Verify Stripe
        try {
            \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
            $intent = \Stripe\PaymentIntent::retrieve($validated['stripe_payment_intent_id']);
            if ($intent->status !== 'succeeded') {
                return response()->json(['error' => 'Payment not completed. Please try again.'], 400);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Payment verification failed: ' . $e->getMessage()], 400);
        }

        // ===== GENERATE ORDER NUMBER (ADD THIS) =====
        $year = now()->year;
        $lastOrder = \App\Models\Checkout::where('order_number', 'like', "PAPA-{$year}-%")
            ->orderBy('id', 'desc')
            ->first();
        $nextNum = 1;
        if ($lastOrder) {
            $parts = explode('-', $lastOrder->order_number);
            $nextNum = (int) end($parts) + 1;
        }
        $orderNumber = 'PAPA-' . $year . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
        // ===== END ORDER NUMBER =====

        \DB::beginTransaction();
        try {
            $nameParts = explode(' ', $user->name, 2);

            $checkout = \App\Models\Checkout::create([
                'user_id' => $user->id,
                'order_number' => $orderNumber, // ← ADD THIS
                'email' => $user->email,
                'first_name' => $nameParts[0] ?? $user->name,
                'last_name' => $nameParts[1] ?? '',
                'phone' => $user->phone,
                'address' => $validated['address'],
                'address2' => $validated['address2'] ?? null,
                'city' => $validated['city'],
                'state' => $validated['state'],
                'zip' => $validated['zip'],
                'country' => $validated['country'],
                'card_name' => $validated['cardName'],
                'notes' => null,
                'newsletter' => $newsletter,
                'terms_accepted' => true,
                'subtotal' => $subtotal,
                'total' => $total,
                'status' => 'paid',
                'stripe_payment_intent_id' => $validated['stripe_payment_intent_id'],
                'promo_code_id' => $promoCode?->id,
            'discount_amount' => $discountAmount,
            ]);

            foreach ($cartItems as $item) {
                \App\Models\CheckoutItem::create([
                    'checkout_id' => $checkout->id,
                    'digital_product_id' => $item['product']->id,
                    'product_name' => $item['product']->title,
                    'quantity' => $item['qty'],
                    'unit_price' => $item['product']->price,
                    'total_price' => $item['line_total'],
                ]);
            }

            \DB::commit();
            session()->forget($this->cartKey());

            return response()->json([
                'success' => true,
                'redirect' => route('checkout.success', ['order' => $checkout->order_number]),
            ]);
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['error' => 'Database error: ' . $e->getMessage()], 500);
        }
    }

    public function checkoutSuccess($order = null)
    {
        if ($order) {
            $checkout = Checkout::with(['items.digitalProduct'])
                ->where('order_number', $order)
                ->firstOrFail();
        } else {
            $checkout = Checkout::with(['items.digitalProduct'])
                ->when(auth()->id(), fn ($q) => $q->where('user_id', auth()->id()))
                ->latest()
                ->firstOrFail();
        }

        $category = $checkout->items->first()?->digitalProduct?->category ?? 'Digital Products';

        return view('Confirmation', compact('checkout', 'category'));
    }

    public function download(CheckoutItem $item)
    {
        $checkout = Checkout::where('id', $item->checkout_id)
            ->where('status', 'paid')
            ->first();

        if (! $checkout) {
            abort(403, 'Invalid order.');
        }

        $product = $item->digitalProduct;
        if (! $product || ! $product->digital_file) {
            abort(404, 'File not available.');
        }

        $path = storage_path('app/public/'.$product->digital_file);
        if (! file_exists($path)) {
            abort(404, 'File missing on server.');
        }

        return response()->download($path, $product->title.'.pdf');
    }

    public function profile()
    {
        $user = auth()->user();
        $orders = Checkout::with(['items.digitalProduct'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
        $totalSpent = $orders->where('status', 'paid')->sum('total');
        $totalOrders = $orders->count();

        return view('profile', compact('user', 'orders', 'totalSpent', 'totalOrders'));
    }
}
