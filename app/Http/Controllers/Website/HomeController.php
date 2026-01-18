<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Services\Website\Home\IHomeService;

class HomeController extends Controller
{
    protected $homeService;
    public function __construct(IHomeService $home_service)
    {
        $this->homeService = $home_service;
    }
    public function index()
    {
        $sliders            = $this->homeService->getSliders();
        $someCategories     = $this->homeService->getCategories(6);
        $someBrands         = $this->homeService->getBrands(6);
        $homePageProducts   = $this->homeService->getHomePageProducts(12);

        return view('website.index',[
            'sliders'           => $sliders,
            'someCategories'    => $someCategories,
            'someBrands'        => $someBrands,
            'homePageProducts'  => $homePageProducts,
        ]);
    }


    public function showShopPage()
    {
        return view('website.shop');
    }

}
