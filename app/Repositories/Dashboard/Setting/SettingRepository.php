<?php
namespace App\Repositories\Dashboard\Setting;

use App\Models\HeaderMenu;
use App\Models\Setting;

class SettingRepository implements ISettingRepository
{
    public function general($setting, array $data)
    {
        $setting->update($data);
        return $setting;
    }

    public function shipping($shipping, array $data)
    {
        $shipping->update($data);
        return $shipping;
    }

    public function payment($payment, array $data)
    {
        $payment->update($data);
        return $payment;
    }

    public function adsBanner($banners, array $images)
    {
        $banners->update($images);
        return $images;
    }

    public function colorFonts($colorFonts, array $data)
    {
        $colorFonts->update($data);
        return $colorFonts;
    }

    public function codeSnipping($snipping, array $data)
    {
        $snipping->update($data);
        return $snipping;
    }
    public function getAllHeaderMenus()
    {
        $menus = HeaderMenu::with('children')->whereNull('parent_id')->orderBy('order', 'asc')->get();

        if ($menus->isEmpty()) {
            $menus = collect([
                new HeaderMenu([
                    'name' => ['ar' => '', 'en' => ''],
                    'url' => '',
                    'target' => '_self',
                    'order' => 0,
                    'is_active' => 1,
                ]),
            ]);
        }

        return $menus;
    }

    public function saveHeaderMenus(array $menus)
    {
        $savedIds = [];

        foreach ($menus as $menuData) {
            $isActive = !empty($menuData['is_active']) && $menuData['is_active'] != '0' ? 1 : 0;

            // dd($isActive);
            $menu = HeaderMenu::updateOrCreate(
                [
                    'url' => $menuData['url'] ?? '#',
                    'parent_id' => null,
                ],
                [
                    'name' => [
                        'ar' => $menuData['ar'] ?? '',
                        'en' => $menuData['en'] ?? '',
                    ],
                    'target' => $menuData['target'] ?? '_self',
                    'order' => $menuData['order'] ?? 0,
                    'is_active' => (int) ($menuData['is_active'] ?? 0),
                ],
            );

            $savedIds[] = $menu->id;

            if (!empty($menuData['children_json'])) {
                $children = json_decode($menuData['children_json'], true);

                if (is_array($children)) {
                    foreach ($children as $child) {
                        $childMenu = HeaderMenu::updateOrCreate(
                            [
                                'url' => $child['url'] ?? '#',
                                'parent_id' => $menu->id,
                            ],
                            [
                                'name' => [
                                    'ar' => $child['ar'] ?? '',
                                    'en' => $child['en'] ?? '',
                                ],
                                'target' => '_self',
                                'order' => $child['order'] ?? 0,
                                'is_active' => 1,
                            ],
                        );
                        $savedIds[] = $childMenu->id;
                    }
                }
            } else {
                foreach ($menu->children as $child) {
                    $savedIds[] = $child->id;
                }
            }
        }

        HeaderMenu::whereNotIn('id', $savedIds)->delete();

        return true;
    }

    public function footerMenu($footer, array $data)
    {
        $footer->update($data);
        return $footer;
    }

    public function seo($seo, array $data)
    {
        $seo->update($data);
        return $seo;
    }

    public function updateShowAndHidden($item, array $data)
    {
        $item->update($data);
        return $item;
    }
}
