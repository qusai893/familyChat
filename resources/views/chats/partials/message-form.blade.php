<div class="card-footer bg-light border-0 py-3">
    <form id="messageForm" class="d-flex align-items-center">
        @csrf
        <input type="hidden" name="receiver_id" value="{{ $selectedUser->id }}" id="receiver_id">

        <!-- Emoji ve Dosya Butonları -->
        <div class="d-flex me-2">
            <button type="button" class="btn btn-outline-secondary btn-sm rounded-circle me-2" title="إضافة ملف">
                <i class="bi bi-paperclip"></i>
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm rounded-circle" title="إضافة إيموجي">
                <i class="bi bi-emoji-smile"></i>
            </button>
        </div>

        <!-- Mesaj Input -->
        <div class="flex-grow-1 me-2">
            <input type="text" name="message" class="form-control" placeholder="اكتب رسالة هنا..." required
                id="messageInput" autocomplete="off" maxlength="1000">
        </div>

        <!-- Gönder Butonu -->
        <button type="submit" class="btn btn-primary d-flex align-items-center justify-content-center" id="sendButton">
            <i class="bi bi-send"></i>
        </button>
    </form>
</div>
