document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('resetPasswordForm');
    const panes = document.querySelectorAll('[data-reset-step]');
    const dots = document.querySelectorAll('[data-reset-dot]');
    const fill = document.getElementById('resetStepperFill');
    const subtitle = document.getElementById('resetStepSubtitle');
    const prevBtn = document.getElementById('resetPrevBtn');
    const nextBtn = document.getElementById('resetNextBtn');

    const identifierInput = document.getElementById('reset_identifier');
    const sentTargetDisplay = document.getElementById('sentTargetDisplay');
    const otpInputs = document.querySelectorAll('.tr-otp-input');
    const otpFullCode = document.getElementById('otpFullCode');

    const countdownEl = document.getElementById('otpCountdown');
    const timerText = document.getElementById('resendTimerText');
    const resendBtn = document.getElementById('resendOtpBtn');

    const subtitles = {
        1: 'المرحلة 1 من 3: أدخل البريد الإلكتروني أو رقم الهاتف',
        2: 'المرحلة 2 من 3: أدخل رمز التحقق المرسل إليك',
        3: 'المرحلة 3 من 3: تعيين كلمة المرور الجديدة',
    };

    const nextLabels = {
        1: '<span>إرسال رمز التحقق</span><i class="bi bi-send-fill me-2 small"></i>',
        2: '<span>تحقق من الرمز</span><i class="bi bi-shield-check me-2"></i>',
        3: '<i class="bi bi-check2-circle ms-1"></i><span>حفظ كلمة المرور</span>',
    };

    let currentStep = 1;
    let timerInterval = null;

    // 1. عدّاد إعادة إرسال رمز OTP
    const startOtpTimer = () => {
        clearInterval(timerInterval);
        let seconds = 60;
        countdownEl.textContent = seconds;
        timerText.classList.remove('d-none');
        resendBtn.classList.add('d-none');

        timerInterval = setInterval(() => {
            seconds--;
            countdownEl.textContent = seconds;
            if (seconds <= 0) {
                clearInterval(timerInterval);
                timerText.classList.add('d-none');
                resendBtn.classList.remove('d-none');
            }
        }, 1000);
    };

    resendBtn?.addEventListener('click', () => {
        startOtpTimer();
    });

    // 2. تحديث واجهة المراحل
    const updateUI = () => {
        panes.forEach((pane) => {
            pane.classList.toggle('active', Number(pane.dataset.resetStep) === currentStep);
        });

        dots.forEach((item) => {
            const num = Number(item.dataset.resetDot);
            item.classList.toggle('active', num === currentStep);
            item.classList.toggle('completed', num < currentStep);
            const dot = item.querySelector('.tr-step-dot');
            dot.innerHTML = num < currentStep ? '<i class="bi bi-check-lg"></i>' : num;
        });

        fill.style.width = `${((currentStep - 1) / 2) * 100}%`;
        subtitle.textContent = subtitles[currentStep];
        nextBtn.innerHTML = nextLabels[currentStep];
        prevBtn.classList.toggle('d-none', currentStep === 1);

        if (currentStep === 2) {
            sentTargetDisplay.textContent = identifierInput.value.trim();
            otpInputs[0]?.focus();
            startOtpTimer();
        }
    };

    // 3. التحقق من الحقول قبل الانتقال
    const validateStep = () => {
        const activePane = document.querySelector(`[data-reset-step="${currentStep}"]`);
        const fields = activePane.querySelectorAll('input[required]');
        for (const field of fields) {
            if (!field.checkValidity()) {
                field.reportValidity();
                return false;
            }
        }

        if (currentStep === 2) {
            otpFullCode.value = Array.from(otpInputs).map((i) => i.value).join('');
        }

        if (currentStep === 3) {
            const pass = document.getElementById('new_password');
            const confirm = document.getElementById('new_password_confirmation');
            if (pass.value !== confirm.value) {
                confirm.setCustomValidity('كلمتا المرور غير متطابقتين');
                confirm.reportValidity();
                confirm.setCustomValidity('');
                return false;
            }
        }

        return true;
    };

    nextBtn?.addEventListener('click', () => {
        if (!validateStep()) return;

        if (currentStep < 3) {
            currentStep++;
            updateUI();
        } else {
            form.submit();
        }
    });

    prevBtn?.addEventListener('click', () => {
        if (currentStep > 1) {
            currentStep--;
            updateUI();
        }
    });

    // 4. التنقل التلقائي واللصق في خانات OTP
    otpInputs.forEach((input, idx) => {
        input.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/\D/g, '').slice(0, 1);
            if (e.target.value && idx < otpInputs.length - 1) {
                otpInputs[idx + 1].focus();
            }
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !input.value && idx > 0) {
                otpInputs[idx - 1].focus();
            }
        });

        input.addEventListener('paste', (e) => {
            e.preventDefault();
            const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
            pasted.split('').forEach((char, i) => {
                if (otpInputs[i]) otpInputs[i].value = char;
            });
            otpInputs[Math.min(pasted.length, otpInputs.length - 1)]?.focus();
        });
    });

    // 5. إظهار وإخفاء كلمة المرور
    document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.passwordToggle);
            const icon = btn.querySelector('i');
            if (!input || !icon) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            icon.classList.toggle('bi-eye', !isPassword);
            icon.classList.toggle('bi-eye-slash', isPassword);
        });
    });
});