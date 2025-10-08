<div class="dropdown">
    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-three-dots-vertical"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end shadow">
        <li>
            <form action="{{ route('contacts.accept', $currentContact->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="dropdown-item text-success">
                    <i class="bi bi-check-circle me-2"></i>قبول والإضافة
                </button>
            </form>
        </li>
        <li>
            <form action="{{ route('contacts.block', $currentContact->id) }}" method="POST" class="d-inline">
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
            <form action="{{ route('contacts.remove', $currentContact->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="dropdown-item text-warning">
                    <i class="bi bi-trash me-2"></i>إزالة من القائمة
                </button>
            </form>
        </li>
    </ul>
</div>
