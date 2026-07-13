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

class PublicController extends Controller
{
    public function home(FacebookFeedService $facebookFeedService)
    {
        return view('public.home', [
            'settings' => HomepageSetting::pluck('value', 'key'),
            'news' => News::where('is_published', true)->latest('published_at')->take(3)->get(),
            'announcements' => Announcement::where('is_published', true)->latest('published_at')->take(3)->get(),
            'tourismPlaces' => TourismPlace::where('is_featured', true)->orderBy('sort_order')->take(6)->get(),
            'officialLinks' => config('calca_pages.gobpe_sections'),
            'transparencyLinks' => TransparencyLink::where('is_active', true)->orderBy('sort_order')->take(6)->get(),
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
            'places' => TourismPlace::with('gallery')->orderBy('sort_order')->paginate(9),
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
        $documents = Document::with('category')
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->q.'%'))
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->type))
            ->when($request->filled('year'), fn ($query) => $query->where('year', $request->year))
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('public.documents.index', [
            'documents' => $documents,
            'categories' => DocumentCategory::orderBy('name')->get(),
            'types' => Document::query()->distinct()->pluck('type')->filter()->values(),
            'years' => Document::query()->distinct()->orderByDesc('year')->pluck('year'),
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

    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        ContactMessage::create($data);

        return back()->with('status', 'Su mensaje fue registrado correctamente.');
    }
}
