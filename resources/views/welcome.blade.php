@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section"
        style="
    background: linear-gradient(135deg, #2D5BFF 0%, #6C8DFF 100%);
    color: white;
    padding: 6rem 0;
    position: relative;
    overflow: hidden;
">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">تواصل مع العالم من حولك</h1>
                    <p class="lead mb-4">تطبيق الدردشة الأكثر أمانًا وسهولة للتواصل مع أصدقائك وعائلتك. استمتع بمحادثات فورية
                        وتبادل الوسائط مع تجربة مستخدم رائعة.</p>
                    <div class="d-flex flex-wrap gap-3">
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4 py-2 rounded-pill fw-semibold">
                                ابدأ الآن مجانًا
                            </a>
                            <a href="{{ route('login') }}"
                                class="btn btn-outline-light btn-lg px-4 py-2 rounded-pill fw-semibold">
                                تسجيل الدخول
                            </a>
                        @else
                            <a href="{{ route('home') }}" class="btn btn-light btn-lg px-4 py-2 rounded-pill fw-semibold">
                                الانتقال إلى التطبيق
                            </a>
                        @endguest
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="https://cdn-icons-png.flaticon.com/512/3480/3480478.png" alt="Chat App" class="img-fluid"
                        style="max-width: 80%; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.2));">
                </div>
            </div>
        </div>
        <div class="custom-shape-divider-bottom-1684494184">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path
                    d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z"
                    class="shape-fill" fill="#FFFFFF"></path>
            </svg>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5" style="background-color: #F5F7FF; padding: 6rem 0;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3" style="color: #2D5BFF;">مميزات تطبيقنا</h2>
                <p class="lead text-muted">اكتشف لماذا نحن أفضل خيار للدردشة والتواصل</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 20px;">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mb-4"
                                style="width: 80px; height: 80px; background: linear-gradient(135deg, #2D5BFF, #6C8DFF); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                <i class="bi bi-chat-heart-fill text-white" style="font-size: 2rem;"></i>
                            </div>
                            <h4 class="fw-bold mb-3">دردشة فورية</h4>
                            <p class="text-muted">تواصل مع أصدقائك في الوقت الفعلي مع واجهة مستخدم بسيطة وسلسة.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 20px;">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mb-4"
                                style="width: 80px; height: 80px; background: linear-gradient(135deg, #FF6B8B, #FF8FA6); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                <i class="bi bi-shield-check text-white" style="font-size: 2rem;"></i>
                            </div>
                            <h4 class="fw-bold mb-3">أمان متكامل</h4>
                            <p class="text-muted">محادثاتك مشفرة وحسابك محمي بأحدث تقنيات الأمان.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 20px;">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mb-4"
                                style="width: 80px; height: 80px; background: linear-gradient(135deg, #2CD9C5, #60E7C7); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                <i class="bi bi-images text-white" style="font-size: 2rem;"></i>
                            </div>
                            <h4 class="fw-bold mb-3">مشاركة الوسائط</h4>
                            <p class="text-muted">شارك الصور والفيديوهات والملفات بسهولة مع أصدقائك.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-5" style="padding: 6rem 0;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3" style="color: #2D5BFF;">كيفية استخدام التطبيق</h2>
                <p class="lead text-muted">ثلاث خطوات بسيطة للبدء</p>
            </div>

            <div class="row align-items-center">
                <div class="col-lg-4 text-center">
                    <div class="step-card mb-4">
                        <div class="step-number"
                            style="width: 60px; height: 60px; background: linear-gradient(135deg, #2D5BFF, #6C8DFF); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1.5rem;">
                            1
                        </div>
                        <h4 class="fw-bold mb-3">أنشئ حسابك</h4>
                        <p class="text-muted">سجل ببضع خطوات بسيطة باستخدام بريدك الإلكتروني ورقم الهاتف.</p>
                    </div>
                </div>

                <div class="col-lg-4 text-center">
                    <div class="step-card mb-4">
                        <div class="step-number"
                            style="width: 60px; height: 60px; background: linear-gradient(135deg, #2D5BFF, #6C8DFF); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1.5rem;">
                            2
                        </div>
                        <h4 class="fw-bold mb-3">أضف جهات اتصالك</h4>
                        <p class="text-muted">ابحث عن أصدقائك وأضفهم إلى قائمة جهات الاتصال الخاصة بك.</p>
                    </div>
                </div>

                <div class="col-lg-4 text-center">
                    <div class="step-card mb-4">
                        <div class="step-number"
                            style="width: 60px; height: 60px; background: linear-gradient(135deg, #2D5BFF, #6C8DFF); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1.5rem;">
                            3
                        </div>
                        <h4 class="fw-bold mb-3">ابدأ المحادثة</h4>
                        <p class="text-muted">اختر صديقًا وابدأ محادثة فورية مع إمكانية تبادل الوسائط.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5"
        style="
    background: linear-gradient(135deg, #2D5BFF 0%, #6C8DFF 100%);
    color: white;
    padding: 6rem 0;
    text-align: center;
">
        <div class="container">
            <h2 class="fw-bold mb-4">جاهز للبدء؟</h2>
            <p class="lead mb-5">انضم إلى آلاف المستخدمين الذين يستمتعون بتجربة الدردشة الفريدة</p>

            @guest
                <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-semibold">
                    سجل مجانًا الآن
                </a>
            @else
                <a href="{{ route('home') }}" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-semibold">
                    الانتقال إلى التطبيق
                </a>
            @endguest
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4" style="background-color: #1A1A40; color: white;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">© 2023 تطبيق الدردشة. جميع الحقوق محفوظة.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-white me-3">شروط الخدمة</a>
                    <a href="#" class="text-white me-3">سياسة الخصوصية</a>
                    <a href="#" class="text-white">اتصل بنا</a>
                </div>
            </div>
        </div>
    </footer>

    <style>
        .hero-section {
            position: relative;
        }

        .custom-shape-divider-bottom-1684494184 {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
            transform: rotate(180deg);
        }

        .custom-shape-divider-bottom-1684494184 svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 100px;
        }

        .custom-shape-divider-bottom-1684494184 .shape-fill {
            fill: #FFFFFF;
        }

        .step-card {
            transition: transform 0.3s ease;
        }

        .step-card:hover {
            transform: translateY(-10px);
        }

        .feature-icon {
            transition: transform 0.3s ease;
        }

        .card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
        }
    </style>
@endsection
