<!-- Edit Modal -->
<div class="modal fade" id="editSliderModal" tabindex="-1" role="dialog" aria-labelledby="editSliderLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSliderLabel">{{ __('dashboard.edit_slider') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                @include('dashboard.includes.validations-errors')

                <form id="editSliderForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <input type="hidden" id="edit_slider_id" name="id">

                    <div class="form-group">
                        <label for="edit_image">{{ __('dashboard.image') }}</label>
                        <input type="file" name="file_name" class="form-control" id="edit_image">

                        <!-- عرض الصورة القديمة -->
                        <div class="mt-2" id="old_image_container" style="display: none;">
                            <img id="old_image_preview" src="" alt="Old Image" width="100" height="100" class="img-thumbnail">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="ft-x"></i> {{ __('dashboard.close') }}
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="la la-check-square-o"></i> {{ __('dashboard.update') }}
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
