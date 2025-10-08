@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">جهات الاتصال</h4>
                        <a href="{{ route('contacts.create') }}" class="btn btn-light">
                            <i class="bi bi-person-plus"></i> إضافة جهة اتصال
                        </a>
                    </div>

                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        @if ($contacts->count() > 0)
                            <div class="row">
                                @foreach ($contacts as $contact)
                                    <div class="col-md-4 mb-3">
                                        <div class="card contact-card h-100 border-0 shadow-sm">
                                            <div class="card-body text-center">
                                                <div class="contact-avatar mb-3">
                                                    <div
                                                        class="avatar-circle bg-primary text-white d-inline-flex align-items-center justify-content-center">
                                                        {{ substr($contact->contactUser->name, 0, 1) }}
                                                    </div>
                                                </div>
                                                <h5 class="card-title">{{ $contact->contactUser->name }}</h5>
                                                <p class="card-text text-muted">{{ $contact->contactUser->phone }}</p>
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="{{ route('chats.index',$contact->contactUser->userId) }}" class="btn btn-outline-primary btn-sm">
                                                        <i class="bi bi-chat"></i> محادثة
                                                    </a>
                                                    <form action="{{ route('contacts.destroy', $contact) }}" method="POST"
                                                        class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                                            <i class="bi bi-trash"></i> حذف
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <div class="empty-state">
                                    <i class="bi bi-people display-1 text-muted"></i>
                                    <h4 class="mt-3">لا توجد جهات اتصال</h4>
                                    <p class="text-muted">ابدأ بإضافة جهات اتصال جديدة للدردشة معهم</p>
                                    <a href="{{ route('contacts.create') }}" class="btn btn-primary mt-2">
                                        <i class="bi bi-person-plus"></i> إضافة جهة اتصال
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .contact-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 12px;
        }

        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
        }

        .avatar-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .empty-state {
            opacity: 0.7;
        }
    </style>
@endsection
