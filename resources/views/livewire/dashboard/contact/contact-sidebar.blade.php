<div>
    <div class="form-group text-center">
        <!-- Dropup Button -->
        <div class="btn-group dropup w-100">
            <button class="btn btn-danger btn-block dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="ft-mail"></i> {{ __('dashboard.actions')}}
            </button>
            <div class="dropdown-menu w-100 text-center" >
                <a wire:click.prevent="markAllAsRead" href="#" class="dropdown-item" style="text-align: justify;">
                    <i class="ft-trash-2"></i> {{ __('dashboard.mark_all_as_read')}}
                </a>
                <a wire:click.prevent="deleteAllReadContacts" href="#" class="dropdown-item" style="text-align: justify;">
                    <i class="ft-trash-2"></i>  {{ __('dashboard.delete_all_read_contacts')}}
                </a>
                <a wire:click.prevent="deleteAllAnswereContacts" href="#" class="dropdown-item" style="text-align: justify;">
                    <i class="ft-trash-2"></i>  {{ __('dashboard.delete_all_answer_contacts')}}
                </a>
            </div>
        </div>
    </div>

    <h6 class="text-muted font-weight-bold"> {{ __('dashboard.messages')}}
</h6>
    <div class="list-group">
        <a wire:click.prevent="selectScreen('inbox')" href="#" class="list-group-item {{ $screen == 'inbox' ? 'active' : '' }} border-0">
            <i class="ft-inbox mr-1"></i> {{ __('dashboard.inbox')}} <span class="badge badge-secondary float-right">{{ $inboxCount }}</span>
        </a>
        <a wire:click.prevent="selectScreen('readed')" href="#" class="list-group-item {{ $screen == 'readed' ? 'active' : '' }} border-0">
            <i class="la la-paper-plane-o mr-1"></i> {{ __('dashboard.read')}} <span class="badge badge-secondary float-right">{{ $readedCount }}</span>
        </a>
        <a wire:click.prevent="selectScreen('answered')" href="#" class="list-group-item {{ $screen == 'answered' ? 'active' : '' }} border-0">
            <i class="ft-file mr-1"></i> {{ __('dashboard.answer')}} <span class="badge badge-secondary float-right">{{ $answeredCount }}</span>
        </a>
        <a wire:click.prevent="selectScreen('trashed')" href="#" class="list-group-item {{ $screen == 'trashed' ? 'active' : '' }} border-0">
            <i class="ft-trash-2 mr-1"></i>  {{ __('dashboard.trash')}}  <span class="badge badge-secondary float-right">{{ $trashedCount }}</span>
        </a>
    </div>
</div>
