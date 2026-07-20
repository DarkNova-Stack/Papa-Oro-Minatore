<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class NewsletterController extends Controller
{
    // ==================== ADMIN ====================

    public function adminIndex(Request $request)
    {
        $query = NewsletterSubscriber::orderBy('id', 'desc');

        if ($request->filled('search')) {
            $query->where('email', 'like', '%'.$request->get('search').'%')
                ->orWhere('name', 'like', '%'.$request->get('search').'%');
        }

        if ($request->filled('source') && $request->get('source') !== 'all') {
            $query->where('source', $request->get('source'));
        }

        if ($request->filled('status') && $request->get('status') !== 'all') {
            $query->where('status', $request->get('status'));
        }

        $subscribers = $query->paginate(10)->withQueryString();
        $totalCount = NewsletterSubscriber::where('status', 'subscribed')->count();
        $monthlyCount = NewsletterSubscriber::where('status', 'subscribed')
            ->whereMonth('created_at', now()->month)
            ->count();

        return view('dashboard.dashboard-newsletter', compact('subscribers', 'totalCount', 'monthlyCount'));
    }

    public function storeAdmin(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:newsletter_subscribers,email',
            'name' => 'nullable|string|max:255',
            'source' => 'required|in:website,footer,contact,activities,popup,manual',
            'status' => 'required|in:subscribed,unsubscribed',
        ]);

        $validated['subscribed_at'] = now();

        NewsletterSubscriber::create($validated);

        return redirect()->route('admin.newsletter.index')->with('success', 'Subscriber added.');
    }

    public function toggleStatus(NewsletterSubscriber $subscriber)
    {
        if ($subscriber->status === 'subscribed') {
            $subscriber->update([
                'status' => 'unsubscribed',
                'unsubscribed_at' => now(),
            ]);
        } else {
            $subscriber->update([
                'status' => 'subscribed',
                'unsubscribed_at' => null,
                'subscribed_at' => now(),
            ]);
        }

        return redirect()->route('admin.newsletter.index')->with('success', 'Status updated.');
    }

    public function destroy(NewsletterSubscriber $subscriber)
    {
        $subscriber->delete();

        return redirect()->route('admin.newsletter.index')->with('success', 'Subscriber deleted.');
    }

    public function exportCsv()
    {
        $subscribers = NewsletterSubscriber::where('status', 'subscribed')->get();

        $csv = "Email,Name,Source,Date Joined\n";
        foreach ($subscribers as $s) {
            $csv .= '"'.$s->email.'","'.($s->name ?? '').'","'.$s->source.'","'.$s->subscribed_at->format('M d, Y')."\"\n";
        }

        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="newsletter-subscribers.csv"',
        ]);
    }

    // ==================== FRONTEND ====================

    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'name' => 'nullable|string|max:255',
            'source' => 'nullable|string|max:50',
        ]);

        $existing = NewsletterSubscriber::where('email', $validated['email'])->first();

        if ($existing) {
            if ($existing->status === 'subscribed') {
                return back()->with('newsletter_info', 'You are already subscribed!');
            } else {
                $existing->update([
                    'status' => 'subscribed',
                    'unsubscribed_at' => null,
                    'subscribed_at' => now(),
                ]);

                return back()->with('newsletter_success', 'Welcome back! You are re-subscribed.');
            }
        }

        NewsletterSubscriber::create([
            'email' => $validated['email'],
            'name' => $validated['name'] ?? null,
            'source' => $validated['source'] ?? 'website',
            'status' => 'subscribed',
            'subscribed_at' => now(),
        ]);

        return back()->with('newsletter_success', 'Thank you for joining the Adventure Club!');
    }
}
