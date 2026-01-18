<div class="form-group">
    <div class="btn-group" role="group" aria-label="Button group with nested dropdown">

        <a href="{{ route('dashboard.brands.edit', $brand->id) }}" class="btn btn-outline-success">
            {{ __('dashboard.edit') }} <i class="la la-edit"></i>
        </a>

        <div class="btn-group" role="group" style="margin:0px 10px;">
            <button id="btnGroupDrop2" type="button" class="btn btn-outline-danger dropdown-toggle"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                {{ __('dashboard.delete') }}<i class="la la-trash"></i>
            </button>

            <div class="dropdown-menu" aria-labelledby="btnGroupDrop2">
                <button type="button" class="delete_confirm_brand btn dropdown-item" brand-id="{{ $brand->id }}">
    {{ __('dashboard.delete') }}
</button>

            </div>
        </div>
    </div>
</div>
