<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class DynamicPageController extends Controller
{
    public function showDynamicPage($slug)
{
    $page = Page::active()->where('slug', $slug)->firstOrFail();
    return view('website.dynamic-page', compact('page'));
}

}
