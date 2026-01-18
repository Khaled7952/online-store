@extends('layouts.dashboard.app')
@section('title')
    {{ __('dashboard.sliders') }}
@endsection

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-6 col-12 mb-2 breadcrumb-new">
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a
                                        href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('dashboard.sliders.index') }}">
                                        {{ __('dashboard.sliders') }}</a>
                                </li>


                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row" style="display: flex; justify-content: center;">
                <div class="col-md-11">
                    <div class="content-body">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title" id="basic-layout-colored-form-control">
                                    {{ __('dashboard.sliders') }}
                                </h4>
                                <a class="heading-elements-toggle"><i class="la la-ellipsis-v font-medium-3"></i></a>
                                <div class="heading-elements">
                                    <ul class="list-inline mb-0">
                                        <li><a data-action="collapse"><i class="ft-minus"></i></a></li>
                                        <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                                        <li><a data-action="expand"><i class="ft-maximize"></i></a></li>
                                        <li><a data-action="close"><i class="ft-x"></i></a></li>
                                    </ul>
                                </div>
                            </div>

                            <div class="card-content">
                                <div class="card-body">
                                    {{-- create slider modal --}}
                                    <button type="button" class="btn btn-outline-success" data-toggle="modal"
                                        data-target="#createSliderModal">
                                        {{ __('dashboard.create_slider') }}
                                    </button>

                                    {{-- modal --}}
                                    @include('dashboard.sliders._create')
                                    @include('dashboard.sliders._edit')


                                    {{-- end create slider modal --}}

                                    <table id="yajra_table" class="table table-striped table-bordered language-file">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('dashboard.image') }}</th>
                                                <th>{{ __('dashboard.created_at') }}</th>
                                                <th>{{ __('dashboard.actions') }}</th>
                                            </tr>
                                        </thead>

                                        <body>
                                            {{-- empty --}}
                                        </body>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')

    @if ($errors->any())
        <script>
            $(document).ready(function() {
                $('#createSliderModal').modal('show');
            });
        </script>
    @endif

    {{--  Data tables  --}}
    <script>
        var lang = "{{ app()->getLocale() }}";


        $('#yajra_table').DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            lengthChange: false,
            // select: true,
            responsive: {
                details: {
                    display: DataTable.Responsive.display.modal({
                        header: function(row) {
                            var data = row.data();
                            return 'Details for ' + data[0] + ' ' + data[1];
                        }
                    }),
                    renderer: DataTable.Responsive.renderer.tableAll({
                        tableClass: 'table'
                    })
                }
            },
            ajax: "{{ route('dashboard.sliders.all') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    orderable: false,
                },
                {
                    data: 'file_name',
                    name: 'file_name',
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                },
                {
                    data: 'action',
                    searchable: false,
                    orderable: false,
                },


            ],
            layout: {

            },


            language: lang === 'ar' ? {
                url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/ar.json',
            } : {},


        });

        // Edit Slider

        $(document).on('click', '.edit-slider-btn', function() {
            const id = $(this).data('id');
            const noteAr = $(this).data('note-ar');
            const noteEn = $(this).data('note-en');
            const image = $(this).data('image');

            $('#edit_slider_id').val(id);
            $('#edit_note_ar').val(noteAr);
            $('#edit_note_en').val(noteEn);

            if (image) {
                $('#old_image_preview').attr('src', image);
                $('#old_image_container').show();
            } else {
                $('#old_image_container').hide();
            }

            $('#editSliderForm').attr('action', '/dashboard/sliders/' + id);

            $('#editSliderModal').modal('show');
        });



        // delete slider
        $(document).on('click', '.delete_confirm_btn', function (e) {
    e.preventDefault();

    var slider_id = $(this).attr('slider-id');

    Swal.fire({
        title: "{{ __('dashboard.are_you_sure') }}",
        text: "{{ __('dashboard.delete_warning_text') }}",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "{{ __('dashboard.confirm_delete') }}",
        cancelButtonText: "{{ __('dashboard.cancel_delete') }}"
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ url(app()->getLocale() . '/dashboard/sliders') }}/" + slider_id,

                type: "DELETE",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            title: "{{ __('dashboard.success') }}",
                            text: response.message,
                            icon: "success"
                        });
                        $('#yajra_table').DataTable().ajax.reload();
                    } else {
                        Swal.fire({
                            title: "{{ __('dashboard.error') }}",
                            text: response.message,
                            icon: "error"
                        });
                    }
                },
                error: function (xhr) {
                    console.log(xhr.status, xhr.responseText);
                    Swal.fire({
                        title: "{{ __('dashboard.error') }}",
                        text: "{{ __('dashboard.something_went_wrong') }}",
                        icon: "error"
                    });
                }
            });
        }
    });
});

    </script>
@endpush
