<?php

namespace App\Http\Controllers;

use App\Models\NewspaperData;
use App\Models\Radiochanneldata;
use App\Models\SocialMediaData;
use App\Models\TelechannelData;
use App\Models\TeleVideo;
use App\Models\WebData;
use App\Models\WebVideo;
use App\Models\video;
use App\Models\User;
use Illuminate\Http\Request;
use illuminate\View\View;
use App\Models\Dashboard;
class DashboardController extends Controller
{
    public function index()
    {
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
