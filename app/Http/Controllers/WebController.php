<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class WebController extends Controller
{
    public function home()
    {
        return view('frontend.brand.home');
    }

    public function about()
    {
        return $this->brandPage('about');
    }

    public function philosophy()
    {
        return $this->brandPage('philosophy');
    }

    public function ritual()
    {
        return $this->brandPage('ritual');
    }

    public function contact()
    {
        return view('frontend.brand.contact');
    }

    public function up()
    {
        return response()->json(['status' => 'ok'], 200);
    }

    public function contactPost(StoreContactRequest $request)
    {
        $validated = $request->validated();

        // Send email to admin/support
        try {
            if (in_array(config('mail.default'), ['log', 'array'], true)) {
                throw new \RuntimeException('Contact mail transport is not configured.');
            }
            Mail::to('aushveraglobalbiz1718@gmail.com')
                ->send(new ContactMail($validated));

            return back()->with('contact_success', 'Thank you for reaching out! We\'ll get back to you soon.');
        } catch (\Exception $e) {
            \Log::warning('Contact form message could not be delivered.', ['type' => $e::class]);
            return back()->withInput()->withErrors([
                'delivery' => 'We could not send your message. Please try again or email us directly.',
            ]);
        }
    }

    public function products(Request $request)
    {
        if (!config('app.storefront_orders_enabled')) {
            return view('frontend.brand.collection');
        }

        $productsQuery = Product::with('category');

        if ($request->filled('search')) {
            $search = trim(strip_tags($request->search));
            $productsQuery->where('name', 'like', '%' . $search . '%');
        }
        if ($request->filled('category')) {
            $productsQuery->where('category_id', $request->category);
        }

        $products = $productsQuery->latest()->paginate(12);
        $categories = Category::orderBy('name')->get();

        return view('frontend.products', compact('products', 'categories'));
    }

    public function product(Request $request)
    {
        if (!config('app.storefront_orders_enabled')) {
            return redirect()->route('ashvattha');
        }

        $productId = $request->query('id');
        if ($productId) {
            $product = Product::with(['category', 'reviews.user'])->findOrFail($productId);
            $related = Product::with('category')
                ->where('id', '!=', $product->id)
                ->where('category_id', $product->category_id)
                ->take(4)->get();
            return view('frontend.product', compact('product', 'related'));
        }

        try {
            $products = Product::active()->with('category')->latest()->take(4)->get();
        } catch (\Exception $e) {
            $products = Product::with('category')->latest()->take(4)->get();
        }
        return view('frontend.product', compact('products'));
    }

    public function cart()
    {
        return view('frontend.cart');
    }

    public function payment()
    {
        abort_unless(config('app.storefront_orders_enabled'), 404);

        return view('frontend.payment');
    }

    public function profile()
    {
        $user = auth()->user();
        if ($user && $user->is_active !== false && ($user->isAdmin() || $user->isSuperAdmin())) {
            return redirect()->route('admin.dashboard');
        }

        return view('frontend.profile', ['user' => $user]);
    }

    public function terms()
    {
        return $this->brandPage('terms');
    }

    public function brandPage(string $page)
    {
        $content = config("brand_pages.{$page}");
        abort_unless(is_array($content), 404);

        return view('frontend.brand.page', $content + ['page' => $page]);
    }

    public function sitemap()
    {
        $routes = ['home', 'about', 'philosophy', 'products', 'ashvattha', 'ritual', 'contact',
            'terms', 'privacy', 'shipping', 'returns', 'faq', 'safety'];

        return response()->view('frontend.brand.sitemap', compact('routes'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    // ─── Admin (view-only routes, actual data via API) ───────────────────────

    public function adminDashboard()
    {
        return view('admin.dashboard');
    }

    public function adminProducts()
    {
        $products   = Product::with('category')->latest()->get();
        $categories = Category::orderBy('name')->get();
        return view('admin.products', compact('products', 'categories'));
    }

    public function adminOrders()
    {
        $orders = Order::with('user')->latest()->take(50)->get();
        return view('admin.orders', compact('orders'));
    }

    public function adminUsers()
    {
        $users = User::latest()->get();
        return view('admin.users', compact('users'));
    }

    public function adminReviews()
    {
        $reviews = Review::with(['user', 'product'])->latest()->get();
        return view('admin.reviews', compact('reviews'));
    }

    public function adminCategories()
    {
        $categories = Category::withCount('products')->get();
        return view('admin.categories', compact('categories'));
    }

    public function adminCoupons()
    {
        return view('admin.coupons');
    }

    public function adminSubscriptions()
    {
        return view('admin.subscriptions');
    }

    public function adminEmails()
    {
        return view('admin.emails');
    }

    public function adminRegister()
    {
        return view('admin.register');
    }

    public function adminLoginHistory()
    {
        return view('admin.login-history');
    }

    public function logout()
    {
        \Illuminate\Support\Facades\Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return response()->noContent();
    }

    public function adminLogout()
    {
        \Illuminate\Support\Facades\Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect(url('/profile?intent=admin-login'))->with('success', 'You have been logged out.');
    }
}
