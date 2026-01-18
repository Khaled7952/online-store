<div class="form-group">
    <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
        <a href="{{ route('dashboard.categories.edit', $category->id) }}" type="button" class="btn  btn-outline-success">
            {{ __('dashboard.edit') }} <i class="la la-edit"></i></a>
        {{-- <a href="{{ route('dashboard.categories.edit' , $category->id) }}" type="button" class="btn btn-outline-info">{{ __('dashboard.status_management') }} <i class="la la-stop"></i> </a> --}}
        <div class="btn-group" role="group" style="margin:0px 10px;">
            <button id="btnGroupDrop2" type="button" class="btn btn-outline-danger dropdown-toggle"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                {{ __('dashboard.delete') }}<i class="la la-trash"></i>
            </button>

            <div class="dropdown-menu" aria-labelledby="btnGroupDrop2">
    <button type="button"
            class="dropdown-item text-danger delete_confirm_btn"
            category-id="{{ $category->id }}">
        <i class="la la-trash"></i> {{ __('dashboard.delete') }}
    </button>
</div>



        </div>
    </div>
</div>
