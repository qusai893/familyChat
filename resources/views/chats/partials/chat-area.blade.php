<div class="col-md-8 col-lg-9">
    @if ($selectedUser)
        @include('chats.partials.active-chat')
    @else
        @include('chats.partials.empty-chat')
    @endif
</div>
