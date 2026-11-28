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

        return back()->with('success', 'Thanks! Alignora will follow up within one business day.');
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
            'orthodontic-consult' => [
                'title' => 'Orthodontic Consult',
                'summary' => 'Records review, goal mapping, and treatment pathway options.',
                'body' => 'Alignora explains aligner vs braces trade-offs with timeline honesty before deposits.',
                'image' => 'https://images.unsplash.com/photo-1609840114035-3c981b782dfe?auto=format&fit=crop&w=1600&q=80',
            ],
            'clear-aligner-therapy' => [
                'title' => 'Clear Aligner Therapy',
                'summary' => 'Digital plans, tray delivery, and compliance check-ins.',
                'body' => 'Aligner cases include photo cadence so mid-course refinements are intentional.',
                'image' => 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80',
            ],
            'traditional-braces' => [
                'title' => 'Traditional Braces',
                'summary' => 'Bracket placement, wire changes, and hygiene coaching during treatment.',
                'body' => 'Braces visits track wire sizes and oral-hygiene notes on the case record.',
                'image' => 'https://images.unsplash.com/photo-1598256989800-fe5f95da9787?auto=format&fit=crop&w=1600&q=80',
            ],
            'retention-program' => [
                'title' => 'Retention Program',
                'summary' => 'Essix or Hawley retainers with wear schedules and replacement plans.',
                'body' => 'Retention starts the day braces come off — we schedule it, not hope for it.',
                'image' => 'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=1600&q=80',
            ],
            'habit-appliance' => [
                'title' => 'Habit Appliance',
                'summary' => 'Thumb or tongue habit appliances with progress check intervals.',
                'body' => 'Habit appliances include coaching so kids understand the why, not just the wire.',
                'image' => 'https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=1600&q=80',
            ],
            'emergency-wire-visit' => [
                'title' => 'Emergency Wire Visit',
                'summary' => 'Same-week relief for poking wires and loose brackets.',
                'body' => 'Emergency visits stabilize discomfort and rebook the regular adjustment.',
                'image' => 'https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
