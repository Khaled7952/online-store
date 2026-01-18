<?php

namespace App\Services\Dashboard\Slider;

use App\Repositories\Dashboard\Slider\ISliderRepository;
use App\Utils\ImageManger;
use Yajra\DataTables\Facades\DataTables;

class SliderService implements ISliderService
{
    protected ISliderRepository $sliderRepository;
    protected ImageManger $imageManager;

    public function __construct(ISliderRepository $sliderRepository, ImageManger $imageManager)
    {
        $this->sliderRepository = $sliderRepository;
        $this->imageManager = $imageManager;
    }

    public function getAllForDatatable()
    {
        $sliders = $this->sliderRepository->all();

        return DataTables::of($sliders)
            ->addIndexColumn()
            ->addColumn('note', fn($slider) => $slider->getTranslation('note', app()->getLocale()))
            ->addColumn('file_name', fn($slider) => view('dashboard.sliders.datatables.image', compact('slider')))
            ->addColumn('action', fn($slider) => view('dashboard.sliders.datatables.action', compact('slider')))
            ->rawColumns(['file_name', 'action'])
            ->make(true);
    }

    public function getById($id)
    {
        return $this->sliderRepository->find($id);
    }

    public function store(array $data)
    {
        if (!empty($data['file_name'])) {
            $data['file_name'] = $this->imageManager->uploadSingleImage('/', $data['file_name'], 'sliders');
        }

        return $this->sliderRepository->create($data);
    }

    public function update($id, array $data)
    {
        $slider = $this->getById($id);

        if (!$slider) {
            return false;
        }

        if (!empty($data['file_name'])) {
            $this->imageManager->deleteImageFromLocal($slider->file_name);
            $data['file_name'] = $this->imageManager->uploadSingleImage('/', $data['file_name'], 'sliders');
        }

        return $this->sliderRepository->update($id, $data);
    }

    public function delete($id)
    {
        $slider = $this->getById($id);

        if (!$slider) {
            return false;
        }

        if (!empty($slider->file_name)) {
            $this->imageManager->deleteImageFromLocal($slider->file_name);
        }

        return $this->sliderRepository->delete($id);
    }

}
