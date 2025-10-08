@php
    $currentContact = Auth::user()->contacts()->where('contact_id', $selectedUser->id)->first();
    $isAutoAdded = $currentContact && $currentContact->status === 'auto_added';
@endphp

<div class="card chat-area shadow-sm border-0 h-100 d-flex flex-column">
    <!-- Chat Header -->
    @include('chats.partials.chat-header')

    <!-- Messages Area -->
    @include('chats.partials.messages-area')

    <!-- Message Form -->
    @include('chats.partials.message-form')
</div>
