<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\BlogCategory;
use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\Partner;
use App\Models\PracticeArea;
use App\Models\Slider;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Services\ContactMessageService;

class DashboardController extends Controller
{
    public function __construct(
        protected ContactMessageService $contactMessageService
    ) {}

    public function index()
    {
        $stats = [
            'sliders_count' => Slider::count(),
            'practice_areas_count' => PracticeArea::count(),
            'articles_count' => Article::count(),
            'blog_categories_count' => BlogCategory::count(),
            'team_members_count' => TeamMember::count(),
            'pages_count' => Page::count(),
            'testimonials_count' => Testimonial::count(),
            'partners_count' => Partner::count(),
            'unread_messages_count' => ContactMessage::where('status', 'unread')->count(),
            'total_messages_count' => ContactMessage::count(),
        ];

        $recentMessages = ContactMessage::with('practiceArea')->latest()->take(5)->get();
        $recentArticles = Article::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentMessages', 'recentArticles'));
    }
}
