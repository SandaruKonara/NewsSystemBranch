<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\NewspaperController;
use App\Http\Controllers\RadiochannelController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\TelechannelsController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ImageToTextController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ClassificationController;
use App\Http\Controllers\KeywordController;

use App\Models\NewspaperData;
use App\Models\SocialMediaData;

use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

route::get('/home',[HomeController::class,'index']);

// use App\Http\Controllers\DashboardController;

Route::get('/admin/dashboards', [HomeController::class, 'show'])->name('admin.show');



Route::resource('/categories',CategoryController::class);
Route::resource('/classifications',ClassificationController::class);
Route::resource('/keywords',KeywordController::class);


Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);



Route::resource('media/newspapers',NewspaperController::class);
Route::resource('media/telechannels',TelechannelsController::class);
Route::delete('/media/telechannels/{id}', [CategoryController::class, 'destroy']);
Route::resource('media/radiochannels',RadiochannelController::class);
Route::resource('media/websites',WebsiteController::class);
Route::resource('media/socialmedias',SocialController::class);

//image to text routs
Route::get('/conversion/image-to-text', [ImageToTextController::class, 'index'])->name('conversion.image.to.text');
Route::post('/conversion/image-to-text', [ImageToTextController::class, 'convertImageToText']);
Route::get('/conversion/{id}', [ImageToTextController::class, 'show'])->name('conversion.show');

use App\Http\Controllers\RedirectController;
Route::post('/go', [RedirectController::class, 'goToPage']);

use App\Http\Controllers\NewsController;
Route::get('/news/create', [NewsController::class, 'create'])->name('news.create');
Route::post('/news/store', [NewsController::class, 'store'])->name('news.store');
Route::get('/news/show', [NewsController::class, 'show'])->name('news.show');
Route::post('/save-screenshot', [NewsController::class, 'saveScreenshot']);

use App\Http\Controllers\OCRController;
Route::get('/newss/upload', [OCRController::class, 'upload'])->name('newss.upload');
Route::post('/scan-image', [OCRController::class, 'scanImage']); // Process image
Route::post('/newss', [OCRController::class, 'store'])->name('newss.store');
Route::get('/newss/shows', [OCRController::class, 'shows'])->name('newss.shows');
// Route::get('/newss/print', [ReportController::class, 'printAllNews']);
Route::get('/newss/search', [OCRController::class, 'search'])->name('newss.search');
Route::get('/newss/filter', [OCRController::class, 'filter'])->name('newss.filter');
Route::post('/newss/print-selected', [OCRController::class, 'printSelected'])->name('newss.print.selected');

// Add to cart 
Route::post('/news/cart/add', [OCRController::class, 'addToCart'])->name('newss.cart.add');
//  View cart 
Route::get('/news/cart/view', [OCRController::class, 'viewCart'])->name('newss.cart.view');
// Clear cart 
Route::post('/news/cart/clear', [OCRController::class, 'clearCart'])->name('newss.cart.clear');
//  Print selected 
Route::post('/news/print-selected', [OCRController::class, 'printSelected'])->name('newss.print.selected');
Route::post('/news/cart/remove-selected', [OCRController::class, 'removeSelected'])->name('newss.remove.selected');


use App\Http\Controllers\WebDataController;
Route::get('/websites/webupload', [WebDataController::class, 'webupload'])->name('websites.webupload');
Route::post('/scan-image', [WebDataController::class, 'scanImage']); // Process image
Route::post('/websites', [WebDataController::class, 'webstore'])->name('websites.webstore');
Route::get('/websites/webshows', [WebDataController::class, 'webshows'])->name('websites.webshows');
Route::get('/websites/filter', [WebDataController::class, 'filter'])->name('websites.filter');

Route::post('/websites/cart/add', [WebDataController::class, 'addToCart'])->name('websites.cart.add');
//  View cart 
Route::get('/websites/cart/view', [WebDataController::class, 'viewCart'])->name('websites.cart.view');
// Clear cart 
Route::post('/websites/cart/clear', [WebDataController::class, 'clearCart'])->name('websites.cart.clear');
//  Print selected 
Route::post('/websites/print_selected', [WebDataController::class, 'printSelected'])->name('websites.print.selected');
Route::post('/websites/cart/remove-selected', [WebDataController::class, 'removeSelected'])->name('websites.remove.selected');

use App\Http\Controllers\SocialMediadataController;
Route::get('/socialmedia/upload', [SocialMediadataController::class, 'supload'])->name('socialmedia.upload');
Route::post('/scan-image', [SocialMediadataController::class, 'scanImage']); // Process image
Route::post('/socialmedia', [SocialMediadataController::class, 'sstore'])->name('socialmedia.sstore');
Route::get('/socialmedia/shows', [SocialMediadataController::class, 'sshows'])->name('socialmedia.shows');

Route::get('/socialmedia/filter', [SocialMediadataController::class, 'filter'])->name('socialmedia.filter');

Route::put('/socialmedia/{id}', [SocialMediadataController::class, 'update'])->name('socialmedia.update');
Route::delete('/socialmedia/{id}', [SocialMediadataController::class, 'destroy'])->name('socialmedia.destroy');


Route::post('/socialmedia/print-selected', [SocialMediadataController::class, 'printSelected'])->name('socialmedia.print.selected');
// Add to cart 
Route::post('/socialmedia/cart/add', [SocialMediadataController::class, 'addToCart'])->name('socialmedia.cart.add');
//  View cart 
Route::get('/socialmedia/cart/view', [SocialMediadataController::class, 'viewCart'])->name('socialmedia.cart.view');
// Clear cart 
Route::post('/socialmedia/cart/clear', [SocialMediadataController::class, 'clearCart'])->name('socialmedia.cart.clear');
//  Print selected 
Route::post('/socialmedia/print-selected', [SocialMediadataController::class, 'printSelected'])->name('socialmedia.print.selected');
Route::post('/socialmedia/cart/remove-selected', [SocialMediadataController::class, 'removeSelected'])->name('socialmedia.remove.selected');



use App\Http\Controllers\VideoController;
Route::get('/socialmedia/videos/vupload', [VideoController::class, 'create'])->name('socialmedia.videos.vupload');
Route::get('socialmedia/videos/vshow', [VideoController::class, 'vshow'])->name('socialmedia.videos.vshow');
Route::post('/socialmedia/videos', [VideoController::class, 'vstore'])->name('socialmedia.videos.vstore');

Route::put('/socialmedia/videos/{id}', [VideoController::class, 'update'])->name('socialmedia.videos.update');
Route::delete('/socialmedia/videos/{id}', [VideoController::class, 'destroy'])->name('socialmedia.videos.destroy');

Route::get('/socialmedia/videos/filter', [VideoController::class, 'filter'])->name('socialmedia.videos.filter');

Route::post('/socialmedia/videos/print-selected', [VideoController::class, 'printSelected'])->name('socialmedia.videos.print.selected');
// Add to cart 
Route::post('/socialmedia/videos/cart/add', [VideoController::class, 'addToCart'])->name('socialmedia.videos.cart.add');
//  View cart 
Route::get('/socialmedia/videos/cart/view', [VideoController::class, 'viewCart'])->name('socialmedia.videos.cart.view');
// Clear cart 
Route::post('/socialmedia/videos/cart/clear', [VideoController::class, 'clearCart'])->name('socialmedia.videos.cart.clear');
//  Print selected 
Route::post('/socialmedia/videos/print-selected', [VideoController::class, 'printSelected'])->name('socialmedia.videos.print.selected');
Route::post('/socialmedia/videos/cart/remove-selected', [VideoController::class, 'removeSelected'])->name('socialmedia.videos.remove.selected');

// Short Video Routes
use App\Http\Controllers\ShortVideoController;
Route::get('/socialmedia/shortvideos/vupload', [ShortVideoController::class, 'create'])->name('socialmedia.shortvideos.vupload');
Route::get('socialmedia/shortvideos/vshow', [ShortVideoController::class, 'vshow'])->name('socialmedia.shortvideos.vshow');
Route::post('/socialmedia/shortvideos', [ShortVideoController::class, 'vstore'])->name('socialmedia.shortvideos.vstore');

Route::put('/socialmedia/shortvideos/{id}', [ShortVideoController::class, 'update'])->name('socialmedia.shortvideos.update');
Route::delete('/socialmedia/shortvideos/{id}', [ShortVideoController::class, 'destroy'])->name('socialmedia.shortvideos.destroy');

Route::get('/socialmedia/shortvideos/filter', [ShortVideoController::class, 'filter'])->name('socialmedia.shortvideos.filter');

Route::post('/socialmedia/shortvideos/print-selected', [ShortVideoController::class, 'printSelected'])->name('socialmedia.shortvideos.print.selected');
// Add to cart 
Route::post('/socialmedia/shortvideos/cart/add', [ShortVideoController::class, 'addToCart'])->name('socialmedia.shortvideos.cart.add');
//  View cart 
Route::get('/socialmedia/shortvideos/cart/view', [ShortVideoController::class, 'viewCart'])->name('socialmedia.shortvideos.cart.view');
// Clear cart 
Route::post('/socialmedia/shortvideos/cart/clear', [ShortVideoController::class, 'clearCart'])->name('socialmedia.shortvideos.cart.clear');
//  Print selected 
Route::post('/socialmedia/shortvideos/print-selected', [ShortVideoController::class, 'printSelected'])->name('socialmedia.shortvideos.print.selected');
Route::post('/socialmedia/shortvideos/cart/remove-selected', [ShortVideoController::class, 'removeSelected'])->name('socialmedia.shortvideos.remove.selected');




use App\Http\Controllers\RadiochannelDataController;
Route::get('/radiochannel/upload', [RadiochanneldataController::class, 'create'])->name('radiochannel.upload');
Route::get('radiochannel/show', [RadiochannelDataController::class, 'rshow'])->name('radiochannel.rshow');
Route::post('/radiochannel', [RadiochannelDataController::class, 'rstore'])->name('radiochannel.rstore');

Route::get('/radiochannel/filter', [RadiochannelDataController::class, 'filter'])->name('radiochannel.filter');

Route::post('/radiochannel/cart/add', [RadiochannelDataController::class, 'addToCart'])->name('radiochannel.cart.add');
//  View cart 
Route::get('/radiochannel/cart/view', [RadiochannelDataController::class, 'viewCart'])->name('radiochannel.cart.view');
// Clear cart 
Route::post('/radiochannel/cart/clear', [RadiochannelDataController::class, 'clearCart'])->name('radiochannel.cart.clear');
//  Print selected 
Route::post('/radiochannel/print_selected', [RadiochannelDataController::class, 'printSelected'])->name('radiochannel.print.selected');
Route::post('/radiochannel/cart/remove-selected', [RadiochannelDataController::class, 'removeSelected'])->name('radiochannel.remove.selected');


use App\Http\Controllers\TelechannelsDataController;
Route::get('/telechannels/upload', [TelechannelsDataController::class, 'upload'])->name('telechannels.upload');
Route::post('/scan-image', [TelechannelsDataController::class, 'scanImage']); // Process image
Route::post('/telechannels', [TelechannelsDataController::class, 'store'])->name('telechannels.store');
Route::get('/telechannels/shows', [TelechannelsDataController::class, 'shows'])->name('telechannels.shows');
// Route::get('/telechannels/print', [ReportController::class, 'printeleNews']);
//Route::get('/telechannels/ssearch', [TelechannelsDataController::class, 'ssearch'])->name('telechannels.ssearch');
Route::get('/telechannels/filter', [TelechannelsDataController::class, 'filter'])->name('telechannels.filter');

Route::post('/telechannels/print-selected', [TelechannelsDataController::class, 'printSelected'])->name('telechannels.print.selected');
// Add to cart 
Route::post('/telechannels/cart/add', [TelechannelsDataController::class, 'addToCart'])->name('telechannels.cart.add');
//  View cart 
Route::get('/telechannels/cart/view', [TelechannelsDataController::class, 'viewCart'])->name('telechannels.cart.view');
// Clear cart 
Route::post('/telechannels/cart/clear', [TelechannelsDataController::class, 'clearCart'])->name('telechannels.cart.clear');
//  Print selected 
Route::post('/telechannels/print-selected', [TelechannelsDataController::class, 'printSelected'])->name('telechannels.print.selected');
Route::post('/telechannels/cart/remove-selected', [TelechannelsDataController::class, 'removeSelected'])->name('telechannels.remove.selected');


use App\Http\Controllers\WebVideoDataController;
Route::get('/websites/videos/vupload', [WebVideoDataController::class, 'create'])->name('websites.videos.vupload');
Route::get('websites/videos/vshow', [WebVideoDataController::class, 'vshow'])->name('websites.videos.vshow');
Route::post('/websites/videos', [WebVideoDataController::class, 'vstore'])->name('websites.videos.vstore');
Route::get('/websites/videos/filter', [WebVideoDataController::class, 'filter'])->name('websites.videos.filter');

Route::post('/websites/videos/cart/add', [WebVideoDataController::class, 'addToCart'])->name('websites.videos.cart.add');
//  View cart 
Route::get('/websites/videos/cart/view', [WebVideoDataController::class, 'viewCart'])->name('websites.videos.cart.view');
// Clear cart 
Route::post('/websites/videos/cart/clear', [WebVideoDataController::class, 'clearCart'])->name('websites.videos.cart.clear');
//  Print selected 
Route::post('/websites/videos/print_selected', [WebVideoDataController::class, 'printSelected'])->name('websites.videos.print.selected');
Route::post('/websites/videos/cart/remove-selected', [WebVideoDataController::class, 'removeSelected'])->name('websites.videos.remove.selected');

use App\Http\Controllers\TeleVideoDataController;
Route::get('/telechannels/videos/vupload', [TeleVideoDataController::class, 'create'])->name('telechannels.videos.vupload');
Route::get('telechannels/videos/vshow', [TeleVideoDataController::class, 'vshow'])->name('telechannels.videos.vshow');
Route::post('/telechannels/videos', [TeleVideoDataController::class, 'vstore'])->name('telechannels.videos.vstore');
// Route::get('/telechannels/videos/vsearch', [TeleVideoDataController::class, 'vsearch'])->name('telechannels.videos.vsearch');
// Route::get('/telechannels/videos/svprint', [ReportController::class, 'printtelevideoNews']);
// Route::get('/telechannels/videos/filter', [TeleVideoDataController::class, 'filter'])->name('telechannels.videos.filter');

Route::get('/telechannels/videos/filter', [TeleVideoDataController::class, 'filter'])->name('telechannels.videos.filter');

Route::post('/telechannels/videos/print-selected', [TeleVideoDataController::class, 'printSelected'])->name('telechannels.videos.print.selected');
// Add to cart 
Route::post('/telechannels/videos/cart/add', [TeleVideoDataController::class, 'addToCart'])->name('telechannels.videos.cart.add');
//  View cart 
Route::get('/telechannels/videos/cart/view', [TeleVideoDataController::class, 'viewCart'])->name('telechannels.videos.cart.view');
// Clear cart 
Route::post('/telechannels/videos/cart/clear', [TeleVideoDataController::class, 'clearCart'])->name('telechannels.videos.cart.clear');
//  Print selected 
Route::post('/telechannels/videos/print-selected', [TeleVideoDataController::class, 'printSelected'])->name('telechannels.videos.print.selected');
Route::post('/telechannels/videos/cart/remove-selected', [TeleVideoDataController::class, 'removeSelected'])->name('telechannels.videos.remove.selected');


use App\Http\Controllers\UserController;
Route::resource('users', UserController::class);
Route::post('/users', [UserController::class, 'store'])->name('users.store');


use App\Http\Controllers\FeedbackController;
Route::post('/feedback', [FeedbackController::class, 'store'])->middleware('auth')->name('feedback.store');
Route::get('/admin/viewfeedback', [FeedbackController::class, 'index'])->name('admin.index');


use App\Http\Controllers\WelcomeController;

Route::get('/', [WelcomeController::class, 'index']);


Route::get('/upload-limits', function () {
    return [
        'upload_max_filesize' => ini_get('upload_max_filesize'),
        'post_max_size' => ini_get('post_max_size'),
        'memory_limit' => ini_get('memory_limit'),
        'max_execution_time' => ini_get('max_execution_time'),
    ];
});


Route::get('/phpinfo', function () {
    phpinfo();
});

