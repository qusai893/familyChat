@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h4 class="mb-0">تسجيل جديد</h4>
                        <p class="mb-0">انضم إلى عائلتنا اليوم</p>
                    </div>

                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('register') }}" id="registerForm">
                            @csrf

                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <label for="name" class="form-label">الاسم الكامل</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="bi bi-person"></i>
                                        </span>
                                        <input id="name" type="text"
                                            class="form-control @error('name') is-invalid @enderror" name="name"
                                            value="{{ old('name') }}" required autocomplete="name" autofocus
                                            placeholder="أدخل اسمك الكامل">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <label for="email" class="form-label">البريد الإلكتروني</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="bi bi-envelope"></i>
                                        </span>
                                        <input id="email" type="email"
                                            class="form-control @error('email') is-invalid @enderror" name="email"
                                            value="{{ old('email') }}" required autocomplete="email"
                                            placeholder="example@email.com">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <label for="phone" class="form-label">رقم الهاتف</label>
                                    <div class="input-group">
                                        <button class="btn btn-outline-secondary dropdown-toggle" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false" id="countryCodeBtn">
                                            <span id="selectedFlag">🇸🇦</span>
                                            <span id="selectedCode">+966</span>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" id="countryCodeDropdown"
                                            style="max-height: 300px; overflow-y: auto; width: 300px;">
                                            <li>
                                                <div class="px-3 py-2">
                                                    <input type="text" class="form-control" id="countrySearch"
                                                        placeholder="ابحث عن الدولة...">
                                                </div>
                                            </li>
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <div id="countryList">
                                                <!-- Countries will be loaded here -->
                                            </div>
                                        </ul>
                                        <input type="hidden" name="country_code" id="countryCode" value="+966">
                                        <input id="phone" type="tel"
                                            class="form-control @error('phone') is-invalid @enderror" name="phone"
                                            value="{{ old('phone') }}" required autocomplete="phone"
                                            placeholder="5XXXXXXXX" pattern="[0-9]{9,15}">
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <small class="form-text text-muted">يجب أن يكون رقم الهاتف صحيحاً ويتكون من 9-15
                                        رقم</small>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <label for="password" class="form-label">كلمة المرور</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="bi bi-lock"></i>
                                        </span>
                                        <input id="password" type="password"
                                            class="form-control @error('password') is-invalid @enderror" name="password"
                                            required autocomplete="new-password"
                                            placeholder="كلمة المرور (8 أحرف على الأقل)">
                                        <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <label for="password-confirm" class="form-label">تأكيد كلمة المرور</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="bi bi-lock-fill"></i>
                                        </span>
                                        <input id="password-confirm" type="password" class="form-control"
                                            name="password_confirmation" required autocomplete="new-password"
                                            placeholder="أعد إدخال كلمة المرور">
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg py-2">
                                    <i class="bi bi-person-plus"></i> إنشاء حساب
                                </button>
                            </div>

                            <div class="text-center mt-3">
                                <p class="mb-0">هل لديك حساب بالفعل؟
                                    <a href="{{ route('login') }}" class="text-primary text-decoration-none">سجل الدخول
                                        هنا</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .input-group-text {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        .form-control {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        .country-item {
            cursor: pointer;
            padding: 8px 15px;
            border-bottom: 1px solid #f0f0f0;
        }

        .country-item:hover {
            background-color: #f8f9fa;
        }

        .country-item.active {
            background-color: #e3f2fd;
        }

        .card {
            border-radius: 15px;
        }

        .card-header {
            border-radius: 15px 15px 0 0 !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const countryCodeBtn = document.getElementById('countryCodeBtn');
            const countryCodeDropdown = document.getElementById('countryCodeDropdown');
            const countrySearch = document.getElementById('countrySearch');
            const countryList = document.getElementById('countryList');
            const selectedFlag = document.getElementById('selectedFlag');
            const selectedCode = document.getElementById('selectedCode');
            const countryCodeInput = document.getElementById('countryCode');
            const phoneInput = document.getElementById('phone');
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const registerForm = document.getElementById('registerForm');

            let countries = [];
            let filteredCountries = [];

            // Ülke kodlarını yükle
            fetch('/json/countries.json')
                .then(response => response.json())
                .then(data => {
                    countries = data;
                    filteredCountries = data;
                    renderCountryList();
                })
                .catch(error => console.error('Error loading countries:', error));

            // Ülke listesini render et
            function renderCountryList() {
                countryList.innerHTML = '';
                filteredCountries.forEach(country => {
                    const li = document.createElement('li');
                    li.className = 'country-item';
                    li.innerHTML = `
                <div class="d-flex align-items-center">
                    <span class="me-2">${country.flag}</span>
                    <span class="flex-grow-1">${country.name}</span>
                    <span class="text-muted">${country.dial_code}</span>
                </div>
            `;
                    li.addEventListener('click', function() {
                        selectCountry(country);
                    });
                    countryList.appendChild(li);
                });
            }

            // Ülke seçimi
            function selectCountry(country) {
                selectedFlag.textContent = country.flag;
                selectedCode.textContent = country.dial_code;
                countryCodeInput.value = country.dial_code;

                // Dropdown'u kapat
                const bootstrapDropdown = new bootstrap.Dropdown(countryCodeBtn);
                bootstrapDropdown.hide();
            }

            // Ülke arama
            countrySearch.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                filteredCountries = countries.filter(country =>
                    country.name.toLowerCase().includes(searchTerm) ||
                    country.dial_code.includes(searchTerm) ||
                    country.code.toLowerCase().includes(searchTerm)
                );
                renderCountryList();
            });

            // Şifre göster/gizle
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.innerHTML = type === 'password' ? '<i class="bi bi-eye"></i>' :
                    '<i class="bi bi-eye-slash"></i>';
            });

            // Form validation
            registerForm.addEventListener('submit', function(e) {
                const phoneValue = phoneInput.value.trim();
                const fullPhone = countryCodeInput.value + phoneValue;

                // Telefon numarası validation
                if (!/^[0-9]{9,15}$/.test(phoneValue)) {
                    e.preventDefault();
                    alert('يرجى إدخال رقم هاتف صحيح (9-15 رقم)');
                    phoneInput.focus();
                    return;
                }

                // Full telefon numarasını phone input'una yaz
                phoneInput.value = fullPhone;
            });

            // Input focus styling
            const inputs = document.querySelectorAll('.form-control');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('focus');
                });

                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('focus');
                });
            });
        });
    </script>
@endsection
