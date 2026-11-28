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

        return back()->with('success', 'Thanks! Lockwick will follow up within one business day.');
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
            'room-booking' => [
                'title' => 'Room Booking',
                'summary' => 'Timed slots for themed rooms with difficulty notes.',
                'body' => 'Lockwick books intervals that include reset buffers so Portland teams start on time.',
                'image' => 'https://images.unsplash.com/photo-1605806616949-1e87b487fc2f?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-buyout' => [
                'title' => 'Private Buyout',
                'summary' => 'Whole-room holds for birthdays and proposals.',
                'body' => 'Private buys lock the slot and keep guest lists on the same record.',
                'image' => 'https://images.unsplash.com/photo-1516321497487-e288fb19713f?auto=format&fit=crop&w=1600&q=80',
            ],
            'team-building-package' => [
                'title' => 'Team Building Package',
                'summary' => 'Corporate debriefs with facilitator notes.',
                'body' => 'Team packages include post-game debriefs and invoiceable headcounts.',
                'image' => 'https://images.unsplash.com/photo-1560421683-6856ea585c78?auto=format&fit=crop&w=1600&q=80',
            ],
            'gift-voucher' => [
                'title' => 'Gift Voucher',
                'summary' => 'Redeemable codes with expiry on the guest file.',
                'body' => 'Vouchers track redemptions so front desk does not argue over validity.',
                'image' => 'https://images.unsplash.com/photo-1509228468518-180dd4864904?auto=format&fit=crop&w=1600&q=80',
            ],
            'game-master-hour' => [
                'title' => 'Game Master Hour',
                'summary' => 'Extra GM coverage for complex multi-room events.',
                'body' => 'GM hours document hint policy for private and corporate runs.',
                'image' => 'https://images.unsplash.com/photo-1456513087800-3d6a7d0a9d0a?auto=format&fit=crop&w=1600&q=80',
            ],
            'prop-reset-kit' => [
                'title' => 'Prop Reset Kit',
                'summary' => 'Consumable props staged between slots.',
                'body' => 'Reset kits keep magnets, paper, and batteries stocked against the schedule.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
