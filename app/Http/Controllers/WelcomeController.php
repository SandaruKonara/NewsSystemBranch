<?php

namespace App\Http\Controllers;

use App\Models\NewspaperData;
use App\Models\SocialMediaData;
use App\Models\TelechannelData;
use App\Models\Webdata;
use App\Models\WebVideo;
use App\Models\Video;
use App\Models\TeleVideo;

use App\Models\Event;
use App\Models\Article;

class WelcomeController extends Controller
{
    public function index()
    {
        $latestNews = NewspaperData::latest()->take(3)->get();
        $latestSocial = SocialMediaData::latest()->take(3)->get();
        $latestEvents = TelechannelData::latest()->take(3)->get();
        $latestArticles = Webdata::latest()->take(3)->get();
        $webvideo = WebVideo::latest()->take(2)->get();
        $socialvideo = Video::latest()->take(2)->get();
        $televideo = TeleVideo::latest()->take(2)->get();

        return view('welcome', compact('latestNews', 'latestSocial', 'latestEvents', 'latestArticles','webvideo','televideo','socialvideo'));
    }
}
