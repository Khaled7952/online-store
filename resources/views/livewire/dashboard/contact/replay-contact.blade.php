<div>
    <!-- Modal -->
    <div class="modal fade" id="replayContactModal" tabindex="-1" role="dialog"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content shadow-lg">

                <!-- Header -->
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-envelope"></i> {{ __('dashboard.replay_contact') }}
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <!-- Body -->
                <div class="modal-body">
                    <form wire:submit.prevent="replayContact" class="form">

                        <input type="hidden" wire:model="id">

                        <!-- Email -->
                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> {{ __('dashboard.email') }}</label>
                            <input readonly wire:model="email"
                                   class="form-control bg-light border-0" type="email">
                        </div>

                        <!-- Phone -->
                        <div class="form-group">
                            <label><i class="fas fa-phone"></i> {{ __('dashboard.phone') }}</label>
                            <input readonly wire:model="phone"
                                   class="form-control bg-light border-0" type="text">
                        </div>

                        <!-- Admin Reply Textarea -->
                        <div class="form-group">
                            <label><i class="fas fa-comment-dots"></i> {{ __('dashboard.replay_message') }}</label>

                            <textarea rows="4" wire:model="replayMessage"
                                      class="form-control border-primary"
                                      @if($contact && $contact->admin_reply) readonly @endif></textarea>
                        </div>

                </div>

                <!-- Footer -->
                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> {{ __('dashboard.close') }}
                    </button>

                    @if(!$contact || !$contact->admin_reply)
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-paper-plane"></i> {{ __('dashboard.send') }}
                        </button>
                    @endif

                </div>

                </form>
            </div>
        </div>
    </div>
</div>

@script
<script>
    Livewire.on('luanch-replay-contact-modal', () => {
        $('#replayContactModal').modal('show');
    });

    Livewire.on('close-modal', () => {
        $('#replayContactModal').modal('hide');
    });
</script>
@endscript
