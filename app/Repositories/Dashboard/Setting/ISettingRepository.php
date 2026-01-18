<?php
namespace App\Repositories\Dashboard\Setting;


interface  ISettingRepository
{

    public function general($setting, array $data);
    public function shipping($shipping , array $data);
    public function payment($payment , array $data);
    public function adsBanner($banners , array $images);
    public function colorFonts($colorFonts, array $data);
    public function codeSnipping($snipping, array $data);
    public function getAllHeaderMenus();
    public function saveHeaderMenus(array $menus);
    public function footerMenu($footer, array $data);
    public function seo($seo , array $data);
    public function updateShowAndHidden($item, array $data);


}
