
   <button
    data-id="{{ $slider->id }}"
    data-note-ar="{{ $slider->getTranslation('note', 'ar') }}"
    data-note-en="{{ $slider->getTranslation('note', 'en') }}"
    data-image="{{ asset($slider->file_name) }}"
    class="btn btn-sm btn-primary edit-slider-btn"
>
    <i class="fa fa-edit"></i> {{ __('dashboard.edit') }}
</button>


    <button
        slider-id="{{ $slider->id }}"
        class="btn btn-sm btn-danger delete_confirm_btn"
    >
        <i class="fa fa-trash"></i> {{ __('dashboard.delete') }}
    </button>




