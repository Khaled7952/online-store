<div>
    <div class="content-wrapper">
        <div class="content-body">
            <div class="card email-app-details d-none d-lg-block">
                <div class="card-content">
                    @if ($msg)
                        <!-- Email Options (Buttons) -->
                        <div class="email-app-options card-body d-flex justify-content-between align-items-center">
                            <!-- Left Side Buttons -->
                            <div class="btn-group">
                                <button type="button" wire:click="replayMsg({{ $msg->id }})" class="btn btn-primary"
                                    data-toggle="tooltip" title="Reply">
                                    <i class="la la-reply"></i>
                                </button>

                                {{-- <button type="button" class="btn btn-warning" data-toggle="tooltip" title="Report Spam">
                                    <i class="ft-alert-octagon"></i>
                                </button> --}}

                                <button
                                    @if ($msg->deleted_at != null) wire:click="forceDelete({{ $msg->id }})" @else wire:click="deleteMsg({{ $msg->id }})" @endif
                                    type="button" class="btn btn-danger" data-toggle="tooltip"
                                    @if ($msg->deleted_at != null) title="Force Delete" @else title="Delete" @endif>
                                    <i class="ft-trash-2"></i>
                                </button>
                            </div>

                            <!-- Right Side More Options -->
                            <div class="btn-group">
                                <button type="button" class="btn btn-outline-secondary dropdown-toggle"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ __('dashboard.more') }}
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" wire:click="markAsUnRead({{ $msg->id }})"
                                        href="#">{{ __('dashboard.mark_as_unread') }}</a>
                                    <a wire:click="forceDelete({{ $msg->id }})" class="dropdown-item"
                                        href="#">{{ __('dashboard.force_delete') }}</a>
                                    @if ($msg->deleted_at != null)
                                        <a wire:click="restoreContact({{ $msg->id }})" class="dropdown-item"
                                            href="#">{{ __('dashboard.restore') }}</a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Email Title -->
                        <div class="email-app-title card-body">
                            <h3 class="list-group-item-heading">{{ $msg->title }}</h3>
                            <p class="list-group-item-text">
                                <span class="badge badge-primary">{{ __('dashboard.show_message') }}</span>
                                {{-- <i class="float-right font-medium-3 ft-star warning"></i> --}}
                            </p>
                        </div>

                        <!-- Message Content -->
                        <div class="media-list">
                            <div id="headingCollapse1" class="card-header p-0">
                                <a data-toggle="collapse" href="#collapse1" aria-expanded="true"
                                    aria-controls="collapse1"
                                    class="collapsed email-app-sender media border-0 bg-blue-grey bg-lighten-5">
                                    <div class="media-left pr-1">
                                        <span class="avatar avatar-md">
                                            <img class="media-object rounded-circle"
                                                src="{{ asset('asset/dashboard/images/avatar.jpg') }}"
                                                alt="Generic placeholder image">
                                        </span>
                                    </div>
                                    <div class="media-body w-100">
                                        <h6 class="list-group-item-heading">{{ $msg->name }}</h6>
                                        <h6 class="list-group-item-heading">{{ $msg->phone }}</h6>
                                        <p class="list-group-item-text">{{ $msg->email }}
                                            <span
                                                class="float-right text-muted">{{ $msg->created_at->diffForHumans() }}</span>
                                        </p>
                                    </div>
                                </a>
                            </div>
                            <div id="collapse1" role="tabpanel" aria-labelledby="headingCollapse1"
                                class="card-collapse collapse" aria-expanded="true">
                                <div class="card-content">
                                    <div class="card-body">

                                        {{-- رقم الطلب --}}
                                        <h6 class="mb-1">
                                            {{ __('dashboard.order_number') }} :
                                            <strong>{{ $msg->order_number }}</strong>
                                        </h6>

                                        <hr>

                                         <h6 class="mb-1">
                                            {{ __('profile.complaint_number') }} :
                                            <strong>{{ $msg->complaint_number }}</strong>
                                        </h6>

                                        <hr>

                                        {{-- المنتجات المطلوبة للاسترجاع --}}
                                        <h6 class="mb-1">
                                            {{ __('dashboard.products_list') }}
                                        </h6>

                                        @if (is_array($msg->products) && count($msg->products))
                                            <ul class="mb-2">
                                                @foreach ($msg->products as $product)
                                                    <li class="mb-1">
                                                        <strong>{{ $product['name'] }}</strong>
                                                        — {{ __('dashboard.return_qty') }} :
                                                        <span class="text-primary">{{ $product['return_qty'] }}</span>

                                                        @if (!empty($product['ordered_qty']))
                                                            / {{ $product['ordered_qty'] }}
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <p class="text-muted">{{ __('dashboard.no_products_found') }}</p>
                                        @endif

                                        <hr>

                                        {{-- نص المشكلة --}}
                                        <h6 class="mb-1">
                                            {{ __('dashboard.customer_message') }}
                                        </h6>

                                        <p>{{ $msg->message }}</p>

                                        <hr>

                                        {{-- صورة المرفق --}}
                                        <h6 class="fw-bold">{{ __('dashboard.attachment') }}</h6>

                                        <img src="{{ asset('uploads/users/' . $msg->attachment) }}"
                                            class="img-fluid rounded preview-image"
                                            style="width: 40%; max-width:250px; cursor:pointer;">


                                    </div>

                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center p-3">
                            <h5>{{ __('dashboard.no_messages_found') }}</h5>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div id="image-preview-overlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(0,0,0,0.85); z-index:9999; justify-content:center;
            align-items:center; cursor:pointer;">

    <img id="image-preview-src"
         src=""
         style="max-width:90%; max-height:90%; border-radius:10px;">
</div>
</div>



