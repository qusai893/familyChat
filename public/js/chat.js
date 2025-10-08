// Configuration
const CONFIG = {
    TYPING_DELAY: 1000,
    CONNECTION_CHECK_INTERVAL: 30000,
    SCROLL_DEBOUNCE: 100,
    MESSAGE_SYNC_DELAY: 500
};

// Core Chat Application
class ChatApplication {
    constructor() {
        this.modules = {};
        this.initialize();
    }

    initialize() {
        this.initializeModules();
        this.setupEventListeners();
        this.start();
    }

    initializeModules() {
        this.modules = {
            elements: new ElementManager(),
            pusher: new PusherManager(this),
            messaging: new MessagingManager(this),
            reading: new ReadingManager(this),
            status: new StatusManager(this),
            connection: new ConnectionManager(this),
            ui: new UIManager(this)
        };
    }

    setupEventListeners() {
        document.addEventListener('DOMContentLoaded', () => {
            if (this.modules.elements.isChatPage()) {
                this.start();
            }
        });
    }

    start() {
        Object.values(this.modules).forEach(module => {
            if (typeof module.initialize === 'function') {
                module.initialize();
            }
        });
    }

    getModule(name) {
        return this.modules[name];
    }
}

// Element Management
class ElementManager {
    constructor() {
        this.elements = {};
    }

    initialize() {
        this.cacheElements();
    }

    cacheElements() {
        const container = document.querySelector('.chat-container');
        this.elements = {
            messageForm: document.getElementById('messageForm'),
            chatMessages: document.getElementById('chatMessages'),
            messageInput: document.getElementById('messageInput'),
            sendButton: document.getElementById('sendButton'),
            contactsList: document.getElementById('contactsList'),
            chatSearch: document.getElementById('chatSearch'),
            typingIndicator: document.querySelector('.typing-indicator'),
            headerTypingIndicator: document.getElementById('headerTypingIndicator'),
            messageSound: document.getElementById('messageSound'),
            goingMessageSound: document.getElementById('goingMessageSound'),
            receiverId: document.querySelector('input[name="receiver_id"]')?.value,
            currentUserId: container?.dataset?.currentUserId,
            pusherKey: container?.dataset?.pusherKey,
            pusherCluster: container?.dataset?.pusherCluster
        };
    }

    get(elementName) {
        return this.elements[elementName];
    }

    isChatPage() {
        return !!(this.elements.chatMessages || this.elements.contactsList);
    }
}

// Pusher Management
class PusherManager {
    constructor(app) {
        this.app = app;
        this.pusher = null;
        this.channel = null;
        this.onlineStatusChannel = null;
    }

    initialize() {
        if (!this.app.getModule('elements').get('currentUserId')) return;

        this.initializePusher();
        this.setupChannels();
    }

    initializePusher() {
        const elements = this.app.getModule('elements');
        const config = {
            cluster: elements.get('pusherCluster'),
            forceTLS: true,
            authEndpoint: '/broadcasting/auth',
            auth: {
                headers: {
                    'X-CSRF-TOKEN': this.getCSRFToken()
                }
            },
            enabledTransports: ['ws', 'wss']
        };

        this.pusher = new Pusher(elements.get('pusherKey'), config);
        this.setupConnectionEvents();
    }

    setupConnectionEvents() {
        this.pusher.connection.bind('connected', () => {
            console.log('Pusher connected successfully');
            this.app.getModule('status').setOnlineStatus();
        });

        this.pusher.connection.bind('disconnected', () => {
            console.log('Pusher disconnected');
        });

        this.pusher.connection.bind('error', (error) => {
            console.error('Pusher connection error:', error);
        });
    }

    setupChannels() {
        this.setupPrivateChannel();
        this.setupOnlineStatusChannel();
    }

    setupPrivateChannel() {
        const currentUserId = this.app.getModule('elements').get('currentUserId');
        this.channel = this.pusher.subscribe(`private-familyChat.${currentUserId}`);

        this.channel.bind('pusher:subscription_succeeded', () => {
            console.log('Successfully subscribed to private channel');
        });

        this.channel.bind('MessageSent', (data) => {
            this.app.getModule('messaging').handleIncomingMessage(data);
        });

        this.channel.bind('MessageRead', (data) => {
            this.app.getModule('messaging').handleMessageRead(data);
        });

        this.channel.bind('UserTyping', (data) => {
            this.app.getModule('messaging').handleUserTyping(data);
        });

        this.channel.bind('pusher:subscription_error', (status) => {
            console.error('Private channel subscription error:', status);
        });
    }

    setupOnlineStatusChannel() {
        this.onlineStatusChannel = this.pusher.subscribe('online-status');

        this.onlineStatusChannel.bind('pusher:subscription_succeeded', () => {
            console.log('Successfully subscribed to online-status channel');
        });

        this.onlineStatusChannel.bind('UserOnlineStatus', (data) => {
            this.app.getModule('status').handleOnlineStatusUpdate(data);
        });
    }

    getCSRFToken() {
        return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    }
}

// Messaging Management
class MessagingManager {
    constructor(app) {
        this.app = app;
        this.typingTimer = null;
        this.isTyping = false;
        this.markAsReadQueue = new Set();
    }

    initialize() {
        this.setupMessageHandlers();
    }

    setupMessageHandlers() {
        const elements = this.app.getModule('elements');
        const messageForm = elements.get('messageForm');
        const messageInput = elements.get('messageInput');

        if (messageForm) {
            messageForm.addEventListener('submit', (e) => this.handleMessageSend(e));
        }

        if (messageInput) {
            messageInput.addEventListener('input', () => this.handleTyping());
            messageInput.addEventListener('keypress', (e) => this.handleKeyPress(e));
            messageInput.addEventListener('blur', () => this.handleInputBlur());
        }
    }

    async handleMessageSend(e) {
        e.preventDefault();

        const elements = this.app.getModule('elements');
        const messageText = elements.get('messageInput').value.trim();

        if (!messageText) return;

        await this.sendMessage(messageText);
    }

    async sendMessage(messageText) {
        const elements = this.app.getModule('elements');
        const ui = this.app.getModule('ui');

        ui.disableSendButton();
        const tempMessage = this.createTempMessage(messageText);
        ui.clearMessageInput();

        try {
            const response = await fetch('/chats/send', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': this.getCSRFToken(),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    receiver_id: elements.get('receiverId'),
                    message: messageText
                })
            });

            const data = await response.json();

            if (data.status === 'success') {
                ui.removeTempMessage(tempMessage.id);
                this.addMessageToChat(data.message, 'sent');
                ui.playSound('going');
            } else {
                throw new Error(data.message || 'Failed to send message');
            }
        } catch (error) {
            console.error('Error:', error);
            ui.removeTempMessage(tempMessage.id);
            ui.restoreMessageInput(messageText);
        } finally {
            ui.enableSendButton();
        }
    }

    handleIncomingMessage(data) {
        console.log('New message received:', data);
        const elements = this.app.getModule('elements');

        if (data.message.sender_id == elements.get('receiverId')) {
            this.addMessageToChat(data.message, 'received');
            this.app.getModule('ui').playSound('incoming');
            this.app.getModule('reading').markVisibleMessagesAsRead();
        }

        // Update contact list if needed
        this.updateContactList(data.contact, data.message);
    }

    updateContactList(contactData, messageData) {
        if (!contactData || !contactData.user) return;

        const existingContact = this.app.getModule('elements').get('contactsList')
            .querySelector(`[data-user-id="${contactData.user.id}"]`);

        if (!existingContact) {
            const newContactHTML = this.generateContactHTML(contactData.user, true);
            this.app.getModule('elements').get('contactsList').insertAdjacentHTML('afterbegin', newContactHTML);
        }
    }

    generateContactHTML(user, isNew = false) {
        return `
            <a href="/chats/${user.id}"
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

    handleUserTyping(data) {
        console.log('User typing event:', data);
        const elements = this.app.getModule('elements');
        const userId = parseInt(data.user_id);
        const isTyping = data.is_typing;

        // Update typing indicators for selected user
        if (elements.get('receiverId') && userId === parseInt(elements.get('receiverId'))) {
            this.app.getModule('ui').toggleTypingIndicators(isTyping);
        }

        // Update contact typing indicator
        this.app.getModule('ui').updateContactTypingIndicator(userId, isTyping);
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
        }, CONFIG.TYPING_DELAY);
    }

    handleInputBlur() {
        if (this.isTyping) {
            this.isTyping = false;
            this.sendTypingStatus(false);
            clearTimeout(this.typingTimer);
        }
    }

    handleKeyPress(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            this.handleMessageSend(e);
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
                    receiver_id: this.app.getModule('elements').get('receiverId'),
                    is_typing: isTyping
                })
            });
        } catch (error) {
            console.error('Typing status update failed:', error);
        }
    }

    addMessageToChat(messageData, type, animate = true) {
        const messageElement = this.createMessageElement(messageData, type, animate);
        this.app.getModule('elements').get('chatMessages').appendChild(messageElement);


        // Mesaj eklendikten sonra scroll
        if (type === 'sent') {
            this.app.getModule('ui').scrollToBottom();
        } else {
            setTimeout(() => {
                this.app.getModule('ui').scrollToBottom();
            }, 100);
        }
        if (type === 'received') {
            this.app.getModule('reading').scheduleMessageRead(messageData.id, messageElement);
        }
    }

    createMessageElement(messageData, type, animate = true) {
        const messageElement = document.createElement('div');
        messageElement.className = `message ${type} ${animate ? 'animate__animated animate__fadeInUp' : ''}`;
        messageElement.id = `message-${messageData.id}`;
        messageElement.setAttribute('data-id', messageData.id);

        if (type === 'received' && !messageData.is_read) {
            messageElement.classList.add('unread');
        }

        const time = new Date(messageData.created_at).toLocaleTimeString('ar-EG', {
            hour: '2-digit',
            minute: '2-digit'
        });

        messageElement.innerHTML = this.getMessageHTML(messageData, type, time);
        return messageElement;
    }

    getMessageHTML(messageData, type, time) {
        const statusIcon = type === 'sent' ? this.getStatusIcon(messageData.is_read) : '';

        return `
            <div class="message-content">${this.escapeHtml(messageData.message)}</div>
            <div class="message-time">
                ${time}
                <span class="message-status">${statusIcon}</span>
            </div>
        `;
    }

    getStatusIcon(isRead) {
        return isRead ?
            '<i class="bi bi-check-all text-primary ms-1" title="تم القراءة"></i>' :
            '<i class="bi bi-check text-muted ms-1" title="تم الإرسال"></i>';
    }

    createTempMessage(text) {
        const tempId = 'temp-' + Date.now();
        const tempElement = document.createElement('div');
        tempElement.className = 'message sent temp-message';
        tempElement.id = tempId;
        tempElement.innerHTML = `
            <div class="message-content">${this.escapeHtml(text)}</div>
            <div class="message-time">
                ${new Date().toLocaleTimeString('ar-EG', { hour: '2-digit', minute: '2-digit' })}
                <span class="message-status"><i class="bi bi-clock text-muted ms-1" title="جاري الإرسال"></i></span>
            </div>
        `;

        this.app.getModule('elements').get('chatMessages').appendChild(tempElement);
        this.app.getModule('ui').scrollToBottom();

        return {
            id: tempId,
            sender_id: this.app.getModule('elements').get('currentUserId'),
            message: text,
            created_at: new Date().toISOString(),
            is_read: false
        };
    }

    handleMessageRead(data) {
        console.log('Message read event:', data);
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
            statusWrap.innerHTML = '<i class="bi bi-check-all text-primary ms-1" title="تم القراءة"></i>';

            const content = messageElement.querySelector('.message-content');
            if (content) {
                content.style.backgroundColor = '#f0f8ff';
                setTimeout(() => {
                    content.style.backgroundColor = '';
                }, 1000);
            }
        }
    }

    refreshChatMessages(messages) {
        const chatMessages = this.app.getModule('elements').get('chatMessages');
        if (!chatMessages) return;

        chatMessages.innerHTML = '';

        messages.forEach(messageData => {
            const type = messageData.sender_id == this.app.getModule('elements').get('currentUserId') ? 'sent' : 'received';
            this.addMessageToChat(messageData, type, false);
        });

        this.app.getModule('ui').scrollToBottom();

        setTimeout(() => {
            this.app.getModule('reading').markVisibleMessagesAsRead();
        }, 500);
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    getCSRFToken() {
        return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    }
}

// Reading Management
class ReadingManager {
    constructor(app) {
        this.app = app;
        this.readObserver = null;
        this.markAsReadQueue = new Set();
    }

    initialize() {
        this.initializeReadObserver();
        this.initializeScrollBasedReading();
    }

    initializeReadObserver() {
        const elements = this.app.getModule('elements');
        if (!elements.get('chatMessages') || !elements.get('receiverId')) return;

        this.readObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.handleMessageVisible(entry.target);
                }
            });
        }, {
            threshold: 0.5,
            rootMargin: '0px 0px -100px 0px'
        });

        this.observeReceivedMessages();
    }

    handleMessageVisible(messageElement) {
        const msgId = messageElement.dataset.id;
        const isReceivedMessage = messageElement.classList.contains('received');

        if (msgId && isReceivedMessage && !messageElement.classList.contains('marked-read')) {
            this.markAsRead(msgId);
            messageElement.classList.add('marked-read');
            messageElement.classList.remove('unread');
        }
    }

    observeReceivedMessages() {
        if (!this.readObserver) return;

        const messages = this.app.getModule('elements').get('chatMessages')
            .querySelectorAll('.message.received[data-id]');

        messages.forEach(msg => {
            if (!msg.classList.contains('marked-read')) {
                this.readObserver.observe(msg);
            }
        });
    }

    initializeScrollBasedReading() {
        const chatMessages = this.app.getModule('elements').get('chatMessages');
        if (!chatMessages) return;

        let scrollTimer;
        chatMessages.addEventListener('scroll', () => {
            clearTimeout(scrollTimer);
            scrollTimer = setTimeout(() => {
                this.markVisibleMessagesAsRead();
            }, CONFIG.SCROLL_DEBOUNCE);
        });

        // Initial mark on load
        setTimeout(() => this.markVisibleMessagesAsRead(), 1000);
    }

    markVisibleMessagesAsRead() {
        const elements = this.app.getModule('elements');
        if (!elements.get('chatMessages') || !elements.get('receiverId')) return;

        const messages = elements.get('chatMessages').querySelectorAll('.message.received[data-id]');
        const unreadMessages = Array.from(messages).filter(msg =>
            !msg.classList.contains('marked-read') && this.isElementInViewport(msg)
        );

        if (unreadMessages.length > 0) {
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

    scheduleMessageRead(messageId, messageElement) {
        setTimeout(() => {
            if (this.isElementInViewport(messageElement) && !messageElement.classList.contains('marked-read')) {
                this.markAsRead(messageId);
                messageElement.classList.add('marked-read');
                messageElement.classList.remove('unread');
            }
        }, 400);
    }

    async markAsRead(messageId) {
        if (this.markAsReadQueue.has(messageId)) return;
        this.markAsReadQueue.add(messageId);

        try {
            const response = await fetch(`/messages/${messageId}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': this.getCSRFToken(),
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ _token: this.getCSRFToken() })
            });

            if (response.ok) {
                this.markAsReadQueue.delete(messageId);
            } else {
                throw new Error('Failed to mark as read');
            }
        } catch (error) {
            console.error('Mark as read error:', error);
            this.markAsReadQueue.delete(messageId);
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
                body: JSON.stringify({ message_ids: messageIds })
            });

            if (!response.ok) {
                throw new Error('Failed to mark multiple as read');
            }
        } catch (error) {
            console.error('Mark multiple as read error:', error);
        }
    }

    isElementInViewport(el) {
        if (!el || !this.app.getModule('elements').get('chatMessages')) return false;

        const rect = el.getBoundingClientRect();
        const containerRect = this.app.getModule('elements').get('chatMessages').getBoundingClientRect();

        const visibleHeight = Math.min(rect.bottom, containerRect.bottom) - Math.max(rect.top, containerRect.top);
        const elementHeight = rect.height;

        return (visibleHeight / elementHeight) >= 0.5;
    }

    getCSRFToken() {
        return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    }
}

// Status Management
class StatusManager {
    constructor(app) {
        this.app = app;
    }

    initialize() {
        this.setupStatusEventListeners();
        this.setOnlineStatus();
        this.initializeOnlineStatuses();
    }

    setupStatusEventListeners() {
        const elements = this.app.getModule('elements');

        // Input focus for online status
        if (elements.get('messageInput')) {
            elements.get('messageInput').addEventListener('focus', () => this.setOnlineStatus());
        }

        // Page visibility
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') {
                this.setOnlineStatus();
            } else {
                this.setOfflineStatus();
            }
        });

        // Window events
        window.addEventListener('beforeunload', () => this.setOfflineStatus());
        window.addEventListener('pagehide', () => this.setOfflineStatus());
        window.addEventListener('focus', () => this.setOnlineStatus());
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
                        this.app.getModule('ui').updateContactOnlineStatus(userId, true);
                    });
                }
            }
        } catch (error) {
            console.error('Failed to load initial online statuses:', error);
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
                body: JSON.stringify({ is_online: true })
            });

            if (response.ok) {
                console.log('Online status updated successfully');
            } else {
                throw new Error('Failed to update online status');
            }
        } catch (error) {
            console.error('Online status update failed:', error);
            setTimeout(() => this.setOnlineStatus(), 2000);
        }
    }

    async setOfflineStatus() {
        try {
            // Clear connection monitor
            this.app.getModule('connection').clearConnectionMonitor();

            // Use sync XHR for maximum reliability
            this.sendOfflineStatusSync();
        } catch (error) {
            console.error('Offline status update failed:', error);
            this.sendOfflineStatusSync();
        }
    }

    sendOfflineStatusSync() {
        try {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', '/chats/offline-status', false);
            xhr.setRequestHeader('X-CSRF-TOKEN', this.getCSRFToken());
            xhr.setRequestHeader('Content-Type', 'application/json');
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

            xhr.send(JSON.stringify({}));

            if (xhr.status === 200) {
                console.log('Offline status sent successfully via sync XHR');
            } else {
                console.error('Sync XHR failed with status:', xhr.status);
            }
        } catch (e) {
            console.error('Sync XHR failed:', e);
        }
    }

    handleOnlineStatusUpdate(data) {
        console.log('Online status update:', data);
        const userId = parseInt(data.user_id);
        const isOnline = data.is_online;

        this.app.getModule('ui').updateContactOnlineStatus(userId, isOnline);

        if (this.app.getModule('elements').get('receiverId') && userId === parseInt(this.app.getModule('elements').get('receiverId'))) {
            this.app.getModule('ui').updateHeaderOnlineStatus(isOnline);
        }
    }

    getCSRFToken() {
        return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    }
}

// Connection Management
class ConnectionManager {
    constructor(app) {
        this.app = app;
        this.connectionMonitor = null;
    }

    initialize() {
        this.setupConnectionMonitoring();
        this.setupPageVisibilityHandler();
    }

    setupConnectionMonitoring() {
        this.connectionMonitor = setInterval(() => {
            this.checkConnection();
        }, CONFIG.CONNECTION_CHECK_INTERVAL);
    }

    clearConnectionMonitor() {
        if (this.connectionMonitor) {
            clearInterval(this.connectionMonitor);
            this.connectionMonitor = null;
        }
    }

    checkConnection() {
        const pusher = this.app.getModule('pusher').pusher;
        if (!pusher || pusher.connection.state !== 'connected') {
            this.reinitializeConnection();
        }
    }

    reinitializeConnection() {
        console.log('Connection lost, reinitializing...');
        const pusher = this.app.getModule('pusher').pusher;
        if (pusher) {
            try {
                pusher.disconnect();
            } catch (e) {
                console.log('Error disconnecting Pusher:', e);
            }
        }

        setTimeout(() => {
            this.app.getModule('pusher').initialize();
        }, 1000);
    }

    setupPageVisibilityHandler() {
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') {
                console.log('Page became visible - reinitializing connection');
                this.reinitializeConnection();
                setTimeout(() => {
                    this.syncAllMessages();
                }, CONFIG.MESSAGE_SYNC_DELAY);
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

    async syncAllMessages() {
        const receiverId = this.app.getModule('elements').get('receiverId');
        if (!receiverId) return;

        try {
            const response = await fetch(`/chats/sync-messages/${receiverId}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': this.getCSRFToken()
                }
            });

            if (response.ok) {
                const data = await response.json();
                if (data.status === 'success') {
                    this.app.getModule('messaging').refreshChatMessages(data.messages);
                }
            } else {
                this.checkForMissedMessages();
            }
        } catch (error) {
            console.error('Sync error:', error);
            this.checkForMissedMessages();
        }
    }

    async checkForMissedMessages() {
        const receiverId = this.app.getModule('elements').get('receiverId');
        if (!receiverId) return;

        try {
            const lastMessageId = this.getLastMessageId();
            const response = await fetch(
                `/chats/get-messages/${receiverId}?check_missed=true&last_message_id=${lastMessageId}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': this.getCSRFToken()
                }
            });

            if (response.ok) {
                const data = await response.json();
                if (data.messages && data.messages.length > 0) {
                    this.app.getModule('messaging').addMissedMessages(data.messages);
                }
            }
        } catch (error) {
            console.error('Error checking for missed messages:', error);
        }
    }

    getLastMessageId() {
        const chatMessages = this.app.getModule('elements').get('chatMessages');
        if (!chatMessages) return 0;

        const messages = chatMessages.querySelectorAll('.message[data-id]');
        if (messages.length === 0) return 0;

        let lastId = 0;
        messages.forEach(msg => {
            const id = parseInt(msg.dataset.id);
            if (id > lastId) lastId = id;
        });

        return lastId;
    }

    getCSRFToken() {
        return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    }
}

// UI Management
class UIManager {
    constructor(app) {
        this.app = app;
    }

    initialize() {
        this.scrollToBottomOnLoad();
        this.setupSearchHandler();
        this.setupConfirmationDialogs();
        this.setupDropdownHandlers();
        this.setupScrollHandlers();
    }


    setupScrollHandlers() {
        const chatMessagesContainer = document.getElementById('chatMessagesContainer');
        if (chatMessagesContainer) {
            // Sayfa yüklendiğinde otomatik scroll
            setTimeout(() => {
                this.scrollToBottom();
            }, 300);

            // Yeni mesaj geldiğinde scroll
            this.setupMessageObserver();
        }
    }

    setupMessageObserver() {
        const chatMessages = this.app.getModule('elements').get('chatMessages');
        if (!chatMessages) return;

        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                if (mutation.type === 'childList') {
                    mutation.addedNodes.forEach((node) => {
                        if (node.nodeType === 1 && node.classList.contains('message')) {
                            setTimeout(() => {
                                this.scrollToBottom();
                            }, 100);
                        }
                    });
                }
            });
        });

        observer.observe(chatMessages, {
            childList: true,
            subtree: false
        });
    }
    scrollToBottomOnLoad() {
        const chatMessages = this.app.getModule('elements').get('chatMessages');
        if (chatMessages) {
            setTimeout(() => {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }, 200);
        }
    }

    setupSearchHandler() {
        const chatSearch = this.app.getModule('elements').get('chatSearch');
        if (chatSearch) {
            chatSearch.addEventListener('input', (e) => this.handleSearch(e));
        }
    }

    handleSearch(e) {
        const searchTerm = e.target.value.toLowerCase();
        const contactItems = this.app.getModule('elements').get('contactsList').querySelectorAll('.contact-item');

        contactItems.forEach(item => {
            const userName = item.querySelector('h6').textContent.toLowerCase();
            const userPhone = item.querySelector('small').textContent.toLowerCase();
            const shouldShow = userName.includes(searchTerm) || userPhone.includes(searchTerm);
            item.style.display = shouldShow ? 'flex' : 'none';
        });
    }

    setupConfirmationDialogs() {
        // Block forms
        document.querySelectorAll('form[action*="block"]').forEach(form => {
            form.addEventListener('submit', (e) => {
                if (!confirm('هل أنت متأكد من أنك تريد حظر هذا المستخدم؟ لن تتمكن من رؤية رسائله بعد الآن.')) {
                    e.preventDefault();
                }
            });
        });

        // Remove forms
        document.querySelectorAll('form[action*="remove"]').forEach(form => {
            form.addEventListener('submit', (e) => {
                if (!confirm('هل أنت متأكد من أنك تريد إزالة هذا المستخدم؟')) {
                    e.preventDefault();
                }
            });
        });
    }

    setupDropdownHandlers() {
        const dropdownButtons = document.querySelectorAll('.dropdown-toggle');
        dropdownButtons.forEach(button => {
            button.addEventListener('click', function (e) {
                e.stopPropagation();
            });
        });
    }

    toggleTypingIndicators(show) {
        const elements = this.app.getModule('elements');
        if (show) {
            elements.get('typingIndicator').classList.remove('d-none');
            elements.get('headerTypingIndicator').classList.remove('d-none');
        } else {
            elements.get('typingIndicator').classList.add('d-none');
            elements.get('headerTypingIndicator').classList.add('d-none');
        }
    }

    updateContactTypingIndicator(userId, isTyping) {
        const indicator = document.getElementById(`contact-typing-${userId}`);
        if (indicator) {
            indicator.classList.toggle('d-none', !isTyping);
        }
    }

    updateContactOnlineStatus(userId, isOnline) {
        const contactItem = document.querySelector(`.contact-item[data-user-id="${userId}"]`);
        if (!contactItem) return;

        const onlineDot = contactItem.querySelector('.online-dot');
        const messageTime = contactItem.querySelector('.message-time');

        if (onlineDot && messageTime) {
            onlineDot.className = isOnline ? 'online-dot bg-success me-1' : 'online-dot bg-secondary me-1';
            messageTime.innerHTML = isOnline ?
                '<span class="online-dot bg-success me-1"></span>آنلاین' :
                '<span class="online-dot bg-secondary me-1"></span>آفلاین';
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
                headerBadge.innerHTML = '<i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>غير متصل';
            }
        }
    }

    scrollToBottom() {
        const chatMessagesContainer = document.getElementById('chatMessagesContainer');
        if (!chatMessagesContainer) return;

        setTimeout(() => {
            chatMessagesContainer.scrollTo({
                top: chatMessagesContainer.scrollHeight,
                behavior: 'smooth'
            });
        }, 50);
    }

    scrollToBottomInstant() {
        const chatMessagesContainer = document.getElementById('chatMessagesContainer');
        if (!chatMessagesContainer) return;

        chatMessagesContainer.scrollTop = chatMessagesContainer.scrollHeight;
    }

    playSound(type) {
        const sound = this.app.getModule('elements').get(type === 'incoming' ? 'messageSound' : 'goingMessageSound');
        if (sound) {
            sound.currentTime = 0;
            sound.play().catch(e => console.log('Audio play failed:', e));
        }
    }

    disableSendButton() {
        const sendButton = this.app.getModule('elements').get('sendButton');
        sendButton.disabled = true;
        sendButton.innerHTML = '<i class="bi bi-hourglass"></i>';
    }

    enableSendButton() {
        const sendButton = this.app.getModule('elements').get('sendButton');
        sendButton.disabled = false;
        sendButton.innerHTML = '<i class="bi bi-send"></i>';
    }

    clearMessageInput() {
        this.app.getModule('elements').get('messageInput').value = '';
    }

    restoreMessageInput(text) {
        this.app.getModule('elements').get('messageInput').value = text;
    }

    removeTempMessage(messageId) {
        const element = document.getElementById(messageId);
        if (element) element.remove();
    }
}

// MessagingManager sınıfına ek metod
MessagingManager.prototype.addMissedMessages = function (messages) {
    let addedCount = 0;
    messages.forEach(messageData => {
        if (!document.getElementById('message-' + messageData.id)) {
            const type = messageData.sender_id == this.app.getModule('elements').get('currentUserId') ? 'sent' : 'received';
            this.addMessageToChat(messageData, type);
            addedCount++;

            if (type === 'received') {
                this.app.getModule('ui').playSound('incoming');
            }
        }
    });

    console.log(`Added ${addedCount} new missed messages`);

    setTimeout(() => {
        this.app.getModule('reading').markVisibleMessagesAsRead();
        this.app.getModule('ui').scrollToBottom();
    }, 300);
};

// Initialize the application
document.addEventListener('DOMContentLoaded', function () {
    window.chatApp = new ChatApplication();
});

document.addEventListener('DOMContentLoaded', function () {
    // Chat container yüksekliğini ayarla
    const adjustChatHeight = () => {
        const chatContainer = document.querySelector('.chat-container');
        const headerHeight = document.querySelector('.navbar')?.offsetHeight || 0;
        if (chatContainer) {
            chatContainer.style.height = `calc(100vh - ${headerHeight}px)`;
        }
    };

    adjustChatHeight();
    window.addEventListener('resize', adjustChatHeight);
});
