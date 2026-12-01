@extends('layouts.admin')

@section('title', 'Edit Akun Admin')
@section('page_title', 'Kelola Admin & Izin')

@section('content')
    <!-- Flash Messages -->
    @if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid fa-circle-exclamation text-rose-600 text-base"></i>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>
    @endif

    @if (isset($errors) && $errors->any())
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm shadow-xs">
            <div class="font-semibold mb-1.5 flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation text-rose-600 text-base"></i>
                <span>Terdapat kesalahan pada formulir:</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5 text-xs text-rose-700 ml-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Back Navigation & Header -->
    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#0A2373] hover:underline mb-3">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Kelola Admin</span>
        </a>

        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                Edit Akun Admin: {{ $user->name }}
            </h1>
        </div>
    </div>

    <!-- Main Full-Page Edit Form -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 sm:p-8 max-w-3xl">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Informasi Akun -->
            <div class="space-y-4">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100 pb-2">
                    Informasi Akun
                </h2>

                <!-- Nama Lengkap -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input 
                        type="text" 
                        name="name" 
                        required 
                        value="{{ old('name', $user->name) }}" 
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:border-[#0A2373] focus:ring-1 focus:ring-[#0A2373]"
                    >
                </div>

                <!-- Username & Email -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Username</label>
                        <input 
                            type="text" 
                            name="username" 
                            value="{{ old('username', $user->username) }}" 
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:border-[#0A2373] focus:ring-1 focus:ring-[#0A2373]"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email <span class="text-rose-500">*</span></label>
                        <input 
                            type="email" 
                            name="email" 
                            required 
                            value="{{ old('email', $user->email) }}" 
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:border-[#0A2373] focus:ring-1 focus:ring-[#0A2373]"
                        >
                    </div>
                </div>

                <!-- Kata Sandi -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi <span class="text-slate-400 font-normal">(kosongkan jika tidak ingin mengubah)</span></label>
                    <input 
                        type="text" 
                        name="password" 
                        minlength="6" 
                        placeholder="Minimal 6 karakter jika ingin mengganti"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:border-[#0A2373] focus:ring-1 focus:ring-[#0A2373]"
                    >
                </div>

                @if (Auth::id() !== $user->id)
                    <div>
                        <label for="account-status" class="block text-xs font-semibold text-slate-700 mb-1.5">Status Akun <span class="text-rose-500">*</span></label>
                        <select id="account-status" name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm focus:outline-none focus:border-[#0A2373] focus:ring-1 focus:ring-[#0A2373]">
                            <option value="approved" @selected(old('status', $user->status) === 'approved')>Aktif</option>
                            <option value="pending" @selected(old('status', $user->status) === 'pending')>Nonaktif</option>
                        </select>
                    </div>
                @else
                    <input type="hidden" name="status" value="{{ $user->status ?? 'approved' }}">
                @endif
            </div>

            <!-- Peran & Hak Akses Halaman -->
            <div class="space-y-4 pt-2">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100 pb-2">
                    Peran &amp; Hak Akses
                </h2>

                @php
                    $isSelf = Auth::id() === $user->id;
                    $currentRole = old('role', $user->role);
                    $isSuper = in_array($currentRole, ['super-admin', 'super_admin', 'Super Admin']);
                @endphp

                <!-- Pilihan Tingkat Peran -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Tingkat Peran <span class="text-rose-500">*</span></label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#0A2373] {{ $isSelf ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer' }} transition">
                            <input 
                                type="radio" 
                                name="role" 
                                value="admin" 
                                class="mt-0.5 text-[#0A2373] focus:ring-[#0A2373]"
                                onchange="handleRoleChange(this.value)"
                                @checked(! $isSuper)
                                {{ $isSelf ? 'disabled' : '' }}
                            >
                            <div>
                                <div class="text-xs font-bold text-slate-800">Admin (Sub Admin)</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Akses terbatas hanya pada halaman yang dipilih di bawah.</div>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#0A2373] {{ $isSelf ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer' }} transition">
                            <input 
                                type="radio" 
                                name="role" 
                                value="super-admin" 
                                class="mt-0.5 text-[#0A2373] focus:ring-[#0A2373]"
                                onchange="handleRoleChange(this.value)"
                                @checked($isSuper)
                                {{ $isSelf ? 'disabled' : '' }}
                            >
                            <div>
                                <div class="text-xs font-bold text-slate-800">Super Admin</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Akses penuh ke semua halaman, termasuk Kelola Admin &amp; Izin.</div>
                            </div>
                        </label>
                    </div>
                    @if ($isSelf)
                        <input type="hidden" name="role" value="{{ $user->role }}">
                        <p class="text-[11px] text-slate-400 mt-1 italic">* Anda tidak dapat mengubah peran akun Anda sendiri.</p>
                    @endif
                </div>

                <!-- Box Notifikasi Super Admin -->
                <div id="super-admin-notice" class="{{ $isSuper ? '' : 'hidden' }} p-3.5 rounded-xl bg-blue-50/70 border border-blue-200 text-xs text-[#0A2373]">
                    <div class="font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-shield-halved text-sm"></i>
                        <span>Akses Penuh Super Admin</span>
                    </div>
                    <p class="mt-1 text-slate-600 text-[11px]">Akun Super Admin otomatis memiliki izin ke seluruh modul (Dashboard, Publication, Library, Join Us, Partnership, Identitas Konten, dan Kelola Admin).</p>
                </div>

                <!-- Dropdown Checklist Akses Halaman (1-6 Khusus Sub Admin) -->
                <div id="sub-admin-privileges-box" class="space-y-2 {{ $isSuper ? 'hidden' : '' }}">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Pilihan Halaman yang Dapat Diakses <span class="text-rose-500">*</span>
                    </label>

                    <div class="relative" id="privilege-dropdown-wrapper">
                        <button 
                            type="button" 
                            id="privilege-dropdown-btn" 
                            aria-label="Pilih halaman yang dapat diakses"
                            onclick="togglePrivilegeDropdown()"
                            class="w-full flex items-center justify-between px-3.5 py-2 rounded-lg border border-slate-200 bg-white text-left text-xs sm:text-sm hover:border-[#0A2373] focus:outline-none focus:border-[#0A2373] transition cursor-pointer"
                        >
                            <span id="privilege-summary-text" class="text-slate-700 font-medium truncate">Pilih halaman</span>
                            <i id="privilege-chevron" class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform duration-200 ml-2"></i>
                        </button>

                        <!-- Dropdown Panel with Checkboxes -->
                        <div 
                            id="privilege-dropdown-panel" 
                            class="hidden mt-2 p-3 bg-white border border-slate-200 rounded-xl shadow-lg space-y-2 z-20"
                        >
                            <div class="flex flex-col gap-1" id="privilege-checkboxes">
                                @php
                                    $availablePages = [
                                        'dashboard' => ['label' => '01. Dashboard'],
                                        'publications' => ['label' => '02. Publication'],
                                        'library' => ['label' => '03. Digital Library'],
                                        'join-us' => ['label' => '04. Join Us'],
                                        'media-partners' => ['label' => '05. Partnership'],
                                        'settings' => ['label' => '06. Identitas & Konten'],
                                    ];

                                    $userPrivs = $user->privileges ?? [];
                                    if (is_string($userPrivs)) {
                                        $userPrivs = json_decode($userPrivs, true) ?? [];
                                    }
                                @endphp

                                @foreach ($availablePages as $key => $page)
                                    @php
                                        $checked = in_array($key, old('privileges', $userPrivs));
                                    @endphp
                                    <label class="flex items-center gap-2.5 p-2 rounded-lg border border-slate-100 hover:bg-slate-50 cursor-pointer transition">
                                        <input 
                                            type="checkbox" 
                                            name="privileges[]" 
                                            value="{{ $key }}" 
                                            class="privilege-checkbox mt-0.5 rounded text-[#0A2373] focus:ring-[#0A2373]"
                                            onchange="updatePrivilegeSummary()"
                                            @checked($checked)
                                        >
                                        <span class="text-xs font-semibold text-slate-800">{{ $page['label'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Form Actions -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a 
                    href="{{ route('admin.users.index') }}" 
                    class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-semibold text-slate-600 hover:bg-slate-50 transition"
                >
                    Batal
                </a>
                <button 
                    type="submit" 
                    class="px-5 py-2.5 rounded-xl bg-[#0A2373] text-white text-xs sm:text-sm font-semibold hover:bg-[#071a57] active:scale-[0.98] transition shadow-xs cursor-pointer"
                >
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <script>
        function handleRoleChange(role) {
            const privBox = document.getElementById('sub-admin-privileges-box');
            const noticeBox = document.getElementById('super-admin-notice');
            if (role === 'super-admin') {
                if (privBox) privBox.classList.add('hidden');
                if (noticeBox) noticeBox.classList.remove('hidden');
            } else {
                if (privBox) privBox.classList.remove('hidden');
                if (noticeBox) noticeBox.classList.add('hidden');
            }
        }

        function togglePrivilegeDropdown() {
            const panel = document.getElementById('privilege-dropdown-panel');
            const chevron = document.getElementById('privilege-chevron');
            if (panel.classList.contains('hidden')) {
                panel.classList.remove('hidden');
                chevron.classList.add('rotate-180');
            } else {
                panel.classList.add('hidden');
                chevron.classList.remove('rotate-180');
            }
        }

        function updatePrivilegeSummary() {
            const checkboxes = document.querySelectorAll('.privilege-checkbox:checked');
            const summaryText = document.getElementById('privilege-summary-text');
            const count = checkboxes.length;
            
            if (count === 0) {
                summaryText.textContent = 'Pilih halaman';
                summaryText.className = 'text-rose-600 font-medium truncate';
            } else {
                summaryText.textContent = `${checkboxes.length} halaman dipilih`;
                summaryText.className = 'text-slate-800 font-medium truncate';
            }
        }

        // Initialize state
        document.addEventListener('DOMContentLoaded', () => {
            updatePrivilegeSummary();
        });
    </script>
@endsection
