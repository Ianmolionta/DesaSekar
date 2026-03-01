@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')

<div class="max-w-2xl mx-auto px-6 py-8">

    <!-- HEADER -->
    <div class="mb-10">
        <a href="{{ route('dashboard') }}" class="text-emerald-400 hover:text-cyan-400 font-semibold flex items-center gap-2 mb-4">
            ← Kembali ke Dashboard
        </a>
        <h1 class="text-3xl font-serif font-bold text-white">
            ✏️ Edit Profil
        </h1>
        <p class="text-gray-400 mt-2">
            Ubah email dan password akun Anda dengan aman
        </p>
    </div>

    <!-- MAIN CARD -->
    <div class="bg-white/5 backdrop-blur-xl rounded-3xl border border-white/10 p-10">

        <!-- ALERT MESSAGES -->
        <div id="successAlert" class="hidden bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 p-4 rounded-xl backdrop-blur mb-6">
            <span id="successMessage"></span>
        </div>

        <div id="errorAlert" class="hidden bg-red-500/10 border border-red-500/30 text-red-300 p-4 rounded-xl backdrop-blur mb-6">
            <span id="errorMessage"></span>
        </div>

        <!-- FORM -->
        <form id="editProfileForm" class="space-y-8">
            @csrf

            <!-- EMAIL SECTION -->
            <div class="border-b border-white/10 pb-8">
                <h3 class="text-lg font-semibold text-white mb-6 flex items-center gap-2">
                    📧 Email
                </h3>

                <div>
                    <label for="email" class="block text-gray-400 text-sm font-semibold mb-3">
                        Email Baru
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ auth()->user()->email }}"
                           class="w-full px-4 py-3 rounded-lg bg-white/5 border border-white/10 
                                  text-white placeholder-gray-500
                                  focus:border-emerald-400 focus:bg-white/10
                                  transition-all duration-200"
                           placeholder="email@example.com">
                    <p class="text-gray-500 text-xs mt-2">
                        Jika Anda tidak mengubah email, biarkan tetap sama dengan sebelumnya
                    </p>
                </div>
            </div>

            <!-- PASSWORD SECTION -->
            <div class="border-b border-white/10 pb-8">
                <h3 class="text-lg font-semibold text-white mb-6 flex items-center gap-2">
                    🔐 Password
                </h3>

                <div class="space-y-6">
                    <!-- New Password -->
                    <div>
                        <label for="new_password" class="block text-gray-400 text-sm font-semibold mb-3">
                            Password Baru <span class="text-gray-500 text-xs">(opsional)</span>
                        </label>
                        <input type="password" 
                               id="new_password" 
                               name="new_password" 
                               class="w-full px-4 py-3 rounded-lg bg-white/5 border border-white/10 
                                      text-white placeholder-gray-500
                                      focus:border-emerald-400 focus:bg-white/10
                                      transition-all duration-200"
                               placeholder="Minimal 8 karakter">
                        <p class="text-gray-500 text-xs mt-2">
                            Kosongkan jika tidak ingin mengubah password. Minimal 8 karakter.
                        </p>
                        <div id="passwordStrength" class="mt-3 flex gap-1">
                            <div class="h-1 flex-1 rounded-full bg-white/10" id="strength1"></div>
                            <div class="h-1 flex-1 rounded-full bg-white/10" id="strength2"></div>
                            <div class="h-1 flex-1 rounded-full bg-white/10" id="strength3"></div>
                        </div>
                        <p id="strengthText" class="text-xs text-gray-500 mt-1"></p>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="new_password_confirmation" class="block text-gray-400 text-sm font-semibold mb-3">
                            Konfirmasi Password Baru
                        </label>
                        <input type="password" 
                               id="new_password_confirmation" 
                               name="new_password_confirmation" 
                               class="w-full px-4 py-3 rounded-lg bg-white/5 border border-white/10 
                                      text-white placeholder-gray-500
                                      focus:border-emerald-400 focus:bg-white/10
                                      transition-all duration-200"
                               placeholder="Ulangi password baru Anda">
                    </div>
                </div>
            </div>

            <!-- VERIFICATION SECTION (IMPORTANT!) -->
            <div class="bg-red-500/10 border border-red-500/30 rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-white mb-6 flex items-center gap-2">
                    🔒 Verifikasi Keamanan
                </h3>

                <p class="text-gray-300 text-sm mb-4">
                    Untuk melindungi keamanan akun Anda, kami memerlukan password saat ini untuk mengkonfirmasi perubahan.
                </p>

                <div>
                    <label for="current_password" class="block text-gray-400 text-sm font-semibold mb-3">
                        Password Saat Ini <span class="text-red-400">*</span>
                    </label>
                    <input type="password" 
                           id="current_password" 
                           name="current_password" 
                           required
                           class="w-full px-4 py-3 rounded-lg bg-white/5 border border-red-500/30 
                                  text-white placeholder-gray-500
                                  focus:border-red-400 focus:bg-white/10
                                  transition-all duration-200"
                           placeholder="Masukkan password Anda saat ini">
                    <p class="text-red-400 text-xs mt-2" id="passwordError"></p>
                </div>
            </div>

            <!-- BUTTONS -->
            <div class="flex gap-4 pt-6">
                <a href="{{ route('dashboard') }}"
                   class="flex-1 px-6 py-3 rounded-lg font-semibold text-white
                           bg-white/10 border border-white/20
                           hover:bg-white/20 transition-all duration-200
                           text-center">
                    Batal
                </a>

                <button type="submit"
                        id="submitBtn"
                        class="flex-1 px-6 py-3 rounded-lg font-semibold text-white
                               bg-gradient-to-r from-emerald-500 to-cyan-500
                               hover:scale-105 transition-all duration-200
                               disabled:opacity-50 disabled:cursor-not-allowed">
                    💾 Simpan Perubahan
                </button>
            </div>

            <p class="text-gray-500 text-xs text-center">
                Perubahan akan disimpan setelah Anda memasukkan password yang benar
            </p>
        </form>

    </div>

</div>

<script>
    // PASSWORD STRENGTH INDICATOR
    document.getElementById('new_password').addEventListener('input', function (e) {
        const password = e.target.value;
        const strength1 = document.getElementById('strength1');
        const strength2 = document.getElementById('strength2');
        const strength3 = document.getElementById('strength3');
        const strengthText = document.getElementById('strengthText');

        // Reset
        strength1.classList.remove('bg-red-500', 'bg-yellow-500', 'bg-emerald-500');
        strength2.classList.remove('bg-yellow-500', 'bg-emerald-500');
        strength3.classList.remove('bg-emerald-500');
        strengthText.textContent = '';

        if (password.length === 0) {
            return;
        }

        let strength = 0;

        // Check password length
        if (password.length >= 8) strength++;
        if (password.length >= 12) strength++;

        // Check for mixed case
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;

        // Add color based on strength
        if (strength >= 1) {
            strength1.classList.add(strength === 1 ? 'bg-red-500' : strength === 2 ? 'bg-yellow-500' : 'bg-emerald-500');
        }
        if (strength >= 2) {
            strength2.classList.add(strength === 2 ? 'bg-yellow-500' : 'bg-emerald-500');
        }
        if (strength >= 3) {
            strength3.classList.add('bg-emerald-500');
        }

        // Show text
        if (strength === 1) {
            strengthText.textContent = '⚠️ Password lemah';
            strengthText.classList = 'text-xs text-red-400 mt-1';
        } else if (strength === 2) {
            strengthText.textContent = '⚠️ Password sedang';
            strengthText.classList = 'text-xs text-yellow-400 mt-1';
        } else {
            strengthText.textContent = '✅ Password kuat';
            strengthText.classList = 'text-xs text-emerald-400 mt-1';
        }
    });

    // FORM SUBMISSION
    document.getElementById('editProfileForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const submitBtn = document.getElementById('submitBtn');
        const successAlert = document.getElementById('successAlert');
        const errorAlert = document.getElementById('errorAlert');

        // Hide alerts
        successAlert.classList.add('hidden');
        errorAlert.classList.add('hidden');

        // Disable button
        submitBtn.disabled = true;
        submitBtn.innerHTML = '⏳ Memproses...';

        const formData = new FormData(this);

        fetch('{{ route("user.update-profile") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                document.getElementById('successMessage').textContent = '✓ ' + data.message;
                successAlert.classList.remove('hidden');

                // Reset form
                document.getElementById('editProfileForm').reset();
                document.getElementById('passwordError').textContent = '';

                // Redirect after 2 seconds
                setTimeout(() => {
                    window.location.href = '{{ route("dashboard") }}';
                }, 2000);
            } else {
                throw new Error(data.message || 'Terjadi kesalahan');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('errorMessage').textContent = '❌ ' + (error.message || 'Terjadi kesalahan saat memproses');
            errorAlert.classList.remove('hidden');
            document.getElementById('passwordError').textContent = '❌ ' + (error.message || 'Gagal verifikasi password');
        })
        .finally(() => {
            // Re-enable button
            submitBtn.disabled = false;
            submitBtn.innerHTML = '💾 Simpan Perubahan';
        });
    });

    // AUTO-HIDE ERROR MESSAGE ON INPUT
    document.getElementById('current_password').addEventListener('input', function () {
        document.getElementById('passwordError').textContent = '';
    });
</script>

@endsection
