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

        return back()->with('success', 'Thanks! Brinecroft will follow up within one business day.');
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
            'dill-spears' => [
                'title' => 'Dill Spear Cases',
                'summary' => 'Classic garlic-dill spears packed for deli coolers.',
                'body' => 'Brinecroft logs cucumber grade, brine salinity, and jar seal times on every spear lot.',
                'image' => 'https://images.unsplash.com/photo-1600628421055-4d30de868b8f?auto=format&fit=crop&w=1600&q=80',
            ],
            'bread-butter-chips' => [
                'title' => 'Bread & Butter Chips',
                'summary' => 'Sweet-tang chips for sandwiches and catering trays.',
                'body' => 'Chip cuts stay consistent so retailers get uniform packs without watery jars.',
                'image' => 'https://images.unsplash.com/photo-1589927986089-35812388d1f4?auto=format&fit=crop&w=1600&q=80',
            ],
            'fermented-kraut' => [
                'title' => 'Fermented Kraut Jars',
                'summary' => 'Slow-fermented kraut with lot-coded culture notes.',
                'body' => 'Kraut lots document fermentation days so flavor stays repeatable for wholesale buyers.',
                'image' => 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-label' => [
                'title' => 'Private Label Pack',
                'summary' => 'Co-packed jars with your brand and approved recipes.',
                'body' => 'Private-label runs reserve kettle time and print-ready labels on the job record.',
                'image' => 'https://images.unsplash.com/photo-1466637574441-749b8f19452f?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-cases' => [
                'title' => 'Wholesale Case Sales',
                'summary' => 'Case pricing for markets, delis, and distributors.',
                'body' => 'Wholesale orders include pallet notes and route dates so docks are not guessing.',
                'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1600&q=80',
            ],
            'tasting-kit' => [
                'title' => 'Buyer Tasting Kit',
                'summary' => 'Sampler jars for buyers evaluating new SKUs.',
                'body' => 'Kits ship with SKU cards so buyers can reorder the exact brine they tasted.',
                'image' => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
