let initialized = false;

export function initAuthModals() {
    if (initialized) return;
    initialized = true;

    const loginOverlay = document.getElementById('loginModalOverlay');
    const modalLoginMain = document.getElementById('modalLoginMain');
    const modalLoginManual = document.getElementById('modalLoginManual');
    const modalLoginSuccess = document.getElementById('modalLoginSuccess');
    const modalLoginFailed = document.getElementById('modalLoginFailed');
    const modalForgotPassword = document.getElementById('modalForgotPassword');

    const regOverlay = document.getElementById('registerModalOverlay');
    const modalRegMain = document.getElementById('modalRegisterMain');
    const modalRegManual = document.getElementById('modalRegisterManual');
    const modalVerification = document.getElementById('modalVerification');
    const modalRegSuccess = document.getElementById('modalSuccess');
    const modalRegFailed = document.getElementById('modalFailed');

    const loginGoogleUrl = loginOverlay?.dataset.googleUrl || '/auth/google';
    const loginPostUrl = loginOverlay?.dataset.loginUrl || '/login';
    const passwordEmailUrl = loginOverlay?.dataset.passwordEmailUrl || '/forgot-password';

    const regGoogleUrl = regOverlay?.dataset.googleUrl || '/auth/google';
    const regPostUrl = regOverlay?.dataset.registerUrl || '/register';
    const verifSendUrl = regOverlay?.dataset.verificationUrl || '/email/verification-notification';

    let resendTimer = null;
    let resendSeconds = 60;

    function animateIn(el) {
        if (!el) return;
        el.classList.remove('hidden');
        setTimeout(() => {
            el.classList.remove('scale-95');
            el.classList.add('scale-100');
        }, 10);
    }

    // ── Login Modals ──
    window.hideAllLoginModals = function hideAllLoginModals() {
        [modalLoginMain, modalLoginManual, modalLoginSuccess, modalLoginFailed, modalForgotPassword]
            .filter(Boolean)
            .forEach((m) => {
                m.classList.add('hidden', 'scale-95');
                m.classList.remove('scale-100');
            });
    };

    window.openLoginModal = function openLoginModal(redirectUrl) {
        if (!loginOverlay) return;
        if (redirectUrl === 'preserve') {
            // Keep existing pending_redirect
        } else if (typeof redirectUrl === 'string' && redirectUrl.startsWith('/reservasi/overview')) {
            sessionStorage.setItem('pending_redirect', redirectUrl);
        } else {
            sessionStorage.removeItem('pending_redirect');
        }

        loginOverlay.classList.remove('hidden', 'opacity-0', 'invisible');

        const pendingUrl = sessionStorage.getItem('pending_redirect');
        const btnGoogle = document.getElementById('btnGoogleLogin');
        if (btnGoogle) {
            btnGoogle.href = pendingUrl ? `${loginGoogleUrl}?redirect=${encodeURIComponent(pendingUrl)}` : loginGoogleUrl;
        }

        window.hideAllLoginModals();
        animateIn(modalLoginMain);
    };

    window.closeLoginModal = function closeLoginModal(preservePending = false) {
        if (!loginOverlay) return;
        if (!preservePending) {
            sessionStorage.removeItem('pending_redirect');
            const btnGoogle = document.getElementById('btnGoogleLogin');
            if (btnGoogle) btnGoogle.href = loginGoogleUrl;
        }

        loginOverlay.classList.add('opacity-0', 'invisible');
        const activeModal = loginOverlay.querySelector('.scale-100');
        if (activeModal) {
            activeModal.classList.remove('scale-100');
            activeModal.classList.add('scale-95');
        }

        setTimeout(() => {
            loginOverlay.classList.add('hidden');
            window.hideAllLoginModals();
        }, 300);
    };

    if (loginOverlay) {
        loginOverlay.addEventListener('click', function (e) {
            if (e.target === this) window.closeLoginModal();
        });
    }

    window.openForgotPasswordModal = function openForgotPasswordModal() {
        if (!loginOverlay) return;
        window.hideAllLoginModals();
        const msgContainer = document.getElementById('forgotMessageContainer');
        if (msgContainer) {
            msgContainer.className = 'hidden rounded p-3 text-sm font-semibold text-center mt-2';
            msgContainer.innerText = '';
        }
        const forgotEmail = document.getElementById('forgotEmail');
        if (forgotEmail) forgotEmail.value = '';

        animateIn(modalForgotPassword);
        if (loginOverlay.classList.contains('hidden')) {
            loginOverlay.classList.remove('hidden', 'opacity-0', 'invisible');
        }
    };

    window.showLoginManualForm = function showLoginManualForm() {
        window.hideAllLoginModals();
        animateIn(modalLoginManual);
    };

    window.showMainLogin = function showMainLogin() {
        window.hideAllLoginModals();
        animateIn(modalLoginMain);
    };

    window.showLoginFailedModal = function showLoginFailedModal() {
        window.hideAllLoginModals();
        animateIn(modalLoginFailed);
    };

    window.handleLoginSubmit = async function handleLoginSubmit(e) {
        e.preventDefault();
        const email = document.getElementById('logEmail').value;
        const password = document.getElementById('logPassword').value;
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        const formData = new FormData();
        formData.append('email', email);
        formData.append('password', password);

        try {
            const response = await fetch(loginPostUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken || '',
                    Accept: 'application/json',
                },
                body: formData,
            });

            if (response.ok) {
                window.hideAllLoginModals();
                animateIn(modalLoginSuccess);

                setTimeout(() => {
                    const pendingUrl = sessionStorage.getItem('pending_redirect');
                    sessionStorage.removeItem('pending_redirect');
                    if (pendingUrl) {
                        window.location.href = pendingUrl;
                    } else {
                        window.location.reload();
                    }
                }, 1500);
            } else {
                window.showLoginFailedModal();
            }
        } catch (error) {
            console.error(error);
            window.showLoginFailedModal();
        }
    };

    window.handleForgotPasswordSubmit = async function handleForgotPasswordSubmit(e) {
        e.preventDefault();
        const email = document.getElementById('forgotEmail').value;
        const btnSubmit = document.getElementById('btnForgotSubmit');
        const btnText = document.getElementById('btnForgotText');
        const btnSpinner = document.getElementById('btnForgotSpinner');
        const msgContainer = document.getElementById('forgotMessageContainer');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        btnSubmit.disabled = true;
        btnText.innerText = 'Mengirim...';
        btnSpinner.classList.remove('hidden');
        msgContainer.classList.add('hidden');

        try {
            const formData = new FormData();
            formData.append('email', email);

            const response = await fetch(passwordEmailUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken || '',
                    Accept: 'application/json',
                },
                body: formData,
            });

            const data = await response.json();
            msgContainer.classList.remove('hidden', 'bg-red-100', 'text-red-700', 'bg-green-100', 'text-green-700');
            if (response.ok) {
                msgContainer.classList.add('bg-green-100', 'text-green-700');
                msgContainer.innerText = data.message || 'Link reset password telah dikirim ke email Anda.';
                document.getElementById('forgotEmail').value = '';
            } else {
                msgContainer.classList.add('bg-red-100', 'text-red-700');
                msgContainer.innerText = data.message || 'Gagal mengirim email reset password.';
            }
        } catch (error) {
            console.error(error);
            msgContainer.classList.remove('hidden');
            msgContainer.classList.add('bg-red-100', 'text-red-700');
            msgContainer.innerText = 'Terjadi kesalahan sistem.';
        } finally {
            btnSubmit.disabled = false;
            btnText.innerText = 'Kirim Tautan Reset';
            btnSpinner.classList.add('hidden');
        }
    };

    // ── Register Modals ──
    window.hideAllModals = function hideAllModals() {
        [modalRegMain, modalRegManual, modalVerification, modalRegSuccess, modalRegFailed]
            .filter(Boolean)
            .forEach((m) => {
                m.classList.add('hidden', 'scale-95');
                m.classList.remove('scale-100');
            });
    };

    window.openRegisterModal = function openRegisterModal(redirectUrl) {
        if (!regOverlay) return;
        if (redirectUrl === 'preserve') {
            // Keep existing pending_redirect
        } else if (typeof redirectUrl === 'string' && redirectUrl.startsWith('/reservasi/overview')) {
            sessionStorage.setItem('pending_redirect', redirectUrl);
        } else {
            sessionStorage.removeItem('pending_redirect');
        }

        const pendingUrl = sessionStorage.getItem('pending_redirect');
        const btnGoogleReg = document.getElementById('btnGoogleRegister');
        if (btnGoogleReg) {
            btnGoogleReg.href = pendingUrl ? `${regGoogleUrl}?redirect=${encodeURIComponent(pendingUrl)}` : regGoogleUrl;
        }

        regOverlay.classList.remove('hidden');
        setTimeout(() => {
            regOverlay.classList.remove('opacity-0', 'invisible');
            window.hideAllModals();
            animateIn(modalRegMain);
        }, 10);
    };

    window.closeRegisterModal = function closeRegisterModal(preservePending = false) {
        if (!regOverlay) return;
        if (!preservePending) {
            sessionStorage.removeItem('pending_redirect');
            const btnGoogleReg = document.getElementById('btnGoogleRegister');
            if (btnGoogleReg) btnGoogleReg.href = regGoogleUrl;
        }

        regOverlay.classList.add('opacity-0', 'invisible');
        const activeModal = regOverlay.querySelector('.scale-100');
        if (activeModal) {
            activeModal.classList.remove('scale-100');
            activeModal.classList.add('scale-95');
        }

        setTimeout(() => {
            regOverlay.classList.add('hidden');
            window.hideAllModals();
        }, 300);
    };

    if (regOverlay) {
        regOverlay.addEventListener('click', function (e) {
            if (e.target === this) window.closeRegisterModal();
        });
    }

    window.showManualForm = function showManualForm() {
        window.hideAllModals();
        animateIn(modalRegManual);
    };

    window.showMainRegister = function showMainRegister() {
        window.hideAllModals();
        animateIn(modalRegMain);
    };

    window.showFailedModal = function showFailedModal() {
        window.hideAllModals();
        animateIn(modalRegFailed);
    };

    window.handleRegisterSubmit = async function handleRegisterSubmit(e) {
        e.preventDefault();
        const btn = document.getElementById('regSubmitBtn');
        const btnText = document.getElementById('regBtnText');
        const spinner = document.getElementById('regBtnSpinner');

        btn.disabled = true;
        btnText.textContent = 'Memproses...';
        spinner.classList.remove('hidden');

        const formData = new FormData();
        formData.append('name', document.getElementById('regName').value);
        formData.append('email', document.getElementById('regEmail').value);
        formData.append('phone', document.getElementById('regPhone').value);
        formData.append('password', document.getElementById('regPassword').value);
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        try {
            const response = await fetch(regPostUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken || '',
                    Accept: 'application/json',
                },
                body: formData,
            });

            if (response.ok) {
                window.hideAllModals();
                animateIn(modalRegSuccess);
                setTimeout(() => {
                    const pendingUrl = sessionStorage.getItem('pending_redirect');
                    if (pendingUrl) {
                        sessionStorage.removeItem('pending_redirect');
                        window.location.href = pendingUrl;
                    } else {
                        window.location.reload();
                    }
                }, 1500);
            } else {
                window.showFailedModal();
            }
        } catch (error) {
            console.error(error);
            window.showFailedModal();
        } finally {
            btn.disabled = false;
            btnText.textContent = 'Daftar';
            spinner.classList.add('hidden');
        }
    };

    window.startResendCountdown = function startResendCountdown() {
        const btn = document.getElementById('resendVerifBtn');
        const statusText = document.getElementById('verifStatusText');

        setTimeout(() => {
            if (statusText) {
                const emailEl = document.getElementById('verifEmailDisplay');
                statusText.innerHTML = `Tautan verifikasi telah dikirim ke <br><span class="text-blue-600 font-bold">${emailEl ? emailEl.textContent : ''}</span>`;
            }
        }, 3000);

        if (resendTimer) clearInterval(resendTimer);
        resendSeconds = 60;
        btn.disabled = true;
        btn.textContent = `Kirim Ulang (${resendSeconds}s)`;

        resendTimer = setInterval(() => {
            resendSeconds--;
            if (resendSeconds <= 0) {
                clearInterval(resendTimer);
                btn.disabled = false;
                btn.textContent = 'Kirim Ulang Email';
            } else {
                btn.textContent = `Kirim Ulang (${resendSeconds}s)`;
            }
        }, 1000);
    };

    window.resendVerification = async function resendVerification() {
        const btn = document.getElementById('resendVerifBtn');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        btn.disabled = true;
        btn.textContent = 'Mengirim...';

        try {
            const response = await fetch(verifSendUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken || '',
                    Accept: 'application/json',
                },
            });

            if (response.ok) {
                window.startResendCountdown();
                alert('Email verifikasi berhasil dikirim ulang! Silakan periksa folder Inbox atau Spam Anda.');
            } else {
                alert('Gagal mengirim ulang email. Silakan coba lagi nanti.');
                btn.disabled = false;
                btn.textContent = 'Kirim Ulang Email';
            }
        } catch (error) {
            console.error(error);
            alert('Terjadi kesalahan koneksi.');
            btn.disabled = false;
            btn.textContent = 'Kirim Ulang Email';
        }
    };

    window.finishVerification = function finishVerification() {
        window.hideAllModals();
        animateIn(modalRegSuccess);
        setTimeout(() => {
            const pendingUrl = sessionStorage.getItem('pending_redirect');
            if (pendingUrl) {
                sessionStorage.removeItem('pending_redirect');
                window.location.href = pendingUrl;
            } else {
                window.location.reload();
            }
        }, 1500);
    };

    window.togglePasswordVisibility = function togglePasswordVisibility(inputId) {
        const input = document.getElementById(inputId);
        const eyeIcon = document.getElementById(`${inputId}-eye`);
        const eyeSlashIcon = document.getElementById(`${inputId}-eye-slash`);
        if (!input || !eyeIcon || !eyeSlashIcon) return;

        if (input.type === 'password') {
            input.type = 'text';
            eyeIcon.classList.add('hidden');
            eyeSlashIcon.classList.remove('hidden');
        } else {
            input.type = 'password';
            eyeIcon.classList.remove('hidden');
            eyeSlashIcon.classList.add('hidden');
        }
    };
}
