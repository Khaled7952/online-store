<div class="form-group">
    <div class="btn-group" role="group">

        {{-- Restore button --}}
        @can('products.restore')
            <button product-id="{{ $row->id }}" type="button"
                class="restore_confirm_btn btn btn-outline-success">
                {{ __('dashboard.restore') }} <i class="la la-reply"></i>
            </button>
        @endcan

        {{-- Force Delete button (للسوبر أدمن فقط) --}}
        @can('products.force_delete')
            <button product-id="{{ $row->id }}" type="button"
                class="force_delete_confirm_btn btn btn-outline-danger">
                {{ __('dashboard.force_delete') }} <i class="la la-trash"></i>
            </button>
        @endcan

    </div>
</div>
