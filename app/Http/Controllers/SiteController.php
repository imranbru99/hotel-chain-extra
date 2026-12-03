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
                'title' => 'Hotel Chain Extra',
                'category' => 'Local business',
                'blurb' => 'Folio, Room, Rate, Quantity, Priority, Window start',
                'body' => 'Yarrowhall records Hotel Chain Extra for Hotel Chain Extra in Riyadh.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Hotel Chain Extra',
                'category' => 'Local business',
                'blurb' => 'Account, Phone, City, Customer since, Balance, External reference',
                'body' => 'Yarrowhall records Accounts · Hotel Chain Extra for Hotel Chain Extra in Riyadh.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Yarrowhall',
                'category' => 'Local business',
                'blurb' => 'Reference, Receipt sent, Currency, Approved, Money note, Net',
                'body' => 'Yarrowhall records Money · Yarrowhall for Hotel Chain Extra in Riyadh.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Riyadh',
                'category' => 'Local business',
                'blurb' => 'Badge, Crew note, Language, Hired, Hours this week, Overtime ok',
                'body' => 'Yarrowhall records Crew · Riyadh for Hotel Chain Extra in Riyadh.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Hotel Chain Extra',
                'category' => 'Local business',
                'blurb' => 'Supplier contact, Minimum order, Contract until, Ships from, Next delivery, Preferred',
                'body' => 'Yarrowhall records Suppliers · Hotel Chain Extra for Hotel Chain Extra in Riyadh.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Yarrowhall',
                'category' => 'Local business',
                'blurb' => 'Witness, File reference, Cost impact, Extra note, What happened, Severity',
                'body' => 'Yarrowhall records Diary · Yarrowhall for Hotel Chain Extra in Riyadh.',
                'image' => '',
            ],
        ];
    }
}
