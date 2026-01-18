<div class="form-group">
    <div class="form-group">
    @can('users.changeStatus')
        <button user-id="{{ $user->id }}" type="button"
            class="manage_user_status btn btn-outline-info">
            {{ __('dashboard.status_management') }}
            @if ($user->is_active == 1)
                <i class="la la-check-square"></i>
            @else
                <i class="la la-stop"></i>
            @endif
        </button>
    @endcan
</div>

</div>
