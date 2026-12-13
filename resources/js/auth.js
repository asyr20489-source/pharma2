document.addEventListener('DOMContentLoaded', () => {
    const authContainer = document.getElementById('authContainer');
    const loginBox = document.getElementById('loginFormBox');
    const registerBox = document.getElementById('registerFormBox');

    // 1. التبديل المتحرك بين تسجيل الدخول وإنشاء الحساب
    const toggleAuthView = (mode) => {
        const toRegister = mode === 'register';
        authContainer.classList.toggle('sign-up-active', toRegister);

        const hideBox = toRegister ? loginBox : registerBox;
        const showBox = toRegister ? registerBox : loginBox;

        setTimeout(() => {
            hideBox.style.display = 'none';
            hideBox.classList.remove('is-entering');

            showBox.style.display = 'block';
            showBox.classList.add('is-entering');
        }, 250);
    };

    document.querySelectorAll('[data-auth-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => toggleAuthView(btn.dataset.authToggle));
    });

    // 2. إظهار وإخفاء كلمة المرور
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

    // 3. إدارة المراحل الثلاث لنموذج إنشاء الحساب
    const form = document.getElementById('multiStepRegisterForm');
    const stepPanes = document.querySelectorAll('.tr-step-pane');
    const stepItems = document.querySelectorAll('.tr-step-item');
    const stepperFill = document.getElementById('stepperFill');
    const stepSubtitle = document.getElementById('stepSubtitle');
    const prevBtn = document.getElementById('prevStepBtn');
    const nextBtn = document.getElementById('nextStepBtn');

    const subtitles = {
        1: 'المرحلة 1 من 3: البيانات الشخصية والحساب',
        2: 'المرحلة 2 من 3: بيانات الصيدلية والموقع',
        3: 'المرحلة 3 من 3: رفع الوثائق الرسمية',
    };

    let currentStep = 1;
    const totalSteps = 3;

    const updateStepperUI = () => {
        // إظهار المرحلة الحالية فقط
        stepPanes.forEach((pane) => {
            pane.classList.toggle('active', Number(pane.dataset.step) === currentStep);
        });

        // تحديث النقاط والخط
        stepItems.forEach((item) => {
            const stepNum = Number(item.dataset.stepDot);
            item.classList.toggle('active', stepNum === currentStep);
            item.classList.toggle('completed', stepNum < currentStep);

            const dot = item.querySelector('.tr-step-dot');
            dot.innerHTML = stepNum < currentStep ? '<i class="bi bi-check-lg"></i>' : stepNum;
        });

        stepperFill.style.width = `${((currentStep - 1) / (totalSteps - 1)) * 100}%`;
        stepSubtitle.textContent = subtitles[currentStep];

        // إظهار/إخفاء زر السابق
        prevBtn.classList.toggle('d-none', currentStep === 1);

        // تغيير نص الزر في المرحلة الأخيرة إلى "إنشاء حساب"
        if (currentStep === totalSteps) {
            nextBtn.innerHTML = '<i class="bi bi-check2-circle ms-1"></i><span>إنشاء حساب</span>';
        } else {
            nextBtn.innerHTML = '<span>التالي</span><i class="bi bi-arrow-left-short fs-5 align-middle"></i>';
        }
    };

    const validateCurrentStep = () => {
        const activePane = document.querySelector(`.tr-step-pane[data-step="${currentStep}"]`);
        const fields = activePane.querySelectorAll('input[required], select[required]');
        for (const field of fields) {
            if (!field.checkValidity()) {
                field.reportValidity();
                return false;
            }
        }
        return true;
    };

    nextBtn?.addEventListener('click', () => {
        if (!validateCurrentStep()) return;

        if (currentStep < totalSteps) {
            currentStep++;
            updateStepperUI();
        } else {
            form.submit();
        }
    });

    prevBtn?.addEventListener('click', () => {
        if (currentStep > 1) {
            currentStep--;
            updateStepperUI();
        }
    });

    // 4. تحديد الموقع الجغرافي (GPS)
    const detectBtn = document.getElementById('detectLocationBtn');
    const geoDisplay = document.getElementById('geo_location_display');
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');

    detectBtn?.addEventListener('click', () => {
        if (!navigator.geolocation) {
            geoDisplay.value = 'المتصفح لا يدعم تحديد الموقع';
            return;
        }

        detectBtn.disabled = true;
        detectBtn.innerHTML = '<span class="spinner-border spinner-border-sm ms-1"></span>جاري التحديد...';

        navigator.geolocation.getCurrentPosition(
            (pos) => {
                const lat = pos.coords.latitude.toFixed(6);
                const lng = pos.coords.longitude.toFixed(6);
                latInput.value = lat;
                lngInput.value = lng;
                geoDisplay.value = `${lat}, ${lng}`;
                detectBtn.disabled = false;
                detectBtn.innerHTML = '<i class="bi bi-check-circle-fill ms-1"></i>تم الرفع';
            },
            () => {
                geoDisplay.value = '';
                geoDisplay.placeholder = 'تعذّر الوصول للموقع، يرجى السماح بالصلاحية';
                detectBtn.disabled = false;
                detectBtn.innerHTML = '<i class="bi bi-geo-alt-fill ms-1"></i>رفع الموقع';
            }
        );
    });
});