<div>

    @if ($screen == 'returns')

        <div class="tab-pane fade @if ($screen == 'returns') active show @endif">
            <div class="seller-application-section">
                <div class="row">


                    {{-- ================= HEADER ================= --}}
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold">{{ __('profile.return_requests') }}</h4>

                        <button class="btn btn-primary rounded-circle" data-bs-toggle="modal"
                            data-bs-target="#createReturnModal" style="width:45px;height:45px;">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>



                    {{-- ================= PREVIOUS REQUESTS ================= --}}
                    @if ($auth_user->contacts && $auth_user->contacts->count())

                        <div class="row">
                            @foreach ($auth_user->contacts as $contact)
                                <div class="col-lg-6 mb-4">
                                    <div class="card p-3 shadow-sm">

                                        {{-- Order Number + Status --}}
                                        <div class="d-flex justify-content-between align-items-center">
                                            {{-- <h6 class="fw-bold m-0">
                                                {{ __('profile.order_number') }}: {{ $contact->order_number }}
                                            </h6> --}}

                                            <h6 class="fw-bold m-0 mt-1">
                                                {{ __('profile.complaint_number') }}: {{ $contact->complaint_number }}
                                            </h6>

                                            @if (!$contact->replay_status)
                                                <span class="badge bg-warning text-dark">
                                                    {{ __('profile.pending') }}
                                                </span>
                                            @else
                                                <span class="badge bg-success">
                                                    {{ __('profile.replied') }}
                                                </span>
                                            @endif
                                        </div>

                                        <hr>

                                        {{-- Customer message in the card --}}
                                        <p class="text-muted mb-1">{{ __('profile.customer_message') }}</p>
                                        <p class="text-muted">{{ $contact->message }}</p>




                                        {{-- Buttons --}}
                                        <div class="d-flex justify-content-between">

                                            @if ($contact->replay_status)
                                                <button class="btn"
                                                    style="color: var(--primary-color);
                                                               border: 1px solid var(--primary-color);"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#replyModal{{ $contact->id }}">
                                                    {{ __('profile.show_support_reply') }}
                                                </button>
                                            @endif


                                            {{-- Eye button (Details) --}}
                                            <button class="btn"
                                                style="color: var(--primary-color);
                                                           border: 1px solid var(--primary-color);"
                                                data-bs-toggle="modal"
                                                data-bs-target="#detailsModal{{ $contact->id }}">
                                                <i class="fa fa-eye"></i>
                                            </button>

                                        </div>

                                    </div>
                                </div>


                                {{-- ============ REPLY MODAL ============ --}}
                                <div class="modal fade" id="replyModal{{ $contact->id }}">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content p-4">
                                            <h5>{{ __('profile.admin_reply') }}</h5>

                                            <p class="mt-3">{{ $contact->admin_reply }}</p>

                                            <hr>

                                            <p class="fw-bold">{{ __('profile.attachment') }}</p>
                                            <img src="{{ asset('uploads/users/' . $contact->attachment) }}"
                                                class="img-fluid rounded" style="width: 50%">
                                        </div>
                                    </div>
                                </div>


                                {{-- ============ DETAILS MODAL ============ --}}
                                <div class="modal fade" id="detailsModal{{ $contact->id }}">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content p-4">

                                            <h5 class="fw-bold">
                                                {{ __('profile.order_number') }}: {{ $contact->order_number }}
                                            </h5>

                                            <hr>

                                            <p>{{ __('profile.products_list') }}</p>
                                            <ul>
                                                @foreach ($contact->products as $p)
                                                    <li>
                                                        {{ $p['name'] }} – {{ $p['return_qty'] }} /
                                                        {{ $p['ordered_qty'] }}
                                                    </li>
                                                @endforeach
                                            </ul>

                                            <hr>

                                            <p>{{ __('profile.reason') }}</p>
                                            <p class="text-muted">{{ $contact->message }}</p>

                                            <hr>

                                            <p class="fw-bold">{{ __('profile.attachment') }}</p>
                                            <img src="{{ asset('uploads/users/' . $contact->attachment) }}"
                                                class="img-fluid rounded" style="width: 50%">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">{{ __('profile.no_requests_found') }}</p>
                    @endif





                    {{-- ================= CREATE REQUEST MODAL ================= --}}
                    <div class="modal fade" id="createReturnModal" wire:ignore.self>
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content p-4">

                                <form wire:submit.prevent="save">

                                    <h5 class="fw-bold mb-3">{{ __('profile.create_return_request') }}</h5>


                                    {{-- Name --}}
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('profile.name') }}</label>
                                        <input type="text" class="form-control" wire:model.defer="name">
                                        @error('name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    {{-- Email --}}
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('profile.email') }}</label>
                                        <input type="email" class="form-control" wire:model.defer="email">
                                        @error('email')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    {{-- Phone --}}
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('profile.phone') }}</label>
                                        <input type="text" class="form-control" wire:model.defer="phone">
                                        @error('phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>


                                    {{-- ORDER SELECT --}}
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('profile.select_order') }}</label>
                                        <select class="form-select" wire:model.live="selectedOrder">
                                            <option value="">{{ __('profile.select_order') }}</option>
                                            @foreach ($orders as $o)
                                                <option value="{{ $o->order_id }}">{{ $o->order_id }}</option>
                                            @endforeach
                                        </select>
                                        @error('selectedOrder')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>



                                    {{-- ORDER ITEMS --}}
                                    @if (!empty($orderItems))
                                        <div class="mb-3">
                                            <label class="fw-bold">{{ __('profile.order_products') }}</label>

                                            <table class="table align-middle">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('profile.select') }}</th>
                                                        <th>{{ __('profile.products_list') }}</th>
                                                        <th>{{ __('profile.return_qty') }}</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @foreach ($orderItems as $item)
                                                        <tr>
                                                            <td>
                                                                <input type="checkbox" value="{{ $item->id }}"
                                                                    wire:model="selectedProducts">
                                                            </td>

                                                            <td>{{ $item->product->name }}</td>

                                                            <td>
                                                                <input type="number" min="0"
                                                                    max="{{ $item->quantity }}" class="form-control"
                                                                    wire:model="quantities.{{ $item->id }}">
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>

                                            @error('selectedProducts')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    @endif



                                    {{-- IMAGE --}}
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('profile.upload_image') }}</label>
                                        <input type="file" class="form-control" wire:model="attachment">
                                        @error('attachment')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    {{-- ADDRESS --}}
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('profile.return_address') }}</label>
                                        <textarea class="form-control" rows="2" wire:model.defer="return_address"></textarea>
                                        @error('return_address')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>


                                    {{-- MESSAGE --}}
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('profile.reason') }}</label>
                                        <textarea class="form-control" rows="3" wire:model.defer="message"></textarea>
                                    </div>


                                    {{-- SUBMIT --}}
                                    <button type="submit" class="shop-btn">
                                        {{ __('profile.submit_request') }}
                                    </button>

                                </form>

                            </div>
                        </div>
                    </div>




                </div>
            </div>
        </div>

    @endif

</div>
