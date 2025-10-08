<div class="col-md-4 col-lg-3">
    <div class="card chat-sidebar shadow-sm border-0 h-100 d-flex flex-column">
        <!-- Sidebar Header -->
        <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center py-3">
            <div class="d-flex align-items-center">
                <div class="avatar-circle-sm bg-white text-primary me-3">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <h6 class="mb-0 fw-bold">{{ Auth::user()->name }}</h6>
                    <small class="opacity-85">متصل الآن</small>
                </div>
            </div>
            <a href="{{ route('contacts.create') }}" class="btn btn-light btn-sm rounded-circle" title="إضافة جهة اتصال">
                <i class="bi bi-person-plus"></i>
            </a>
        </div>

        <!-- Search Bar -->
        <div class="p-3 border-bottom">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-0 rounded-start">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" class="form-control border-0 bg-light rounded-end"
                    placeholder="ابحث في المحادثات..." id="chatSearch">
            </div>
        </div>

        <!-- Contacts List -->
        <div class="contacts-list-container flex-grow-1">
            <div class="contacts-list" id="contactsList">
                @foreach ($users as $user)
                    @include('chats.partials.contact-item', ['user' => $user])
                @endforeach
            </div>
        </div>
    </div>
</div>
