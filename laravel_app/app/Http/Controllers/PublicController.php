<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\ContactMessage;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\HomepageSetting;
use App\Models\News;
use App\Models\Office;
use App\Models\TourismPlace;
use App\Models\TransparencyLink;
use App\Services\FacebookFeedService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    public function home(FacebookFeedService $facebookFeedService)
    {
        $content = Cache::remember('public.home.content', now()->addMinutes(5), fn () => [
            'settings' => HomepageSetting::pluck('value', 'key'),
            'news' => News::where('is_published', true)->latest('published_at')->limit(3)->get(),
            'announcements' => Announcement::where('is_published', true)->latest('published_at')->limit(3)->get(),
            'tourismPlaces' => TourismPlace::where('is_featured', true)->orderBy('sort_order')->limit(6)->get(),
            'transparencyLinks' => TransparencyLink::where('is_active', true)->orderBy('sort_order')->limit(6)->get(),
        ]);

        return view('public.home', [
            ...$content,
            'officialLinks' => config('calca_pages.gobpe_sections'),
            'facebookPosts' => $facebookFeedService->latestPosts(3),
        ]);
    }

    public function municipality()
    {
        return $this->institution();
    }

    public function institution()
    {
        return view('public.institution', [
            'groups' => config('calca_pages.institution_groups'),
            'pages' => config('calca_pages.pages'),
        ]);
    }

    public function staticPage(string $staticPage)
    {
        $pages = config('calca_pages.pages');

        abort_unless(isset($pages[$staticPage]), 404);

        return view('public.static-page', [
            'slug' => $staticPage,
            'page' => $pages[$staticPage],
            'pages' => $pages,
        ]);
    }

    public function offices()
    {
        return view('public.offices.index', [
            'offices' => Office::orderBy('name')->paginate(9),
        ]);
    }

    public function office(Office $office)
    {
        return view('public.offices.show', compact('office'));
    }

    public function tourism()
    {
        return view('public.tourism.index', [
            'places' => TourismPlace::orderBy('sort_order')->paginate(9),
        ]);
    }

    public function tourismPlace(TourismPlace $place)
    {
        $place->load('gallery');

        return view('public.tourism.show', compact('place'));
    }

    public function news()
    {
        return view('public.news.index', [
            'news' => News::where('is_published', true)->latest('published_at')->paginate(9),
        ]);
    }

    public function newsShow(News $news)
    {
        abort_unless($news->is_published, 404);

        return view('public.news.show', compact('news'));
    }

    public function announcements()
    {
        return view('public.announcements.index', [
            'announcements' => Announcement::where('is_published', true)->latest('published_at')->paginate(10),
        ]);
    }

    public function announcementShow(Announcement $announcement)
    {
        abort_unless($announcement->is_published, 404);

        return view('public.announcements.show', compact('announcement'));
    }

    public function documents(Request $request)
    {
        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'string', 'max:120'],
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'category' => ['nullable', 'integer', 'exists:document_categories,id'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('documents.index')->withErrors($validator);
        }

        $filters = $validator->validated();

        $documents = Document::with('category')
            ->when(filled($filters['q'] ?? null), fn ($query) => $query->where('title', 'like', '%'.trim($filters['q']).'%'))
            ->when(filled($filters['type'] ?? null), fn ($query) => $query->where('type', $filters['type']))
            ->when(filled($filters['year'] ?? null), fn ($query) => $query->where('year', $filters['year']))
            ->when(filled($filters['category'] ?? null), fn ($query) => $query->where('document_category_id', $filters['category']))
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        $filterOptions = Cache::remember('public.documents.filters', now()->addHour(), fn () => [
            'categories' => DocumentCategory::orderBy('name')->get(),
            'types' => Document::query()->distinct()->orderBy('type')->pluck('type')->filter()->values(),
            'years' => Document::query()->distinct()->orderByDesc('year')->pluck('year'),
        ]);

        return view('public.documents.index', [
            'documents' => $documents,
            ...$filterOptions,
        ]);
    }

    public function transparency()
    {
        return view('public.transparency', [
            'links' => TransparencyLink::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function services()
    {
        return view('public.services', [
            'officialLinks' => config('calca_pages.gobpe_sections'),
        ]);
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function privacy()
    {
        return view('public.privacy');
    }

    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'phone' => ['nullable', 'regex:/^[0-9+() .-]{6,30}$/', 'max:30'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:3000'],
            'privacy_accepted' => ['accepted'],
            'website' => ['nullable', 'prohibited'],
        ]);

        ContactMessage::create([
            'name' => Str::squish(strip_tags($data['name'])),
            'email' => mb_strtolower(trim($data['email'])),
            'phone' => filled($data['phone'] ?? null) ? trim($data['phone']) : null,
            'subject' => Str::squish(strip_tags($data['subject'])),
            'message' => trim(strip_tags($data['message'])),
            'privacy_accepted_at' => now(),
        ]);

        return back()->with('status', 'Su mensaje fue registrado correctamente.');
    }

    public function sitemap(): Response
    {
        $urls = Cache::remember('public.sitemap.urls', now()->addHour(), function () {
            $staticRoutes = [
                ['route' => 'home', 'changefreq' => 'daily', 'priority' => '1.0'],
                ['route' => 'institution', 'changefreq' => 'monthly', 'priority' => '0.8'],
                ['route' => 'offices.index', 'changefreq' => 'weekly', 'priority' => '0.8'],
                ['route' => 'tourism.index', 'changefreq' => 'weekly', 'priority' => '0.8'],
                ['route' => 'news.index', 'changefreq' => 'daily', 'priority' => '0.8'],
                ['route' => 'announcements.index', 'changefreq' => 'daily', 'priority' => '0.8'],
                ['route' => 'documents.index', 'changefreq' => 'weekly', 'priority' => '0.7'],
                ['route' => 'transparency', 'changefreq' => 'weekly', 'priority' => '0.7'],
                ['route' => 'services', 'changefreq' => 'monthly', 'priority' => '0.7'],
                ['route' => 'contact', 'changefreq' => 'yearly', 'priority' => '0.5'],
                ['route' => 'privacy', 'changefreq' => 'yearly', 'priority' => '0.3'],
            ];

            $urls = collect($staticRoutes)->map(fn (array $item) => [
                'loc' => route($item['route']),
                'lastmod' => null,
                'changefreq' => $item['changefreq'],
                'priority' => $item['priority'],
            ]);

            collect(config('calca_pages.pages'))
                ->filter(fn (array $page) => empty($page['url']))
                ->each(fn (array $page, string $slug) => $urls->push([
                    'loc' => route('static.page', ['staticPage' => $slug]),
                    'lastmod' => null,
                    'changefreq' => 'monthly',
                    'priority' => '0.5',
                ]));

            Office::query()->select(['slug', 'updated_at'])->each(fn (Office $office) => $urls->push($this->modelSitemapEntry('offices.show', $office, 'monthly', '0.6')));
            TourismPlace::query()->select(['slug', 'updated_at'])->each(fn (TourismPlace $place) => $urls->push($this->modelSitemapEntry('tourism.show', $place, 'monthly', '0.7')));
            News::query()->where('is_published', true)->select(['slug', 'updated_at'])->each(fn (News $news) => $urls->push($this->modelSitemapEntry('news.show', $news, 'weekly', '0.7')));
            Announcement::query()->where('is_published', true)->select(['slug', 'updated_at'])->each(fn (Announcement $announcement) => $urls->push($this->modelSitemapEntry('announcements.show', $announcement, 'weekly', '0.7')));

            return $urls->values()->all();
        });

        return response()
            ->view('public.sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /login',
            'Sitemap: '.route('sitemap'),
            '',
        ]);

        return response($content, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    private function modelSitemapEntry(string $routeName, $model, string $changefreq, string $priority): array
    {
        return [
            'loc' => route($routeName, $model),
            'lastmod' => $model->updated_at?->toAtomString(),
            'changefreq' => $changefreq,
            'priority' => $priority,
        ];
    }
}
