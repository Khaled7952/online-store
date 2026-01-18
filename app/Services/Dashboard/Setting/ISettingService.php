<?php

namespace App\Services\Dashboard\Setting;

interface ISettingService
{
    public function updateGeneral($setting, array $data);
    public function updateShipping($shipping , array $data);
    public function updatePayment($payment , array $data);
    public function adsBanner($banners , array $images);
    public function updateColorFonts($colorFonts, array $data);
    public function updateCodeSnipping($snipping, array $data);
    public function getHeaderMenus();
    public function updateHeaderMenus(array $menus);
    public function updateFooterMenu($footer, array $data);
    public function updateSeo($seo, array $data);
    public function updateShowAndHidden($item, array $data);
}
