<div class="card-header selectedUserHeader bg-light d-flex justify-content-between align-items-center py-3">
    <div class="d-flex align-items-center">
        <div class="avatar-circle bg-gradient-primary text-white me-3">
            {{ substr($selectedUser->name, 0, 1) }}
        </div>
        <div>
            <h6 class="mb-0 fw-bold">{{ $selectedUser->name }}</h6>
            <small class="text-muted d-flex align-items-center">
                <span class="online-dot bg-secondary me-1"></span>آفلاین
                {{ $selectedUser->phone }}
                @if ($isAutoAdded)
                    <span class="badge bg-warning ms-2">مضاف تلقائياً</span>
                @endif
            </small>
            <!-- Header Typing Indicator -->
            <div id="headerTypingIndicator" class="typing-status d-none align-items-center mt-1">
                <div class="typing-dots-small me-2">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <small class="text-primary">يكتب...</small>
            </div>
        </div>
    </div>

    @if ($isAutoAdded)
        @include('chats.partials.contact-dropdown')
    @else
        <div class="d-flex align-items-center">
            <span class="badge bg-secondary bg-opacity-10 text-secondary border-0">
                <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>غير متصل
            </span>
        </div>
    @endif
</div>
