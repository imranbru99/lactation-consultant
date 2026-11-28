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

        return back()->with('success', 'Thanks! Nourishline will follow up within one business day.');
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
            'prenatal-consult' => [
                'title' => 'Prenatal Consult',
                'summary' => 'Prenatal feeding plans covering latch basics and early red flags.',
                'body' => 'Nourishline helps expectant parents prepare for the first week with realistic feeding goals.',
                'image' => 'https://images.unsplash.com/photo-1555252333-9f8e92e65df9?auto=format&fit=crop&w=1600&q=80',
            ],
            'home-ibclc-visit' => [
                'title' => 'Home IBCLC Visit',
                'summary' => 'In-home latch assessment with care notes and follow-up timing.',
                'body' => 'Home visits include positioning help and written plans so overnight feeds feel less chaotic.',
                'image' => 'https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=1600&q=80',
            ],
            'weighted-feed-visit' => [
                'title' => 'Weighted Feed Visit',
                'summary' => 'Pre/post weighted feeds with transfer documentation.',
                'body' => 'We record transfer numbers on the visit so pediatric follow-ups have clear data.',
                'image' => 'https://images.unsplash.com/photo-1492725764893-90b379c2b6e7?auto=format&fit=crop&w=1600&q=80',
            ],
            'pump-plan-consult' => [
                'title' => 'Pump Plan Consult',
                'summary' => 'Return-to-work and exclusive pumping schedules with flange fit notes.',
                'body' => 'Pump plans balance output goals with sustainable session timing.',
                'image' => 'https://images.unsplash.com/photo-1566004100631-35d015d6a491?auto=format&fit=crop&w=1600&q=80',
            ],
            'tongue-tie-referral-coord' => [
                'title' => 'Tongue-Tie Referral Coord',
                'summary' => 'Coordination notes for evaluation referrals and post-release feeding plans.',
                'body' => 'We document feeding observations to share with evaluating providers.',
                'image' => 'https://images.unsplash.com/photo-1544126592-80774272354e?auto=format&fit=crop&w=1600&q=80',
            ],
            'telehealth-follow-up' => [
                'title' => 'Telehealth Follow-Up',
                'summary' => 'Virtual check-ins for plan adjustments after the first visit.',
                'body' => 'Telehealth keeps momentum when a full home visit is not needed.',
                'image' => 'https://images.unsplash.com/photo-1476703993599-003809670a39?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
