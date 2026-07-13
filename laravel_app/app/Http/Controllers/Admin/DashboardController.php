<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\ContactMessage;
use App\Models\Document;
use App\Models\News;
use App\Models\Office;
use App\Models\Service;
use App\Models\TourismPlace;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'counts' => [
                'Noticias' => News::count(),
                'Comunicados' => Announcement::count(),
                'Documentos' => Document::count(),
                'Atractivos' => TourismPlace::count(),
                'Gerencias' => Office::count(),
                'Servicios' => Service::count(),
                'Mensajes' => ContactMessage::count(),
            ],
        ]);
    }
}
