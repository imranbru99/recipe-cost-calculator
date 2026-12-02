<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'record' => [
                'title' => 'Recipe Cost Calculator',
                'category' => 'Restaurant',
                'blurb' => 'Recipe, Portions, Food cost, Tested on, Ticket, Approved',
                'body' => 'Juniperworks records Recipe Cost Calculator for Recipe Cost Calculator in Penang.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Recipe Cost Calculator',
                'category' => 'Restaurant',
                'blurb' => 'Guest, Favourite dish, Usual covers, House account, Credit ok, Priority',
                'body' => 'Juniperworks records Accounts · Recipe Cost Calculator for Recipe Cost Calculator in Penang.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Juniperworks',
                'category' => 'Restaurant',
                'blurb' => 'Money record, Issued, Chase on, Currency, Late fee, Approved',
                'body' => 'Juniperworks records Money · Juniperworks for Recipe Cost Calculator in Penang.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Penang',
                'category' => 'Restaurant',
                'blurb' => 'Person, Hourly rate, Phone, Station, Overtime ok, Emergency contact',
                'body' => 'Juniperworks records Crew · Penang for Recipe Cost Calculator in Penang.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Recipe Cost Calculator',
                'category' => 'Restaurant',
                'blurb' => 'Supplier, Pack quantity, Lead days, Minimum order, Contract until, Tax number',
                'body' => 'Juniperworks records Suppliers · Recipe Cost Calculator for Recipe Cost Calculator in Penang.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Juniperworks',
                'category' => 'Restaurant',
                'blurb' => 'Entry, Owner, What happened, Severity, Cost impact, Visible to the team',
                'body' => 'Juniperworks records Diary · Juniperworks for Recipe Cost Calculator in Penang.',
                'image' => '',
            ],
        ];
    }
}
