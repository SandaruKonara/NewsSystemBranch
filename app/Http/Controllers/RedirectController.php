<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RedirectController extends Controller
{
    public function goToPage(Request $request)
    {
        $url = $request->input('url');

        if (!$url) {
            return back()->with('error', 'Please enter a valid URL.');
        }

        return redirect()->away($url);
    }
}