@php
    $contact = Auth::user()->contacts()->where('contact_id', $user->id)->first();
    $isAutoAdded = $contact && $contact->status === 'auto_added';
    $unreadCount = Auth::user()->messages()->where('sender_id', $user->id)->where('is_read', false)->count();
@endphp

<a href="{{ route('chats.index', $user->id) }}"
   class="contact-item d-flex align-items-center text-decoration-none {{ $selectedUser && $selectedUser->id == $user->id ? 'active' : '' }}"
   data-user-id="{{ $user->id }}">

    <div class="position-relative me-3">
        <div class="avatar-circle bg-gradient-primary text-white">
            {{ substr($user->name, 0, 1) }}
        </div>
        @if ($unreadCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $unreadCount }}
            </span>
        @endif
    </div>

    <div class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <h6 class="mb-0 fw-bold text-dark">{{ $user->name }}</h6>
            <small class="text-muted message-time">
                <span class="online-dot bg-secondary me-1"></span>
                {{ $user->last_seen ? $user->last_seen->diffForHumans() : 'آوفلاین' }}
            </small>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted text-truncate me-2">{{ $user->phone }}</small>
            <div class="d-flex align-items-center">
                <!-- Contact Typing Indicator -->
                <div id="contact-typing-{{ $user->id }}" class="contact-typing-indicator d-none align-items-center me-2">
                    <div class="typing-dots-small me-1">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <small class="text-primary fw-bold">يكتب</small>
                </div>

                @if ($isAutoAdded)
                    <span class="badge bg-warning bg-opacity-20 text-warning border-0 py-1 px-2" style="font-size: 0.7rem;">
                        <i class="bi bi-star-fill me-1"></i>جديد
                    </span>
                @endif
            </div>
        </div>
    </div>
</a>
