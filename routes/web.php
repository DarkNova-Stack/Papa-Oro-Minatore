<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AdminBookController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminPromoCodeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DigitalProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Models\Book;
use App\Models\Checkout;
use App\Models\DigitalProduct;
use App\Models\NewsletterSubscriber;
use Illuminate\Support\Facades\Route;
use Rap2hpoutre\FastExcel\FastExcel;
use Rap2hpoutre\FastExcel\SheetCollection;




// ==================== ADMIN ONLY (DASHBOARD + ALL ADMIN ROUTES) ====================
Route::middleware(['admin.required'])->group(function () {

    // Dashboard Overview
    Route::get('/dashboard', function () {
        $totalBooks = Book::count();
        $availableBooks = Book::where('status', 'available')->count();
        $comingSoonBooks = Book::where('status', 'coming_soon')->count();
        $totalProducts = DigitalProduct::where('status', 'published')->count();
        $totalSubscribers = NewsletterSubscriber::where('status', 'subscribed')->count();
        $weeklySubscribers = NewsletterSubscriber::where('status', 'subscribed')
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();
        $totalOrders = Checkout::count();
        $totalRevenue = Checkout::where('status', 'paid')->sum('total');
        $recentOrders = Checkout::with('items')->orderBy('created_at', 'desc')->limit(5)->get();

        return view('dashboard.dashboard-index', compact(
            'totalBooks', 'availableBooks', 'comingSoonBooks',
            'totalProducts', 'totalSubscribers', 'weeklySubscribers',
            'totalOrders', 'totalRevenue', 'recentOrders'
        ));
    })->name('dashboard-index');

    // Dashboard Export
Route::get('/dashboard/export', function () {
    // Sheet 1: Overview
    $overview = collect([
        ['Metric' => 'Total Books', 'Value' => Book::count()],
        ['Metric' => 'Available Books', 'Value' => Book::where('status', 'available')->count()],
        ['Metric' => 'Coming Soon Books', 'Value' => Book::where('status', 'coming_soon')->count()],
        ['Metric' => 'Published Digital Products', 'Value' => DigitalProduct::where('status', 'published')->count()],
        ['Metric' => 'Total Subscribers', 'Value' => NewsletterSubscriber::where('status', 'subscribed')->count()],
        ['Metric' => 'Weekly Subscribers', 'Value' => NewsletterSubscriber::where('status', 'subscribed')->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count()],
        ['Metric' => 'Total Orders', 'Value' => Checkout::count()],
        ['Metric' => 'Paid Orders', 'Value' => Checkout::where('status', 'paid')->count()],
        ['Metric' => 'Pending Orders', 'Value' => Checkout::where('status', 'pending')->count()],
        ['Metric' => 'Total Revenue', 'Value' => '$'.number_format(Checkout::where('status', 'paid')->sum('total'), 2)],
    ]);

    // Sheet 2: Orders
    $orders = Checkout::orderBy('created_at', 'desc')->get()->map(fn ($o) => [
        'Order #' => $o->order_number,
        'Customer' => $o->first_name.' '.$o->last_name,
        'Email' => $o->email,
        'Status' => ucfirst($o->status),
        'Subtotal' => $o->subtotal,
        'Total' => $o->total,
        'Payment ID' => $o->stripe_payment_intent_id,
        'Date' => $o->created_at->format('Y-m-d H:i:s'),
    ]);

    // Sheet 3: Books
    $books = Book::orderBy('id')->get()->map(fn ($b) => [
        'ID' => $b->id,
        'Title' => $b->title,
        'Status' => $b->status,
        'Created At' => $b->created_at->format('Y-m-d H:i:s'),
    ]);

    // Sheet 4: Products
    $products = DigitalProduct::orderBy('id')->get()->map(fn ($p) => [
        'ID' => $p->id,
        'Title' => $p->title,
        'Price' => $p->price,
        'Status' => $p->status,
        'Featured' => $p->featured ? 'Yes' : 'No',
        'Cart Enabled' => $p->cart_enabled ? 'Yes' : 'No',
        'Created At' => $p->created_at->format('Y-m-d H:i:s'),
    ]);

    // Sheet 5: Subscribers
    $subscribers = NewsletterSubscriber::orderBy('id')->get()->map(fn ($s) => [
        'ID' => $s->id,
        'Email' => $s->email,
        'Status' => $s->status,
        'Source' => $s->source,
        'Subscribed At' => $s->created_at->format('Y-m-d H:i:s'),
    ]);

    $sheets = new SheetCollection([
        'Overview' => $overview,
        'Orders' => $orders,
        'Books' => $books,
        'Digital Products' => $products,
        'Subscribers' => $subscribers,
    ]);

    return (new FastExcel($sheets))->download('papa-oro-dashboard-'.now()->format('Y-m-d').'.xlsx');
})->name('dashboard.export');

    // Dashboard Orders

    Route::get('/dashboard-orders', [AdminOrderController::class, 'index'])->name('dashboard-orders');

    // ==================== ADMIN BOOKS ====================

    Route::get('/dashboard-books', [AdminBookController::class, 'index'])->name('admin.books.index');

    Route::get('/dashboard-books/create', [AdminBookController::class, 'create'])->name('admin.books.create');

    Route::post('/dashboard-books', [AdminBookController::class, 'store'])->name('admin.books.store');

    Route::get('/dashboard-books/{book}/edit', [AdminBookController::class, 'edit'])->name('admin.books.edit');

    Route::put('/dashboard-books/{book}', [AdminBookController::class, 'update'])->name('admin.books.update');

    Route::delete('/dashboard-books/{book}', [AdminBookController::class, 'destroy'])->name('admin.books.destroy');

    // ==================== ADMIN CHARACTERS ====================

    Route::get('/dashboard-characters', [CharacterController::class, 'adminIndex'])->name('admin.characters.index');

    Route::get('/dashboard-characters/create', [CharacterController::class, 'create'])->name('admin.characters.create');

    Route::post('/dashboard-characters', [CharacterController::class, 'store'])->name('admin.characters.store');

    Route::get('/dashboard-characters/{character}/edit', [CharacterController::class, 'edit'])->name('admin.characters.edit');

    Route::put('/dashboard-characters/{character}', [CharacterController::class, 'update'])->name('admin.characters.update');

    Route::delete('/dashboard-characters/{character}', [CharacterController::class, 'destroy'])->name('admin.characters.destroy');

    Route::get('/dashboard-characters/search-ajax', [CharacterController::class, 'searchAjax'])->name('admin.characters.search.ajax');

    // ==================== ADMIN ACTIVITIES ====================

    Route::get('/dashboard-activities', [ActivityController::class, 'adminIndex'])->name('admin.activities.index');

    Route::get('/dashboard-activities/create', [ActivityController::class, 'create'])->name('admin.activities.create');

    Route::post('/dashboard-activities', [ActivityController::class, 'store'])->name('admin.activities.store');

    Route::get('/dashboard-activities/{activity}/edit', [ActivityController::class, 'edit'])->name('admin.activities.edit');

    Route::put('/dashboard-activities/{activity}', [ActivityController::class, 'update'])->name('admin.activities.update');

    Route::delete('/dashboard-activities/{activity}', [ActivityController::class, 'destroy'])->name('admin.activities.destroy');

    Route::get('/dashboard-activities/search-ajax', [ActivityController::class, 'searchAjax'])->name('admin.activities.search.ajax');

    // ==================== ADMIN DIGITAL PRODUCTS ====================

    Route::get('/dashboard-digital-products', [DigitalProductController::class, 'adminIndex'])->name('admin.digital-products.index');

    Route::get('/dashboard-digital-products/create', [DigitalProductController::class, 'create'])->name('admin.digital-products.create');

    Route::post('/dashboard-digital-products', [DigitalProductController::class, 'store'])->name('admin.digital-products.store');

    Route::get('/dashboard-digital-products/{digitalProduct}/edit', [DigitalProductController::class, 'edit'])->name('admin.digital-products.edit');

    Route::put('/dashboard-digital-products/{digitalProduct}', [DigitalProductController::class, 'update'])->name('admin.digital-products.update');

    Route::delete('/dashboard-digital-products/{digitalProduct}', [DigitalProductController::class, 'destroy'])->name('admin.digital-products.destroy');

    Route::post('/dashboard-digital-products/{digitalProduct}/toggle-featured', [DigitalProductController::class, 'toggleFeatured'])->name('admin.digital-products.toggle-featured');

    Route::get('/dashboard-digital-products/search-ajax', [DigitalProductController::class, 'searchAjax'])->name('admin.digital-products.search.ajax');

    // ==================== ADMIN PROMO CODES ====================

    Route::get('/dashboard-promo-codes', [AdminPromoCodeController::class, 'index'])->name('admin.promo-codes.index');

    Route::get('/dashboard-promo-codes/create', [AdminPromoCodeController::class, 'create'])->name('admin.promo-codes.create');

    Route::post('/dashboard-promo-codes', [AdminPromoCodeController::class, 'store'])->name('admin.promo-codes.store');

    Route::get('/dashboard-promo-codes/{promoCode}/edit', [AdminPromoCodeController::class, 'edit'])->name('admin.promo-codes.edit');

    Route::put('/dashboard-promo-codes/{promoCode}', [AdminPromoCodeController::class, 'update'])->name('admin.promo-codes.update');

    Route::delete('/dashboard-promo-codes/{promoCode}', [AdminPromoCodeController::class, 'destroy'])->name('admin.promo-codes.destroy');

    // ==================== ADMIN NEWSLETTER ====================

    Route::get('/dashboard-newsletter', [NewsletterController::class, 'adminIndex'])->name('admin.newsletter.index');

    Route::post('/dashboard-newsletter', [NewsletterController::class, 'storeAdmin'])->name('admin.newsletter.store');

    Route::post('/dashboard-newsletter/{subscriber}/toggle', [NewsletterController::class, 'toggleStatus'])->name('admin.newsletter.toggle');

    Route::delete('/dashboard-newsletter/{subscriber}', [NewsletterController::class, 'destroy'])->name('admin.newsletter.destroy');

    Route::get('/dashboard-newsletter/export', [NewsletterController::class, 'exportCsv'])->name('admin.newsletter.export');

});

// ==================== FRONTEND (PUBLIC) ====================

Route::get('/books/search-ajax', [BookController::class, 'searchAjax'])->name('books.search.ajax');

Route::get('/books', [BookController::class, 'index'])->name('books');

Route::get('/books/search', [BookController::class, 'search'])->name('books.search');

Route::get('/books/{id}', [BookController::class, 'show'])->name('books.show');

Route::get('/characters', [CharacterController::class, 'index'])->name('characters');

Route::get('/activities', [ActivityController::class, 'index'])->name('activities');

Route::get('/shop', [DigitalProductController::class, 'shop'])->name('shop');

Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// ==================== STATIC PAGES (PUBLIC) ====================

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('Contact');
});

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// ==================== CART (PUBLIC, USER-SPECIFIC) ====================

Route::get('/cart', [CartController::class, 'index'])->name('cart');

Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');

Route::post('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');

Route::post('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

// ==================== AUTH REQUIRED (CHECKOUT) ====================

Route::middleware(['auth.required'])->group(function () {

    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');

    Route::post('/checkout/store', [CartController::class, 'checkoutStore'])->name('checkout.store');

    Route::get('/checkout/success/{order?}', [CartController::class, 'checkoutSuccess'])->name('checkout.success');

    Route::post('/checkout/validate-promo', [CheckoutController::class, 'validatePromo'])->name('checkout.validate-promo');

    Route::get('/download/{item}', [CartController::class, 'download'])->name('download');

    Route::get('/profile', [CartController::class, 'profile'])->name('user.profile');

});

// ==================== AUTH ROUTES (BREEZE) ====================
require __DIR__.'/auth.php';
