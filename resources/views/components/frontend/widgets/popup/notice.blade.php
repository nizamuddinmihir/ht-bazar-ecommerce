
<div class="modal notification-modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content m-3 m-lg-0 rounded-3">
            <div class="notification-header rounded-top">
                <button type="button" class="btn-close opacity-100 " data-bs-dismiss="modal" aria-label="Close"><i class="fas fa-xmark"></i></button>
            </div>
            <div class="modal-body rounded-bottom">
                {{-- <h5 class="notification-title fs-2 fw-semibold text-capitalize mb-3">New Notification System</h5> --}}
                <p class="notification-text mb-4">
                    {!! customSection(\Modules\Section\Enums\Type::HOME_PAGE_NOTICE, 'description') !!}
                </p>
            </div>
        </div>
    </div>
</div>


@push('scripts')
<script>
    window.onload = function() {
        // Check if the modal has already been shown
        if (!localStorage.getItem('notificationModalShown')) {
            setTimeout(function() {
                const notificationModal = new bootstrap.Modal(document.getElementById('notificationModal'));
                notificationModal.show();

                // Add an event listener to set the flag when the modal is closed
                const modalElement = document.getElementById('notificationModal');
                modalElement.addEventListener('hidden.bs.modal', function() {
                    localStorage.setItem('notificationModalShown', 'true'); // Set flag in localStorage
                });
            }, 3000); // Show after 3 seconds
        }
    };
</script>
@endpush