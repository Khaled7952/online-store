 <!-- fixed-top-->
 <nav
     class="header-navbar navbar-expand-md navbar navbar-with-menu navbar-without-dd-arrow fixed-top navbar-semi-dark navbar-shadow">
     <div class="navbar-wrapper">
         <div class="navbar-header">
             <ul class="nav navbar-nav flex-row">
                 <li class="nav-item mobile-menu d-md-none mr-auto"><a
                         class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i
                             class="ft-menu font-large-1"></i></a></li>
                 <li class="nav-item mr-auto">
                     <a class="navbar-brand" href="{{ route('dashboard.welcome') }}">
                         <img class="brand-logo" alt="logo"
                             src="{{ asset('uploads/settings/' . ($global_settings->logo_header ?? 'default.png')) }}">

                         <h3 class="brand-text">{{ config('app.name') }}</h3>

                     </a>
                 </li>
                 <li class="nav-item d-none d-md-block float-right"><a class="nav-link modern-nav-toggle pr-0"
                         data-toggle="collapse"><i class="toggle-icon ft-toggle-right font-medium-3 white"
                             data-ticon="ft-toggle-right"></i></a></li>
                 <li class="nav-item d-md-none">
                     <a class="nav-link open-navbar-container" data-toggle="collapse" data-target="#navbar-mobile"><i
                             class="la la-ellipsis-v"></i></a>
                 </li>
             </ul>
         </div>
         <div class="navbar-container content">
             <div class="collapse navbar-collapse" id="navbar-mobile">
                 <ul class="nav navbar-nav mr-auto float-left">

                 </ul>
                 <ul class="nav navbar-nav float-right">
                     <li class="dropdown dropdown-user nav-item">
                         <a class="dropdown-toggle nav-link dropdown-user-link" href="#" data-toggle="dropdown">
                             <span class="mr-1">Hello,
                                 <span class="user-name text-bold-700">{{ auth('admin')->user()->name }}</span>
                             </span>
                             <span class="avatar avatar-online">
                                 <img src="{{ asset('asset/dashboard') }}/images/portrait/small/avatar-s-19.png"
                                     alt="avatar"><i></i></span>
                         </a>
                         <div class="dropdown-menu dropdown-menu-right"><a class="dropdown-item"
                                 href="{{ route('dashboard.admins.profile') }}"><i
                                     class="ft-user"></i>{{ __('dashboard.edit_profile') }}</a>
                             <a class="dropdown-item" href="#"><i class="ft-mail"></i> My Inbox</a>
                             <a class="dropdown-item" href="#"><i class="ft-check-square"></i> Task</a>
                             <a class="dropdown-item" href="#"><i class="ft-message-square"></i> Chats</a>
                             <div class="dropdown-divider"></div>
                             <form action="{{ route('dashboard.logout') }}" method="POST">
                                 @csrf
                                 <button type="submit" class="dropdown-item" href="#"><i class="ft-power"></i>
                                     {{ __('auth.logout') }}</button>
                             </form>
                         </div>
                     </li>
                     {{-- selector language --}}
                     {{-- <li class="dropdown dropdown-language nav-item">

              <div class="dropdown-menu" aria-labelledby="dropdown-flag">
                <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-gb"></i> English</a>
                <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-fr"></i> French</a>
                <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-cn"></i> Chinese</a>
                <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-de"></i> German</a>
              </div>
            </li> --}}

                     <li class="dropdown dropdown-language nav-item">
                         <a class="dropdown-toggle nav-link" id="dropdown-flag" href="#" data-toggle="dropdown"
                             aria-haspopup="true" aria-expanded="false">
                             @php
                                 $currentLocale = LaravelLocalization::getCurrentLocale();
                                 $currentProperties = LaravelLocalization::getSupportedLocales()[$currentLocale];
                             @endphp

                             <!-- 🇸🇦 تعديل العلم للسعودية عند اللغة العربية -->
                             <i
                                 class="flag-icon flag-icon-{{ $currentLocale == 'ar' ? 'sa' : ($currentLocale == 'en' ? 'gb' : $currentLocale) }}"></i>

                             <span class="selected-language">{{ $currentProperties['native'] }}</span>
                         </a>

                         <div class="dropdown-menu" aria-labelledby="dropdown-flag">
                             @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                                 @if ($localeCode !== $currentLocale)
                                     <a class="dropdown-item" rel="alternate" hreflang="{{ $localeCode }}"
                                         href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                                         <!-- 🇸🇦 تعديل العلم في القائمة أيضًا -->
                                         <i
                                             class="flag-icon flag-icon-{{ $localeCode == 'ar' ? 'sa' : ($localeCode == 'en' ? 'gb' : $localeCode) }}"></i>
                                         {{ $properties['native'] }}
                                     </a>
                                 @endif
                             @endforeach
                         </div>
                     </li>


                     {{-- Orders Notifications --}}
                     <li class="dropdown dropdown-notification nav-item">
                         <a class="nav-link nav-link-label" href="#" data-toggle="dropdown">
                             <i class="ficon ft-bell"></i>
                             <span class="badge badge-pill badge-danger badge-up">
                                 {{ auth('admin')->user()->unreadNotifications->where('type', 'CreateOrderNotification')->count() }}
                             </span>
                         </a>

                         <ul class="dropdown-menu dropdown-menu-media dropdown-menu-right">
                             <li class="dropdown-menu-header">
                                 <h6 class="dropdown-header m-0">
                                     {{ __('dashboard.notification') }}
                                 </h6>
                                 <span class="notification-tag badge badge-danger float-right">
                                     {{ auth('admin')->user()->unreadNotifications->where('type', 'CreateOrderNotification')->count() }}
                                 </span>
                             </li>

                             <li class="scrollable-container media-list w-100">
                                 @php
                                     $orderNotifications = auth('admin')
                                         ->user()
                                         ->unreadNotifications->where('type', 'CreateOrderNotification');
                                 @endphp

                                 @forelse ($orderNotifications as $notification)
                                     <a
                                         href="{{ route('dashboard.orders.show', $notification->data['order_id']) }}?notify_admin={{ $notification->id }}">
                                         <div class="media">
                                             <div class="media-left align-self-center">
                                                 <i class="ft-plus-square icon-bg-circle bg-cyan"></i>
                                             </div>

                                             <div class="media-body">
                                                 <h6 class="media-heading">
                                                     {{ $notification->data['message'] }}
                                                 </h6>

                                                 <p class="notification-text font-small-3 text-muted">
                                                     {{ __('dashboard.order_from') }}
                                                     {{ $notification->data['user_name'] }} <br>
                                                     {{ number_format($notification->data['total_price'], 2) }}
                                                 </p>

                                                 <small>
                                                     <time class="media-meta text-muted">
                                                         {{ $notification->created_at->diffForHumans() }}
                                                     </time>
                                                 </small>
                                             </div>
                                         </div>
                                     </a>
                                 @empty
                                     <div class="media">
                                         <div class="media-body text-center">
                                             <h6 class="media-heading">
                                                 {{ __('dashboard.no_new_notifications') }}
                                             </h6>
                                         </div>
                                     </div>
                                 @endforelse
                             </li>
                         </ul>
                     </li>





                     {{-- <a href="javascript:void(0)">
                    <div class="media">
                      <div class="media-left align-self-center"><i class="ft-download-cloud icon-bg-circle bg-red bg-darken-1"></i></div>
                      <div class="media-body">
                        <h6 class="media-heading red darken-1">99% Server load</h6>
                        <p class="notification-text font-small-3 text-muted">Aliquam tincidunt mauris eu risus.</p>
                        <small>
                          <time class="media-meta text-muted" datetime="2015-06-11T18:29:20+08:00">Five hour ago</time>
                        </small>
                      </div>
                    </div>
                  </a>
                  <a href="javascript:void(0)">
                    <div class="media">
                      <div class="media-left align-self-center"><i class="ft-alert-triangle icon-bg-circle bg-yellow bg-darken-3"></i></div>
                      <div class="media-body">
                        <h6 class="media-heading yellow darken-3">Warning notifixation</h6>
                        <p class="notification-text font-small-3 text-muted">Vestibulum auctor dapibus neque.</p>
                        <small>
                          <time class="media-meta text-muted" datetime="2015-06-11T18:29:20+08:00">Today</time>
                        </small>
                      </div>
                    </div>
                  </a>
                  <a href="javascript:void(0)">
                    <div class="media">
                      <div class="media-left align-self-center"><i class="ft-check-circle icon-bg-circle bg-cyan"></i></div>
                      <div class="media-body">
                        <h6 class="media-heading">Complete the task</h6>
                        <small>
                          <time class="media-meta text-muted" datetime="2015-06-11T18:29:20+08:00">Last week</time>
                        </small>
                      </div>
                    </div>
                  </a>
                  <a href="javascript:void(0)">
                    <div class="media">
                      <div class="media-left align-self-center"><i class="ft-file icon-bg-circle bg-teal"></i></div>
                      <div class="media-body">
                        <h6 class="media-heading">Generate monthly report</h6>
                        <small>
                          <time class="media-meta text-muted" datetime="2015-06-11T18:29:20+08:00">Last month</time>
                        </small>
                      </div>
                    </div>
                  </a> --}}
                     </li>
                     {{-- Messages Notifications --}}
                      <li class="dropdown dropdown-notification nav-item">
                         <a class="nav-link nav-link-label" href="#" data-toggle="dropdown">
                             <i class="ficon ft-mail"></i>
                             <span class="badge badge-pill badge-danger badge-up">
                                 {{ auth('admin')->user()->unreadNotifications->where('type', 'CreateReturnRequestNotification')->count() }}
                             </span>
                         </a>

                         <ul class="dropdown-menu dropdown-menu-media dropdown-menu-right">
                             <li class="dropdown-menu-header">
                                 <h6 class="dropdown-header m-0">
                                     {{ __('dashboard.messages') }}
                                 </h6>
                                 <span class="notification-tag badge badge-danger float-right">
                                     {{ auth('admin')->user()->unreadNotifications->where('type', 'CreateReturnRequestNotification')->count() }}
                                 </span>
                             </li>

                             <li class="scrollable-container media-list w-100">
                                 @php
                                     $messageNotifications = auth('admin')
                                         ->user()
                                         ->unreadNotifications->where(
                                             'type',
                                             'CreateReturnRequestNotification',
                                         );
                                 @endphp

                                 @forelse ($messageNotifications as $notification)
                                     <a
                                         href="{{ route('dashboard.contacts.index') }}?notify_admin={{ $notification->id }}">
                                         <div class="media">
                                             <div class="media-left align-self-center">
                                                 <i class="ft-message-circle icon-bg-circle bg-warning"></i>
                                             </div>

                                             <div class="media-body">
                                                 <h6 class="media-heading">
                                                     {{ __('dashboard.new_message_from_customer') }}
                                                 </h6>

                                                 <p class="notification-text font-small-3 text-muted">
                                                     {{ $notification->data['customer_name'] }} <br>
                                                     {{ $notification->data['customer_phone'] }}
                                                 </p>

                                                 <small>
                                                     <time class="media-meta text-muted">
                                                         {{ $notification->created_at->diffForHumans() }}
                                                     </time>
                                                 </small>
                                             </div>
                                         </div>
                                     </a>
                                 @empty
                                     <div class="media">
                                         <div class="media-body text-center">
                                             <h6 class="media-heading">
                                                 {{ __('dashboard.no_new_messages') }}
                                             </h6>
                                         </div>
                                     </div>
                                 @endforelse
                             </li>

                             <li class="dropdown-menu-footer">
                                 <a class="dropdown-item text-muted text-center"
                                     href="{{ route('dashboard.contacts.index') }}">
                                     {{ __('dashboard.read_all_messages') }}
                                 </a>
                             </li>
                         </ul>
                     </li>
                 </ul>
             </div>
         </div>
     </div>
 </nav>
 <!-- ////////////////////////////////////////////////////////////////////////////-->
