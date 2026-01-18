<?php

namespace App\Services\Dashboard\Attribute;

use App\Repositories\Dashboard\Attribute\AttributeRepository;
use App\Repositories\Dashboard\Attribute\IAttributeRepository;
use App\Repositories\Dashboard\AttributeValue\AttributeValueRepository;
use App\Repositories\Dashboard\AttributeValue\IAttributeValueRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class AttributeService implements IAttributeService
{
    protected $iAttributeRepository, $iAttributeValueRepository;
    public function __construct(IAttributeRepository $iAttributeRepository, IAttributeValueRepository $iAttributeValueRepository)
    {
        $this->iAttributeRepository = $iAttributeRepository;
        $this->iAttributeValueRepository = $iAttributeValueRepository;
    }

    public function getAttributes()
    {
        return $this->iAttributeRepository->all();
    }
    public function getAttribute($id)
    {
        $attribute = $this->iAttributeRepository->getAttributeWithValues($id);
        return $attribute ?? abort(404, 'Attribute Not Found');
    }

    public function getAttributesForDatatables()
    {
        $attributes = $this->iAttributeRepository->getAttributesWithValues();

        return DataTables::of($attributes)
            ->addIndexColumn()
            ->addColumn('name', function ($item) {
                return $item->getTranslation('name', app()->getLocale());
            })
            ->addColumn('attributeValues', function ($item) {
                return view('dashboard.attributes.datatables.attribute-values', compact('item'));
            })
            ->addColumn('action', function ($item) {
                return view('dashboard.attributes.datatables.actions', compact('item'));
            })
            ->make(true);
    }

    public function createAttribute($data)
    {
        try {
            DB::beginTransaction();

            $attribute = $this->iAttributeRepository->create($data);

            foreach ($data['value'] as $value) {
                $this->iAttributeValueRepository->createAttributeValues($attribute, $value);
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating attribute: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            return false;
        }
    }

    public function updateAttribute($id, $data)
    {
        try {
            $attribute = $this->getAttribute($id);

            DB::beginTransaction();

            $this->iAttributeRepository->update($id, $data);

            $this->iAttributeValueRepository->deleteAttributeValues($attribute);
            foreach ($data['value'] as $value) {
                $this->iAttributeValueRepository->createAttributeValues($attribute, $value);
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating attribute: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            return false;
        }
    }

    public function deleteAttribute($id)
    {
        $attribute = $this->getAttribute($id);
        return $this->iAttributeRepository->delete($id);
    }
}
