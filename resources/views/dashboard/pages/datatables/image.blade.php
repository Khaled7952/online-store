{{-- product = row row->images --}}
<div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img style="max-height: 85px; border: 1px solid #dc3545; border-radius: 5px;"
                 src="{{ asset('uploads/pages/' . $page->image) }}"
                 class="d-block w-100"
                 alt="Page Image">
        </div>
    </div>
</div>

<div class="mt-1">
    <button type="button"
            class="btn btn-outline-danger delete_image_btn"
            data-page-id="{{ $page->id }}">
        <i class="la la-trash"></i> {{ __('dashboard.delete_image') }}
    </button>
</div>
