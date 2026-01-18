<?php

namespace App\Services\Dashboard\Setting;

use App\Repositories\Dashboard\Setting\ISettingRepository;
use App\Utils\ImageManger;

class SettingService implements ISettingService
{
    protected $iSettingRepository, $imageManager;

    public function __construct(ISettingRepository $iSettingRepository, ImageManger $imageManager)
    {
        $this->iSettingRepository = $iSettingRepository;
        $this->imageManager = $imageManager;
    }

    public function updateGeneral($setting, array $data)
    {
        foreach (['logo_header', 'logo_footer', 'logo_invoice', 'video_background'] as $field) {
            if (isset($data[$field]) && $data[$field] != null) {
                if (!empty($setting->$field)) {
                    $this->imageManager->deleteImageFromLocal($setting->$field);
                }

                $file_name = $this->imageManager->uploadSingleImage('/', $data[$field], 'settings');
                $data[$field] = $file_name;
            } else {
                unset($data[$field]);
            }
        }

        return $this->iSettingRepository->general($setting, $data);
    }

    public function updateShipping($shipping, array $data)
    {
        return $this->iSettingRepository->shipping($shipping, $data);
    }

    public function updatePayment($payment, array $data)
    {
        return $this->iSettingRepository->payment($payment, $data);
    }

    public function adsBanner($banners, array $images)
    {
        $uploadedBanners = [];
        $oldBanners = $banners->banners ?? [];

        if (isset($images['banners']) && is_array($images['banners'])) {
            foreach ($images['banners'] as $file) {
                $bannerData = [];

                if (empty($file['image_ar']) && !empty($file['old_image_ar'])) {
                    $bannerData['image_ar'] = $file['old_image_ar'];
                } elseif (!empty($file['image_ar']) && $file['image_ar'] instanceof \Illuminate\Http\UploadedFile) {
                    $fileNameAr = $this->imageManager->uploadSingleImage('/banners', $file['image_ar'], 'settings');
                    $bannerData['image_ar'] = $fileNameAr;
                } else {
                    $bannerData['image_ar'] = null;
                }

                if (empty($file['image_en']) && !empty($file['old_image_en'])) {
                    $bannerData['image_en'] = $file['old_image_en'];
                } elseif (!empty($file['image_en']) && $file['image_en'] instanceof \Illuminate\Http\UploadedFile) {
                    $fileNameEn = $this->imageManager->uploadSingleImage('/banners', $file['image_en'], 'settings');
                    $bannerData['image_en'] = $fileNameEn;
                } else {
                    $bannerData['image_en'] = null;
                }

                $bannerData['url_ar'] = $file['url_ar'] ?? null;
                $bannerData['url_en'] = $file['url_en'] ?? null;

                $uploadedBanners[] = $bannerData;
            }
        }

        $oldPaths = collect($oldBanners)
            ->flatMap(function ($b) {
                return [$b['image_ar'] ?? null, $b['image_en'] ?? null];
            })
            ->filter()
            ->toArray();

        $newPaths = collect($uploadedBanners)
            ->flatMap(function ($b) {
                return [$b['image_ar'] ?? null, $b['image_en'] ?? null];
            })
            ->filter()
            ->toArray();

        $toDelete = array_diff($oldPaths, $newPaths);
        foreach ($toDelete as $img) {
            $this->imageManager->deleteImageFromLocal('uploads/settings/banners/' . $img);
        }

        $data = ['banners' => $uploadedBanners];

        return $this->iSettingRepository->adsBanner($banners, $data);
    }

    public function updateColorFonts($colorFonts, array $data)
    {
        return $this->iSettingRepository->colorFonts($colorFonts, $data);
    }

    public function updateCodeSnipping($snipping, array $data)
    {
        return $this->iSettingRepository->codeSnipping($snipping, $data);
    }
    public function getHeaderMenus()
    {
        return $this->iSettingRepository->getAllHeaderMenus();
    }
    public function updateHeaderMenus(array $menus)
    {
        return $this->iSettingRepository->saveHeaderMenus($menus);
    }

    public function updateFooterMenu($footer, array $data)
    {
        return $this->iSettingRepository->footerMenu($footer, $data);
    }

    public function updateSeo($seo, array $data)
    {
        return $this->iSettingRepository->seo($seo, $data);
    }

    public function updateShowAndHidden($item, array $data)
    {
        return $this->iSettingRepository->updateShowAndHidden($item, $data);
    }
}
