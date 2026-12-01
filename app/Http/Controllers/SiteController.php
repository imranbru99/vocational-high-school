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

        return back()->with('success', 'Thanks! Tradehaven will follow up within one business day.');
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
            'shop-tour' => [
                'title' => 'Shop Tour',
                'summary' => 'Walk-through of welding, culinary, and health labs.',
                'body' => 'Tradehaven tours pair instructor demos with trade pathway worksheets and safety overview videos.',
                'image' => 'https://images.unsplash.com/photo-1504914039237-892dcc534a7d?auto=format&fit=crop&w=1600&q=80',
            ],
            'trade-pathways' => [
                'title' => 'Trade Pathways',
                'summary' => 'Welding, culinary arts, automotive, and health sciences.',
                'body' => 'Pathway plans store competency rubrics and shop hour targets on the student ERP.',
                'image' => 'https://images.unsplash.com/photo-1581092162383-8987c1d20f2c?auto=format&fit=crop&w=1600&q=80',
            ],
            'shop-safety-cert' => [
                'title' => 'Shop Safety Certification',
                'summary' => 'OSHA-style modules with drill logs.',
                'body' => 'Safety desks track PPE issuance, incident forms, and cert renewals on one profile.',
                'image' => 'https://images.unsplash.com/photo-1504306190776-6a8b3a94e222?auto=format&fit=crop&w=1600&q=80',
            ],
            'apprenticeship-intake' => [
                'title' => 'Apprenticeship Intake',
                'summary' => 'Employer matching and contract starters.',
                'body' => 'Intake queues log apprentice IDs, mentor contacts, and hour banks online.',
                'image' => 'https://images.unsplash.com/photo-1621906340657-45994215f451?auto=format&fit=crop&w=1600&q=80',
            ],
            'job-placement' => [
                'title' => 'Job Placement Coaching',
                'summary' => 'Resume, interview, and co-op scheduling.',
                'body' => 'Coaching notes attach to placement records with employer follow-up dates.',
                'image' => 'https://images.unsplash.com/photo-1581091226037-6dc5bc6095e8?auto=format&fit=crop&w=1600&q=80',
            ],
            'industry-showcase' => [
                'title' => 'Industry Showcase',
                'summary' => 'Employer booths, tool demos, and hiring fairs.',
                'body' => 'Showcases sell family passes, track employer slots, and post parking maps.',
                'image' => 'https://images.unsplash.com/photo-1531482617180-e2c3d7e6571c?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
