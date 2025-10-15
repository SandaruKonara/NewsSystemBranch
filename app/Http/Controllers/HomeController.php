<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\NewspaperData;
use App\Models\Radiochanneldata;
use App\Models\SocialMediaData;
use App\Models\TelechannelData;
use App\Models\TeleVideo;
use App\Models\WebData;
use App\Models\WebVideo;
use App\Models\video;
use illuminate\View\View;
use App\Models\Dashboard;

class HomeController extends Controller
{
    public function index()
{
    if (Auth::user()->usertype == 'user') {
        return view('dashboard');
    } else {
        return redirect()->route('admin.show');
    }
}
    public function show(){
         // Querying the counts from the database
        $newspaperNewsCount = NewspaperData::count();
        $socialMedia= SocialMediaData::count() + video::count();
        $socialMediaNewsCount =   $socialMedia ;
        $tvChannelNews = TelechannelData::count() + TeleVideo::count();
        $tvChannelNewsCount = $tvChannelNews;
        $radioChannelNewsCount = Radiochanneldata::count();
        $website= WebData::count() + WebVideo::count();
        $websiteNewsCount = $website;
        $usercount = User::where('usertype', 'user')->count();

        // Pass the counts to the view
        return view('admin.dashboards', compact(
            'newspaperNewsCount',
            'socialMediaNewsCount',
            'tvChannelNewsCount',
            'radioChannelNewsCount',
            'websiteNewsCount',
            'usercount'
        ));
    }
}
