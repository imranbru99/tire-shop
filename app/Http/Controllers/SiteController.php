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

        return back()->with('success', 'Thanks! Treadforge will follow up within one business day.');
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
            'tire-sale-mount' => [
                'title' => 'Tire Sale & Mount',
                'summary' => 'Fitment-checked tires with mount and balance.',
                'body' => 'Treadforge pulls exact size SKUs, mounts to torque, and logs TPMS status.',
                'image' => 'https://images.unsplash.com/photo-1558618047-f4b511bdf0e6?auto=format&fit=crop&w=1600&q=80',
            ],
            'wheel-balancing' => [
                'title' => 'Wheel Balancing',
                'summary' => 'Road-force or standard balance with weight notes.',
                'body' => 'Balance tickets record weight positions for future service.',
                'image' => 'https://images.unsplash.com/photo-1578844251758-2f71daec7b73?auto=format&fit=crop&w=1600&q=80',
            ],
            'alignment-service' => [
                'title' => 'Alignment Service',
                'summary' => 'Four-wheel alignments with before/after printouts.',
                'body' => 'Alignment jobs attach printouts to the vehicle record.',
                'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1600&q=80',
            ],
            'seasonal-tire-swap' => [
                'title' => 'Seasonal Tire Swap',
                'summary' => 'Winter/summer set swaps with labeled storage notes.',
                'body' => 'Swap appointments inventory storage tags and reinstall torque.',
                'image' => 'https://images.unsplash.com/photo-1511919884226-fd3cad34687c?auto=format&fit=crop&w=1600&q=80',
            ],
            'tpms-sensor-service' => [
                'title' => 'TPMS Sensor Service',
                'summary' => 'Sensor replace, program, and reset packages.',
                'body' => 'TPMS jobs log sensor IDs and battery age on the RO.',
                'image' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1600&q=80',
            ],
            'fleet-tire-program' => [
                'title' => 'Fleet Tire Program',
                'summary' => 'Multi-unit mounts with size standards per vehicle class.',
                'body' => 'Fleet programs schedule rotations and replacements by unit number.',
                'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
