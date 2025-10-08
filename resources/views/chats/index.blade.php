{{-- @extends('layouts.app')

@section('content')

    <head>
        <link rel="stylesheet" href="{{ asset('chat.css') }}">
    </head>
    <div class="container-fluid py-4 chat-container">
        <div class="row h-100">
            <!-- Kişi listesi - Sidebar -->
            <div class="col-md-4 col-lg-3">
                <div class="card chat-sidebar shadow-sm border-0 h-100">
                    <div
                        class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center py-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar-circle-sm bg-white text-primary me-3">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ Auth::user()->name }}</h6>
                                <small class="opacity-75">متصل الآن</small>
                            </div>
                        </div>
                        <a href="{{ route('contacts.create') }}" class="btn btn-light btn-sm rounded-circle"
                            title="إضافة جهة اتصال">
                            <i class="bi bi-person-plus"></i>
                        </a>
                    </div>

                    <div class="card-body p-0">
                        <!-- Arama Çubuğu -->
                        <div class="p-3 border-bottom">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-0">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" class="form-control border-0 bg-light"
                                    placeholder="ابحث في المحادثات..." id="chatSearch">
                            </div>
                        </div>

                        <!-- Kişi Listesi -->
                        <div class="contacts-list" id="contactsList"
                            style="max-height: calc(100vh - 200px); overflow-y: auto;">
                            @foreach ($users as $user)
                                @php
                                    $contact = Auth::user()->contacts()->where('contact_id', $user->id)->first();
                                    $isAutoAdded = $contact && $contact->status === 'auto_added';
                                    $unreadCount = Auth::user()
                                        ->messages()
                                        ->where('sender_id', $user->id)
                                        ->where('is_read', false)
                                        ->count();
                                    $isOnline = false;
                                @endphp

                                <a href="{{ route('chats.index', $user->id) }}"
                                    class="contact-item d-flex align-items-center p-3 border-bottom text-decoration-none
                  {{ $selectedUser && $selectedUser->id == $user->id ? 'active' : '' }}"
                                    data-user-id="{{ $user->id }}">
                                    <div class="position-relative me-3">
                                        <div class="avatar-circle bg-gradient-primary text-white">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        @if ($unreadCount > 0)
                                            <span
                                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                                {{ $unreadCount }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0 fw-bold text-dark">{{ $user->name }}</h6>
                                            <small class="text-muted message-time">
                                                @if ($isOnline)
                                                    <span class="online-dot bg-success me-1"></span>آونلاین
                                                @else
                                                    {{ $user->last_seen ? $user->last_seen->diffForHumans() : 'آوفلاین' }}
                                                @endif
                                            </small>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted text-truncate me-2">{{ $user->phone }}</small>
                                            <div class="d-flex align-items-center">
                                                <!-- Contact Typing Indicator -->
                                                <div id="contact-typing-{{ $user->id }}"
                                                    class="contact-typing-indicator d-none align-items-center me-2">
                                                    <div class="typing-dots-small me-1">
                                                        <span></span>
                                                        <span></span>
                                                        <span></span>
                                                    </div>
                                                    <small class="text-primary">يكتب...</small>
                                                </div>

                                                @if ($isAutoAdded)
                                                    <span
                                                        class="badge bg-warning bg-opacity-20 text-warning border-0 py-1 px-2"
                                                        style="font-size: 0.7rem;">
                                                        <i class="bi bi-star-fill me-1"></i>جديد
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sohbet Alanı -->
            <div class="col-md-8 col-lg-9">
                @if ($selectedUser)
                    @php
                        $currentContact = Auth::user()->contacts()->where('contact_id', $selectedUser->id)->first();
                        $isAutoAdded = $currentContact && $currentContact->status === 'auto_added';
                        $isOnline = false;
                    @endphp

                    <div class="card chat-area shadow-sm border-0 h-100 d-flex flex-column">
                        <!-- Sohbet Başlığı -->
                        <div
                            class="card-header selectedUserHeader bg-light d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-gradient-primary text-white me-3">
                                    {{ substr($selectedUser->name, 0, 1) }}
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $selectedUser->name }}</h6>
                                    <small class="text-muted d-flex align-items-center">
                                        @if ($isOnline)
                                            <span class="online-dot bg-success me-1"></span>آنلاین
                                        @else
                                            <span class="online-dot bg-secondary me-1"></span>آفلاین
                                        @endif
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
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow">
                                        <li>
                                            <form action="{{ route('contacts.accept', $currentContact->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="dropdown-item text-success">
                                                    <i class="bi bi-check-circle me-2"></i>قبول والإضافة
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('contacts.block', $currentContact->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="bi bi-ban me-2"></i>حظر المستخدم
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li>
                                            <form action="{{ route('contacts.remove', $currentContact->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="dropdown-item text-warning">
                                                    <i class="bi bi-trash me-2"></i>إزالة من القائمة
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            @else
                                <div class="d-flex align-items-center">
                                    <span
                                        class="badge {{ $isOnline ? 'bg-success' : 'bg-secondary' }} bg-opacity-10 {{ $isOnline ? 'text-success' : 'text-secondary' }} border-0">
                                        <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>
                                        {{ $isOnline ? 'متصل' : 'غير متصل' }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Mesajlar Alanı -->
                        <div class="card-body chat-messages p-0 position-relative flex-grow-1">
                            <div id="chatMessages" class="h-100 p-3" style="overflow-y: auto;">
                                @foreach ($messages as $message)
                                    <div id="message-{{ $message->id }}" data-id="{{ $message->id }}"
                                        class="message {{ $message->sender_id == Auth::id() ? 'sent' : 'received' }} animate__animated animate__fadeInUp {{ $message->sender_id != Auth::id() && !$message->is_read ? 'unread' : '' }}">

                                        <div class="message-content">
                                            {{ $message->message }}
                                        </div>
                                        <div class="message-time">
                                            {{ $message->created_at->format('H:i') }}
                                            <span class="message-status">
                                                @if ($message->sender_id === Auth::id() && $message->is_read)
                                                    <i class="bi bi-check-all text-primary ms-1" title="تم القراءة"></i>
                                                @elseif($message->sender_id === Auth::id())
                                                    <i class="bi bi-check text-muted ms-1" title="تم الإرسال"></i>
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Chat Typing Indicator -->
                            <div class="typing-indicator d-none align-items-center px-3 py-2 bg-light">
                                <div class="typing-dots me-2">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                                <small class="text-muted">{{ $selectedUser->name }} يكتب...</small>
                            </div>
                        </div>

                        <!-- Mesaj Gönderme Formu -->
                        <div class="card-footer bg-light border-0 py-3">
                            <form id="messageForm" class="d-flex align-items-center">
                                @csrf
                                <input type="hidden" name="receiver_id" value="{{ $selectedUser->id }}"
                                    id="receiver_id">

                                <!-- Emoji ve Dosya Butonları -->
                                <div class="d-flex me-2">
                                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-circle me-1"
                                        title="إضافة ملف">
                                        <i class="bi bi-paperclip"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-circle"
                                        title="إضافة إيموجي">
                                        <i class="bi bi-emoji-smile"></i>
                                    </button>
                                </div>

                                <!-- Mesaj Input -->
                                <div class="flex-grow-1 me-2">
                                    <input type="text" name="message" class="form-control rounded-pill"
                                        placeholder="اكتب رسالة هنا..." required id="messageInput" autocomplete="off"
                                        maxlength="1000">
                                </div>

                                <!-- Gönder Butonu -->
                                <button type="submit"
                                    class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center"
                                    id="sendButton" style="width: 45px; height: 45px;">
                                    <i class="bi bi-send"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Boş Sohbet Ekranı -->
                    <div class="card shadow-sm border-0 h-100 d-flex align-items-center justify-content-center">
                        <div class="text-center text-muted py-5">
                            <div class="empty-chart-icon mb-4">
                                <i class="bi bi-chat-heart display-1 opacity-25"></i>
                            </div>
                            <h4 class="fw-light">مرحباً في الدردشة</h4>
                            <p class="mb-4">اختر محادثة من القائمة لبدء التحدث</p>
                            <a href="{{ route('contacts.create') }}" class="btn btn-primary rounded-pill px-4">
                                <i class="bi bi-person-plus me-2"></i>إضافة جهة اتصال جديدة
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Ses Dosyası -->
    <audio id="messageSound" preload="auto">
        <source src="{{ asset('notifications-sounds/message-coming.wav') }}" type="audio/mpeg">
    </audio>

    <audio id="goingMessageSound" preload="auto">
        <source src="{{ asset('notifications-sounds/message-going.mp3') }}" type="audio/mpeg">
    </audio>

    <!-- Pusher JS -->
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <script>
        class ChatApplication {
            constructor() {
                this.initializeElements();
                this.initializeVariables();
                this.initializePusher();
                this.initializeEventListeners();
                this.initializeOnlineStatus();
                this.initializeDropdownsAndForms();
                this.scrollToBottomOnLoad();
                this.initializeReadObserver();
                this.initializeScrollBasedReading();
                this.initializeVisibilityBasedReading();
                this.initializePageVisibilityHandler();
                this.initializeConnectionMonitoring();
                this.initializeOnlineStatuses();
            }

            initializePageVisibilityHandler() {
                document.addEventListener('visibilitychange', () => {
                    if (document.visibilityState === 'visible') {
                        console.log('Page became visible - reinitializing connection and checking messages');
                        this.reinitializeConnection();
                        setTimeout(() => {
                            this.syncAllMessages();
                        }, 500);
                    }
                });

                window.addEventListener('focus', () => {
                    console.log('Window focused - checking for updates');
                    setTimeout(() => {
                        this.checkConnection();
                        this.syncAllMessages();
                    }, 300);
                });
            }

            initializeConnectionMonitoring() {
                this.connectionMonitor = setInterval(() => {
                    this.checkConnection();
                }, 30000);

                if (this.pusher) {
                    this.pusher.connection.bind('state_change', (states) => {
                        console.log('Pusher connection state changed:', states.current);
                        if (states.current === 'connected') {
                            console.log('Pusher connected - syncing messages');
                            this.syncAllMessages();
                        }
                    });
                }
            }

            checkConnection() {
                if (!this.pusher || this.pusher.connection.state !== 'connected') {
                    console.log('Connection lost, reinitializing...');
                    this.reinitializeConnection();
                }
            }

            reinitializeConnection() {
                if (this.pusher) {
                    try {
                        this.pusher.disconnect();
                    } catch (e) {
                        console.log('Error disconnecting Pusher:', e);
                    }
                }

                setTimeout(() => {
                    this.initializePusher();
                    console.log('Pusher reinitialized');
                }, 1000);
            }

            async syncAllMessages() {
                if (!this.receiverId) return;

                try {
                    console.log('Syncing all messages for user:', this.receiverId);

                    const response = await fetch(`/chats/sync-messages/${this.receiverId}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': this.getCSRFToken()
                        }
                    });

                    if (response.ok) {
                        const data = await response.json();
                        console.log('Sync response:', data);

                        if (data.status === 'success') {
                            this.refreshChatMessages(data.messages);
                            console.log(
                                `Synced ${data.messages.length} messages, marked ${data.marked_message_ids.length} as read`
                            );
                        }
                    } else {
                        console.error('Sync failed:', response.status);
                        this.checkForMissedMessages();
                    }
                } catch (error) {
                    console.error('Sync error:', error);
                    this.checkForMissedMessages();
                }
            }

            refreshChatMessages(messages) {
                if (!this.chatMessages) return;

                this.chatMessages.innerHTML = '';

                messages.forEach(messageData => {
                    const type = messageData.sender_id == this.currentUserId ? 'sent' : 'received';
                    this.addMessageToChat(messageData, type, false);
                });

                this.scrollToBottom();

                setTimeout(() => {
                    this.markAllVisibleMessagesAsRead();
                }, 500);
            }

            async checkForMissedMessages() {
                if (!this.receiverId) return;

                try {
                    console.log('Checking for missed messages...');
                    const lastMessageId = this.getLastMessageId();
                    console.log('Last message ID:', lastMessageId);

                    const response = await fetch(
                        `/chats/get-messages/${this.receiverId}?check_missed=true&last_message_id=${lastMessageId}`, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': this.getCSRFToken()
                            }
                        });

                    if (response.ok) {
                        const data = await response.json();
                        console.log('Missed messages response:', data);

                        if (data.messages && data.messages.length > 0) {
                            console.log(`Found ${data.messages.length} missed messages`);
                            this.addMissedMessages(data.messages);
                        } else {
                            console.log('No missed messages found');
                        }
                    } else {
                        console.error('Failed to fetch missed messages:', response.status);
                    }
                } catch (error) {
                    console.error('Error checking for missed messages:', error);
                }
            }

            getLastMessageId() {
                if (!this.chatMessages) return 0;

                const messages = this.chatMessages.querySelectorAll('.message[data-id]');
                if (messages.length === 0) return 0;

                let lastId = 0;
                messages.forEach(msg => {
                    const id = parseInt(msg.dataset.id);
                    if (id > lastId) lastId = id;
                });

                return lastId;
            }

            addMissedMessages(messages) {
                let addedCount = 0;
                messages.forEach(messageData => {
                    if (!document.getElementById('message-' + messageData.id)) {
                        const type = messageData.sender_id == this.currentUserId ? 'sent' : 'received';
                        this.addMessageToChat(messageData, type);
                        addedCount++;

                        if (type === 'received') {
                            this.playMessageSound();
                        }
                    }
                });

                console.log(`Added ${addedCount} new messages`);

                setTimeout(() => {
                    this.markAllVisibleMessagesAsRead();
                    this.scrollToBottom();
                }, 300);
            }

            initializeReadObserver() {
                if (!this.chatMessages || !this.receiverId) {
                    console.log('Chat messages container not found, skipping read observer');
                    return;
                }

                if (this.readObserver) {
                    this.readObserver.disconnect();
                }

                this.readObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const msgId = entry.target.dataset.id;
                            const isReceivedMessage = entry.target.classList.contains('received');

                            if (msgId && isReceivedMessage && !entry.target.classList.contains(
                                    'marked-read')) {
                                console.log('IntersectionObserver: Marking received message as read:',
                                    msgId);
                                this.markAsRead(msgId);
                                entry.target.classList.add('marked-read');
                                entry.target.classList.remove('unread');
                            }
                        }
                    });
                }, {
                    threshold: 0.5,
                    rootMargin: '0px 0px -100px 0px'
                });

                this.observeReceivedMessages();
            }

            observeReceivedMessages() {
                if (!this.readObserver || !this.chatMessages) return;

                const receivedMessages = this.chatMessages.querySelectorAll('.message.received[data-id]');
                console.log(`Observing ${receivedMessages.length} received messages`);

                receivedMessages.forEach(msg => {
                    if (!msg.classList.contains('marked-read')) {
                        this.readObserver.observe(msg);
                    }
                });
            }

            initializeScrollBasedReading() {
                if (!this.chatMessages) return;

                let scrollTimer;
                this.chatMessages.addEventListener('scroll', () => {
                    clearTimeout(scrollTimer);
                    scrollTimer = setTimeout(() => {
                        this.markAllVisibleMessagesAsRead();
                    }, 100);
                });

                setTimeout(() => {
                    this.markAllVisibleMessagesAsRead();
                }, 1000);
            }

            markAllVisibleMessagesAsRead() {
                if (!this.chatMessages || !this.receiverId) {
                    console.log('Cannot mark messages as read: chat container or receiver ID missing');
                    return;
                }

                const messages = this.chatMessages.querySelectorAll('.message.received[data-id]');
                const unreadMessages = Array.from(messages).filter(msg =>
                    !msg.classList.contains('marked-read') && this.isElementInViewport(msg)
                );

                if (unreadMessages.length > 0) {
                    console.log(`Marking ${unreadMessages.length} visible messages as read`);

                    const messageIds = unreadMessages.map(msg => parseInt(msg.dataset.id)).filter(id => id);

                    if (messageIds.length > 0) {
                        this.markMultipleAsRead(messageIds);

                        unreadMessages.forEach(msg => {
                            msg.classList.add('marked-read');
                            msg.classList.remove('unread');
                        });
                    }
                }
            }

            async initializeOnlineStatuses() {
                try {
                    const response = await fetch('/chats/get-online-statuses', {
                        headers: {
                            'X-CSRF-TOKEN': this.getCSRFToken(),
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (response.ok) {
                        const data = await response.json();
                        if (data.status === 'success') {
                            data.online_users.forEach(userId => {
                                this.updateContactOnlineStatus(userId, true);
                            });
                            console.log('Initial online statuses loaded');
                        }
                    }
                } catch (error) {
                    console.error('Failed to load initial online statuses:', error);
                }
            }

            async markMultipleAsRead(messageIds) {
                try {
                    const response = await fetch('/chats/mark-multiple-read', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': this.getCSRFToken(),
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            message_ids: messageIds
                        })
                    });

                    if (response.ok) {
                        console.log(`Successfully marked ${messageIds.length} messages as read`);
                    } else {
                        console.error('Failed to mark multiple messages as read');
                    }
                } catch (error) {
                    console.error('Mark multiple as read error:', error);
                }
            }

            isElementInViewport(el) {
                if (!el || !this.chatMessages) return false;

                const rect = el.getBoundingClientRect();
                const containerRect = this.chatMessages.getBoundingClientRect();

                const visibleHeight = Math.min(rect.bottom, containerRect.bottom) - Math.max(rect.top, containerRect
                    .top);
                const elementHeight = rect.height;

                return (visibleHeight / elementHeight) >= 0.5;
            }

            initializeElements() {
                this.messageForm = document.getElementById('messageForm');
                this.chatMessages = document.getElementById('chatMessages');
                this.messageInput = document.getElementById('messageInput');
                this.sendButton = document.getElementById('sendButton');
                this.contactsList = document.getElementById('contactsList');
                this.chatSearch = document.getElementById('chatSearch');
                this.typingIndicator = document.querySelector('.typing-indicator');
                this.headerTypingIndicator = document.getElementById('headerTypingIndicator');
                this.messageSound = document.getElementById('messageSound');
                this.goingMessageSound = document.getElementById('goingMessageSound');

                this.receiverId = this.getMessageFormData('receiver_id');
                this.currentUserId = {{ Auth::id() }};

                console.log('Chat elements initialized', {
                    hasMessageForm: !!this.messageForm,
                    hasChatMessages: !!this.chatMessages,
                    receiverId: this.receiverId,
                    currentUserId: this.currentUserId
                });
            }

            initializeVariables() {
                this.typingTimer = null;
                this.TYPING_DELAY = 1000;
                this.isTyping = false;
                this.pusher = null;
                this.channel = null;
                this.onlineStatusChannel = null;
                this.markAsReadQueue = new Set();
                this.isProcessingQueue = false;
                this.readObserver = null;
                this.connectionMonitor = null;
            }

            initializePusher() {
                console.log('Initializing Pusher for user:', this.currentUserId);

                this.pusher = new Pusher('{{ config('broadcasting.connections.pusher.key') }}', {
                    cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
                    forceTLS: true,
                    authEndpoint: '/broadcasting/auth',
                    auth: {
                        headers: {
                            'X-CSRF-TOKEN': this.getCSRFToken()
                        }
                    },
                    enabledTransports: ['ws', 'wss']
                });

                this.pusher.connection.bind('state_change', (states) => {
                    console.log('Pusher connection state changed:', states.current);
                });

                this.pusher.connection.bind('connected', () => {
                    console.log('Pusher connected successfully');
                    this.setOnlineStatus();

                    if (this.receiverId) {
                        setTimeout(() => {
                            this.syncAllMessages();
                        }, 1000);
                    }
                });

                this.pusher.connection.bind('disconnected', () => {
                    console.log('Pusher disconnected');
                });

                this.channel = this.pusher.subscribe('private-familyChat.' + this.currentUserId);
                this.setupChatChannel();

                this.onlineStatusChannel = this.pusher.subscribe('online-status');
                this.setupOnlineStatusChannel();
            }

            setupOnlineStatusChannel() {
                this.onlineStatusChannel.bind('UserOnlineStatus', (data) => {
                    console.log('UserOnlineStatus event received:', data);
                    this.handleOnlineStatusUpdate(data);
                });

                this.onlineStatusChannel.bind('pusher:subscription_succeeded', () => {
                    console.log('Successfully subscribed to online-status channel');
                });
            }

            setupChatChannel() {
                this.channel.bind('pusher:subscription_succeeded', () => {
                    console.log('Successfully subscribed to channel: private-familyChat.' + this.currentUserId);
                });

                this.channel.bind('MessageSent', (data) => {
                    console.log('MessageSent event received:', data);
                    this.handleIncomingMessage(data);
                });

                this.channel.bind('MessageRead', (data) => {
                    console.log('MessageRead event received with data:', data);
                    this.handleMessageRead(data);
                });

                this.channel.bind('UserTyping', (data) => {
                    console.log('UserTyping event received:', data);
                    this.handleUserTyping(data);
                });

                this.channel.bind('pusher:subscription_error', (status) => {
                    console.error('Subscription error:', status);
                });
            }

            handleUserTyping(data) {
                console.log('Handling typing event:', data);

                const userId = parseInt(data.user_id);
                const isTyping = data.is_typing;

                if (this.receiverId && userId === parseInt(this.receiverId)) {
                    if (isTyping) {
                        this.typingIndicator.classList.remove('d-none');
                        this.headerTypingIndicator.classList.remove('d-none');
                        console.log('Showing typing indicators for selected user');
                    } else {
                        this.typingIndicator.classList.add('d-none');
                        this.headerTypingIndicator.classList.add('d-none');
                        console.log('Hiding typing indicators for selected user');
                    }
                }

                this.updateContactTypingIndicator(userId, isTyping);
            }

            updateContactTypingIndicator(userId, isTyping) {
                const contactTypingIndicator = document.getElementById(`contact-typing-${userId}`);

                if (contactTypingIndicator) {
                    if (isTyping) {
                        contactTypingIndicator.classList.remove('d-none');
                        console.log(`Showing typing indicator for contact: ${userId}`);
                    } else {
                        contactTypingIndicator.classList.add('d-none');
                        console.log(`Hiding typing indicator for contact: ${userId}`);
                    }
                } else {
                    console.log(`Contact typing indicator not found for user: ${userId}`);
                }
            }

            handleMessageRead(data) {
                console.log('Message read event received:', data);

                const messageElement = document.getElementById('message-' + data.message_id);

                if (!messageElement) {
                    console.warn('Message element not found for ID:', data.message_id);
                    return;
                }

                if (!messageElement.classList.contains('sent')) {
                    console.log('Message is not sent type, ignoring');
                    return;
                }

                const statusWrap = messageElement.querySelector('.message-status');
                if (statusWrap) {
                    console.log('Updating status to read for message:', data.message_id);
                    statusWrap.innerHTML = '<i class="bi bi-check-all text-primary ms-1" title="تم القراءة"></i>';

                    const content = messageElement.querySelector('.message-content');
                    if (content) {
                        content.style.backgroundColor = '#f0f8ff';
                        setTimeout(() => {
                            content.style.backgroundColor = '';
                        }, 1000);
                    }
                } else {
                    console.warn('Status wrap not found in message:', data.message_id);
                }
            }

            handleOnlineStatusUpdate(data) {
                console.log('Online status update received:', data);

                const userId = parseInt(data.user_id);
                const isOnline = data.is_online;

                this.updateContactOnlineStatus(userId, isOnline);

                if (this.receiverId && userId === parseInt(this.receiverId)) {
                    this.updateHeaderOnlineStatus(isOnline);
                }
            }

            updateContactOnlineStatus(userId, isOnline) {
                const contactItem = document.querySelector(`.contact-item[data-user-id="${userId}"]`);

                if (contactItem) {
                    const onlineDot = contactItem.querySelector('.online-dot');
                    const messageTime = contactItem.querySelector('.message-time');

                    if (onlineDot && messageTime) {
                        if (isOnline) {
                            onlineDot.className = 'online-dot bg-success me-1';
                            messageTime.innerHTML = '<span class="online-dot bg-success me-1"></span>آنلاین';
                        } else {
                            onlineDot.className = 'online-dot bg-secondary me-1';
                            messageTime.innerHTML = '<span class="online-dot bg-secondary me-1"></span>آفلاین';
                        }
                    }

                    console.log(`Updated online status for contact ${userId}: ${isOnline ? 'online' : 'offline'}`);
                } else {
                    console.log(`Contact item not found for user: ${userId}`);
                }
            }

            updateHeaderOnlineStatus(isOnline) {
                const headerOnlineDot = document.querySelector('.selectedUserHeader .online-dot');
                const headerStatusText = document.querySelector('.selectedUserHeader .text-muted');
                const headerBadge = document.querySelector('.selectedUserHeader .badge');

                if (headerOnlineDot && headerStatusText) {
                    if (isOnline) {
                        headerOnlineDot.className = 'online-dot bg-success me-1';
                        const currentHtml = headerStatusText.innerHTML;
                        const newHtml = currentHtml.replace(
                            /<span class="online-dot[^>]*><\/span>(آنلاین|آفلاین)/,
                            '<span class="online-dot bg-success me-1"></span>آنلاین'
                        );
                        headerStatusText.innerHTML = newHtml;
                    } else {
                        headerOnlineDot.className = 'online-dot bg-secondary me-1';
                        const currentHtml = headerStatusText.innerHTML;
                        const newHtml = currentHtml.replace(
                            /<span class="online-dot[^>]*><\/span>(آنلاین|آفلاین)/,
                            '<span class="online-dot bg-secondary me-1"></span>آفلاین'
                        );
                        headerStatusText.innerHTML = newHtml;
                    }
                }

                if (headerBadge) {
                    if (isOnline) {
                        headerBadge.className = 'badge bg-success bg-opacity-10 text-success border-0';
                        headerBadge.innerHTML = '<i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>متصل';
                    } else {
                        headerBadge.className = 'badge bg-secondary bg-opacity-10 text-secondary border-0';
                        headerBadge.innerHTML =
                            '<i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>غير متصل';
                    }
                }

                console.log(`Updated header online status: ${isOnline ? 'online' : 'offline'}`);
            }

            initializeEventListeners() {
                if (this.messageForm) {
                    this.messageForm.addEventListener('submit', (e) => this.handleMessageSend(e));
                }

                if (this.messageInput) {
                    this.messageInput.addEventListener('input', () => this.handleTyping());
                    this.messageInput.addEventListener('keypress', (e) => this.handleKeyPress(e));
                    this.messageInput.addEventListener('blur', () => this.handleInputBlur());
                    this.messageInput.addEventListener('focus', () => {
                        this.setOnlineStatus();
                    });
                }

                if (this.chatSearch) {
                    this.chatSearch.addEventListener('input', (e) => this.handleSearch(e));
                }

                document.addEventListener('visibilitychange', () => {
                    if (document.visibilityState === 'visible') {
                        this.setOnlineStatus();
                    } else {
                        this.setOfflineStatus();
                    }
                });

                window.addEventListener('beforeunload', () => this.setOfflineStatus());
                window.addEventListener('pagehide', () => this.setOfflineStatus());

                window.addEventListener('focus', () => {
                    this.setOnlineStatus();
                });

                window.addEventListener('blur', () => {
                    // Optional: Handle window blur if needed
                });
            }

            handleTyping() {
                if (!this.isTyping) {
                    this.isTyping = true;
                    this.sendTypingStatus(true);
                }

                clearTimeout(this.typingTimer);
                this.typingTimer = setTimeout(() => {
                    this.isTyping = false;
                    this.sendTypingStatus(false);
                }, this.TYPING_DELAY);
            }

            handleInputBlur() {
                if (this.isTyping) {
                    this.isTyping = false;
                    this.sendTypingStatus(false);
                    clearTimeout(this.typingTimer);
                }
            }

            async sendTypingStatus(isTyping) {
                try {
                    await fetch('/chats/typing', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': this.getCSRFToken(),
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            receiver_id: this.receiverId,
                            is_typing: isTyping
                        })
                    });
                    console.log('Typing status sent:', isTyping);
                } catch (error) {
                    console.error('Typing status update failed:', error);
                }
            }

            initializeOnlineStatus() {
                this.setOnlineStatus();
            }

            initializeDropdownsAndForms() {
                const dropdownButtons = document.querySelectorAll('.dropdown-toggle');
                dropdownButtons.forEach(button => {
                    button.addEventListener('click', function(e) {
                        e.stopPropagation();
                    });
                });

                this.initializeConfirmationDialogs();
            }

            initializeConfirmationDialogs() {
                const blockForms = document.querySelectorAll('form[action*="block"]');
                blockForms.forEach(form => {
                    form.addEventListener('submit', (e) => {
                        if (!confirm(
                                'هل أنت متأكد من أنك تريد حظر هذا المستخدم؟ لن تتمكن من رؤية رسائله بعد الآن.'
                            )) {
                            e.preventDefault();
                        }
                    });
                });

                const removeForms = document.querySelectorAll('form[action*="remove"]');
                removeForms.forEach(form => {
                    form.addEventListener('submit', (e) => {
                        if (!confirm('هل أنت متأكد من أنك تريد إزالة هذا المستخدم؟')) {
                            e.preventDefault();
                        }
                    });
                });
            }

            scrollToBottomOnLoad() {
                if (this.chatMessages) {
                    setTimeout(() => {
                        this.chatMessages.scrollTop = this.chatMessages.scrollHeight;
                        console.log('Scrolled to bottom on load');
                    }, 200);

                    setTimeout(() => {
                        this.initializeReadObserver();
                    }, 500);
                }
            }

            async setOnlineStatus() {
                try {
                    const response = await fetch('/chats/online-status', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': this.getCSRFToken(),
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            is_online: true
                        })
                    });

                    if (response.ok) {
                        console.log('Online status updated successfully');
                    } else {
                        console.error('Failed to update online status');
                    // Retry after 2 seconds
                    setTimeout(() => this.setOnlineStatus(), 2000);
                    }
                } catch (error) {
                    console.error('Online status update failed:', error);
                    // Retry after 2 seconds
                    setTimeout(() => this.setOnlineStatus(), 2000);
                }
            }

            async setOfflineStatus() {
                try {
                    // Clear connection monitor
                    if (this.connectionMonitor) {
                        clearInterval(this.connectionMonitor);
                    }

                    // Use sync XHR for maximum reliability
                    this.sendOfflineStatusSync();

                    console.log('Offline status update initiated');
                } catch (error) {
                    console.error('Offline status update failed:', error);
                    // Final attempt with sync XHR
                    this.sendOfflineStatusSync();
                }
            }

            sendOfflineStatusSync() {
                try {
                    const csrfToken = this.getCSRFToken();
                    const xhr = new XMLHttpRequest();

                    // Use sync request for maximum reliability during page unload
                    xhr.open('POST', '/chats/offline-status', false);
                    xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
                    xhr.setRequestHeader('Content-Type', 'application/json');
                    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

                    xhr.send(JSON.stringify({}));

                    if (xhr.status === 200) {
                        console.log('Offline status sent successfully via sync XHR');
                    } else {
                        console.error('Sync XHR failed with status:', xhr.status);
                    }
                } catch (e) {
                    console.error('Sync XHR also failed:', e);
                    // Last resort: try beacon without CSRF (if your endpoint allows it)
                    this.sendOfflineStatusBeacon();
                }
            }

            sendOfflineStatusBeacon() {
                try {
                    // Create FormData for beacon (more reliable than JSON with beacon)
                    const formData = new FormData();
                    formData.append('_token', this.getCSRFToken());

                    const success = navigator.sendBeacon('/chats/offline-status', formData);

                    if (success) {
                        console.log('Offline status sent via beacon (fallback)');
                    } else {
                        console.error('Beacon also failed');
                    }
                } catch (beaconError) {
                    console.error('Beacon failed:', beaconError);
                }
            }

            async handleMessageSend(e) {
                e.preventDefault();

                const messageText = this.messageInput.value.trim();
                if (!messageText) {
                    return;
                }

                this.disableSendButton();

                const tempMessage = this.createTempMessage(messageText);
                this.clearMessageInput();

                try {
                    const response = await fetch('{{ route('chats.send') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': this.getCSRFToken(),
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            receiver_id: this.receiverId,
                            message: messageText
                        })
                    });

                    const data = await response.json();

                    if (data.status === 'success') {
                        this.removeTempMessage(tempMessage.id);
                        this.addMessageToChat(data.message, 'sent');
                        this.playGoingMessageSound();
                    } else {
                        throw new Error(data.message || 'Failed to send message');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.removeTempMessage(tempMessage.id);
                    this.restoreMessageInput(messageText);
                } finally {
                    this.enableSendButton();
                }
            }

            handleIncomingMessage(data) {
                console.log('New message received:', data);

                if (data.message.sender_id == this.receiverId) {
                    this.addMessageToChat(data.message, 'received');
                    this.playMessageSound();

                    setTimeout(() => {
                        this.markAllVisibleMessagesAsRead();
                    }, 300);
                }

                this.updateContactList(data.contact, data.message);
            }

            handleKeyPress(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    this.handleMessageSend(e);
                }
            }

            handleSearch(e) {
                const searchTerm = e.target.value.toLowerCase();
                const contactItems = this.contactsList.querySelectorAll('.contact-item');

                contactItems.forEach(item => {
                    const userName = item.querySelector('h6').textContent.toLowerCase();
                    const userPhone = item.querySelector('small').textContent.toLowerCase();

                    if (userName.includes(searchTerm) || userPhone.includes(searchTerm)) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                });
            }

            updateContactList(contactData, messageData) {
                if (!contactData || !contactData.user) return;

                const existingContact = this.contactsList.querySelector(
                    `[data-user-id="${contactData.user.id}"]`);

                if (!existingContact) {
                    const newContactHTML = this.generateContactHTML(contactData.user, true);
                    this.contactsList.insertAdjacentHTML('afterbegin', newContactHTML);
                }
            }

            generateContactHTML(user, isNew = false) {
                return `
            <a href="{{ route('chats.index', '') }}/${user.id}"
               class="contact-item d-flex align-items-center p-3 border-bottom text-decoration-none"
               data-user-id="${user.id}">
                <div class="position-relative me-3">
                    <div class="avatar-circle bg-gradient-primary text-white">
                        ${user.name.charAt(0)}
                    </div>
                    ${isNew ? '<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">1</span>' : ''}
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-dark">${user.name}</h6>
                        <small class="text-muted message-time">الآن</small>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted text-truncate me-2">${user.phone}</small>
                        ${isNew ? `
                            <span class="badge bg-warning bg-opacity-20 text-warning border-0 py-1 px-2"
                                  style="font-size: 0.7rem;">
                                <i class="bi bi-star-fill me-1"></i>جديد
                            </span>
                        ` : ''}
                    </div>
                </div>
            </a>
        `;
            }

            async markAsRead(messageId) {
                if (this.markAsReadQueue.has(messageId)) {
                    return;
                }

                this.markAsReadQueue.add(messageId);

                try {
                    console.log('Attempting to mark message as read:', messageId, 'for user:', this.currentUserId);

                    const response = await fetch(`/messages/${messageId}/read`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': this.getCSRFToken(),
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            _token: this.getCSRFToken()
                        })
                    });

                    console.log('Mark as read response status:', response.status);

                    if (response.ok) {
                        console.log('Message marked as read successfully');
                        this.markAsReadQueue.delete(messageId);
                    } else {
                        const errorData = await response.json();
                        console.error('Mark as read failed:', errorData);
                        this.markAsReadQueue.delete(messageId);
                    }
                } catch (error) {
                    console.error('Mark as read error:', error);
                    this.markAsReadQueue.delete(messageId);
                }
            }

            addMessageToChat(messageData, type, animate = true) {
                const messageElement = document.createElement('div');
                messageElement.className =
                    `message ${type} ${animate ? 'animate__animated animate__fadeInUp' : ''}`;
                messageElement.id = 'message-' + messageData.id;
                messageElement.setAttribute('data-id', messageData.id);

                if (type === 'received' && !messageData.is_read) {
                    messageElement.classList.add('unread');
                }

                const time = new Date(messageData.created_at).toLocaleTimeString('ar-EG', {
                    hour: '2-digit',
                    minute: '2-digit'
                });

                let statusIconHtml = '';
                if (type === 'sent') {
                    const isRead = !!messageData.is_read;
                    statusIconHtml = isRead ?
                        '<i class="bi bi-check-all text-primary ms-1" title="تم القراءة"></i>' :
                        '<i class="bi bi-check text-muted ms-1" title="تم الإرسال"></i>';
                }

                messageElement.innerHTML = `
                    <div class="message-content">${this.escapeHtml(messageData.message)}</div>
                    <div class="message-time">
                        ${time}
                        <span class="message-status">${statusIconHtml}</span>
                    </div>
                `;

                this.chatMessages.appendChild(messageElement);
                this.scrollToBottom();

                if (type === 'received') {
                    setTimeout(() => {
                        if (this.readObserver) {
                            if (!messageElement.classList.contains('marked-read')) {
                                this.readObserver.observe(messageElement);
                            }
                        }

                        if (this.isElementInViewport(messageElement) && !messageElement.classList.contains('marked-read')) {
                            this.markAsRead(messageData.id);
                            messageElement.classList.add('marked-read');
                            messageElement.classList.remove('unread');
                        }
                    }, 400);
                }
            }

            playMessageSound() {
                if (this.messageSound) {
                    this.messageSound.currentTime = 0;
                    this.messageSound.play().catch(e => console.log('Audio play failed:', e));
                }
            }

            playGoingMessageSound() {
                if (this.goingMessageSound) {
                    this.goingMessageSound.currentTime = 0;
                    this.goingMessageSound.play().catch(e => console.log('Audio play failed:', e));
                }
            }

            scrollToBottom() {
                if (!this.chatMessages) return;

                setTimeout(() => {
                    this.chatMessages.scrollTo({
                        top: this.chatMessages.scrollHeight,
                        behavior: 'smooth'
                    });
                }, 100);
            }

            escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }

            getCSRFToken() {
                return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            }

            getMessageFormData(fieldName) {
                const input = document.querySelector(`input[name="${fieldName}"]`);
                return input ? input.value : null;
            }

            createTempMessage(text) {
                const tempId = 'temp-' + Date.now();
                const tempElement = document.createElement('div');
                tempElement.className = 'message sent temp-message';
                tempElement.id = tempId;
                tempElement.innerHTML = `
                    <div class="message-content">${this.escapeHtml(text)}</div>
                    <div class="message-time">
                        ${new Date().toLocaleTimeString('ar-EG', {hour: '2-digit', minute: '2-digit'})}
                        <span class="message-status"><i class="bi bi-clock text-muted ms-1" title="جاري الإرسال"></i></span>
                    </div>
                `;
                this.chatMessages.appendChild(tempElement);
                this.scrollToBottom();

                return {
                    id: tempId,
                    sender_id: this.currentUserId,
                    message: text,
                    created_at: new Date().toISOString(),
                    is_read: false
                };
            }

            removeTempMessage(messageId) {
                const element = document.getElementById(messageId);
                if (element) element.remove();
            }

            disableSendButton() {
                this.sendButton.disabled = true;
                this.sendButton.innerHTML = '<i class="bi bi-hourglass"></i>';
            }

            enableSendButton() {
                this.sendButton.disabled = false;
                this.sendButton.innerHTML = '<i class="bi bi-send"></i>';
            }

            clearMessageInput() {
                this.messageInput.value = '';
            }

            restoreMessageInput(text) {
                this.messageInput.value = text;
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('chatMessages') || document.getElementById('contactsList')) {
                window.chatApp = new ChatApplication();
            }
        });
    </script>

    <style>
        /* Gerekli CSS stilleri burada kalacak */
    </style>
@endsection --}}



@extends('layouts.app')

@section('content')
    @include('chats.partials.styles')

    <div class="container-fluid py-3 chat-container"
         data-current-user-id="{{ Auth::id() }}"
         data-pusher-key="{{ config('broadcasting.connections.pusher.key') }}"
         data-pusher-cluster="{{ config('broadcasting.connections.pusher.options.cluster') }}">
        <div class="row h-100 g-0">
            <!-- Sidebar -->
            @include('chats.partials.sidebar')

            <!-- Chat Area -->
            @include('chats.partials.chat-area')
        </div>
    </div>

    <!-- Audio Files -->
    @include('chats.partials.audio')

    <!-- External Dependencies -->
    @include('chats.partials.dependencies')

    <!-- Main Chat JavaScript -->
    <script src="{{ asset('js/chat.js') }}"></script>
@endsection
