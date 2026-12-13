document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('otpVerifyForm');
    const otpInputs = document.querySelectorAll('.tr-otp-input');
    const otpHiddenInput = document.getElementById('otpHiddenInput');

    const otpSection = document.getElementById('otpCodeSection');
    const recoverySection = document.getElementById('recoveryCodeSection');
    const recoveryInput = document.getElementById('recovery_code');
    const toggleBtn = document.getElementById('toggleRecoveryMode');
    const titleEl = document.getElementById('verifyTitle');
    const subtitleEl = document.getElementById('verifySubtitle');

    const countdownEl = document.getElementById('otpCountdown');
    const timerText = document.getElementById('otpTimerText');
    const resendBtn = document.getElementById('otpResendBtn');

    let isRecoveryMode = false;
    let timerInterval = null;

    // 1. عدّاد إعادة إرسال الرمز (60 ثانية)
    const startTimer = () => {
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

    startTimer();
    otpInputs[0]?.focus();

    resendBtn?.addEventListener('click', () => startTimer());

    // 2. التنقل التلقائي واللصق في خانات الـ 6 أرقام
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
            const pasted = (e.clipboardData || window.clipboardData)
                .getData('text')
                .replace(/\D/g, '')
                .slice(0, 6);

            pasted.split('').forEach((char, i) => {
                if (otpInputs[i]) otpInputs[i].value = char;
            });
            otpInputs[Math.min(pasted.length, otpInputs.length - 1)]?.focus();
        });
    });

    // 3. التبديل بين رمز OTP ورمز الاسترداد الاحتياطي
    toggleBtn?.addEventListener('click', () => {
        isRecoveryMode = !isRecoveryMode;

        otpSection.classList.toggle('d-none', isRecoveryMode);
        recoverySection.classList.toggle('d-none', !isRecoveryMode);

        otpInputs.forEach((input) => (input.required = !isRecoveryMode));
        recoveryInput.required = isRecoveryMode;

        if (isRecoveryMode) {
            titleEl.textContent = 'الدخول برمز الاسترداد';
            subtitleEl.textContent = 'أدخل أحد رموز الطوارئ الاحتياطية المحفوظة لديك';
            toggleBtn.innerHTML = '<i class="bi bi-shield-check ms-1"></i>استخدام رمز التحقق (6 أرقام)';
            recoveryInput.focus();
        } else {
            titleEl.textContent = 'التحقق بخطوتين (OTP / 2FA)';
            subtitleEl.textContent = 'أدخل الرمز المكون من 6 أرقام للمتابعة إلى حسابك';
            toggleBtn.innerHTML = '<i class="bi bi-key ms-1"></i>استخدام رمز الاسترداد الاحتياطي';
            otpInputs[0]?.focus();
        }
    });

    // 4. تجميع الأرقام الستة قبل الإرسال
    form?.addEventListener('submit', () => {
        if (!isRecoveryMode) {
            otpHiddenInput.value = Array.from(otpInputs).map((i) => i.value).join('');
        }
    });
});