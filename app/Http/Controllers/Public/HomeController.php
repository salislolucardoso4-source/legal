<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\AboutSectionService;
use App\Services\ArticleService;
use App\Services\PartnerService;
use App\Services\PracticeAreaService;
use App\Services\SliderService;
use App\Services\TeamMemberService;
use App\Services\TestimonialService;

class HomeController extends Controller
{
    public function __construct(
        protected SliderService $sliderService,
        protected AboutSectionService $aboutSectionService,
        protected PracticeAreaService $practiceAreaService,
        protected TeamMemberService $teamMemberService,
        protected ArticleService $articleService,
        protected TestimonialService $testimonialService,
        protected PartnerService $partnerService
    ) {}

    public function index()
    {
        $sliders = $this->sliderService->getActiveSliders();
        $aboutSection = $this->aboutSectionService->getActiveAbout();
        $practiceAreas = $this->practiceAreaService->getFeatured();
        $allPracticeAreas = $this->practiceAreaService->getActive();
        $teamMembers = $this->teamMemberService->getActive();
        $latestArticles = $this->articleService->getLatest(3);
        $testimonials = $this->testimonialService->getActiveTestimonials();
        $partners = $this->partnerService->getActivePartners();

        return view('public.home', compact('sliders', 'aboutSection', 'practiceAreas', 'allPracticeAreas', 'teamMembers', 'latestArticles', 'testimonials', 'partners'));
    }
}
