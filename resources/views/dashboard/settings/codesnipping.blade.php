@extends('layouts.dashboard.app')

@section('title', __('dashboard.code_snipping'))

@push('css')
<link rel="stylesheet" href="{{ asset('asset/dashboard/vendors/css/editors/codemirror.css') }}">
<style>
    .CodeMirror {
        direction: ltr !important;
        text-align: left !important;
        height: 400px;
    }
</style>
@endpush

@section('content')
<div class="app-content content">
    <div class="content-wrapper">

        {{-- ✅ Breadcrumb --}}
        <div class="content-header row">
            <div class="content-header-left col-md-6 col-9 mb-2 breadcrumb-new">
                <div class="row breadcrumbs-top d-inline-block">
                    <div class="breadcrumb-wrapper col-12">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard.settings.index') }}">{{ __('dashboard.settings') }}</a>
                            </li>
                            <li class="breadcrumb-item active">{{ __('dashboard.code_snipping') }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        {{-- ✅ المحتوى --}}
        <div class="row" style="display: flex; justify-content: center;">
            <div class="col-md-11">
                <div class="content-body">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('dashboard.code_snipping') }}</h4>
                            <div class="heading-elements">
                                <ul class="list-inline mb-0">
                                    <li><a data-action="collapse"><i class="ft-minus"></i></a></li>
                                    <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                                    <li><a data-action="expand"><i class="ft-maximize"></i></a></li>
                                    <li><a data-action="close"><i class="ft-x"></i></a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="card-content collapse show">
                            <div class="card-body">
                                @include('dashboard.includes.validations-errors')

                                <form action="{{ route('dashboard.settings.codesnipping.update') }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="form-body">
                                        <h4 class="form-section"><i class="la la-code"></i> {{ __('dashboard.custom_codes') }}</h4>

                                        <div class="row">
                                            <div class="col-md-12 mb-2">
                                                <div class="form-group">
                                                    <label for="header_code">{{ __('dashboard.header_code') }}</label>
                                                    <textarea name="header_code" id="headerCodeEditor">{{ old('header_code', $snipping->header_code ?? '') }}</textarea>
                                                </div>
                                            </div>

                                            <div class="col-md-12 mb-2">
                                                <div class="form-group">
                                                    <label for="body_code">{{ __('dashboard.body_code') }}</label>
                                                    <textarea name="body_code" id="bodyCodeEditor">{{ old('body_code', $snipping->body_code ?? '') }}</textarea>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="footer_code">{{ __('dashboard.footer_code') }}</label>
                                                    <textarea name="footer_code" id="footerCodeEditor">{{ old('footer_code', $snipping->footer_code ?? '') }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-actions right">
                                        <button type="button" class="btn btn-warning mr-1" onclick="window.history.back();">
                                            <i class="ft-x"></i> {{ __('dashboard.cancel') }}
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="la la-check-square-o"></i> {{ __('dashboard.save') }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div> {{-- end card --}}
                </div> {{-- end content-body --}}
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="{{ asset('asset/dashboard/vendors/js/editors/codemirror/lib/codemirror.js') }}"></script>
<script src="{{ asset('asset/dashboard/vendors/js/editors/codemirror/mode/htmlmixed/htmlmixed.js') }}"></script>
<script src="{{ asset('asset/dashboard/vendors/js/editors/codemirror/addon/edit/matchbrackets.js') }}"></script>
<script src="{{ asset('asset/dashboard/vendors/js/editors/codemirror/addon/edit/closebrackets.js') }}"></script>
<script src="{{ asset('asset/dashboard/vendors/js/editors/codemirror/addon/selection/active-line.js') }}"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        var headerEditor = CodeMirror.fromTextArea(document.getElementById("headerCodeEditor"), {
            mode: "htmlmixed",
            theme: "default",
            lineNumbers: true,
            matchBrackets: true,
            autoCloseBrackets: true,
            styleActiveLine: true,
        });

        var bodyEditor = CodeMirror.fromTextArea(document.getElementById("bodyCodeEditor"), {
            mode: "htmlmixed",
            theme: "default",
            lineNumbers: true,
            matchBrackets: true,
            autoCloseBrackets: true,
            styleActiveLine: true,
        });

        var footerEditor = CodeMirror.fromTextArea(document.getElementById("footerCodeEditor"), {
            mode: "htmlmixed",
            theme: "default",
            lineNumbers: true,
            matchBrackets: true,
            autoCloseBrackets: true,
            styleActiveLine: true,
        });
    });
</script>
@endpush
