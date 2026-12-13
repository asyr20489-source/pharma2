@extends('layouts.pharmacy')

@section('title', 'محادثات المرضى | منصة ترياق')

@push('styles')
    @vite(['resources/css/pharmacy/chat.css','resources/css/pharmacy/pos.css'])

@endpush

@section('content')
<div class="ph-dashboard-page">

    <!-- ترويسة الصفحة -->
    <div class="ph-surface-card d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="ph-card-title-group mb-0">
            <span class="ph-mini-badge"><i class="bi bi-chat-dots"></i></span>
            <div>
                <h2 class="mb-0">محادثات المرضى</h2>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="ph-badge-status success">
                <span class="tyq-ltr-en">4</span> رسائل غير مقروءة
            </span>
        </div>
    </div>

    <!-- هيكل المحادثات -->
    <div class="tyq-chat-layout">

        <!-- قائمة بطاقات المرضى -->
        <div class="ph-surface-card tyq-chat-sidebar">
            <div class="ph-pos-search-box flex-shrink-0">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control ph-pos-input" placeholder="بحث باسم المريض أو استفساره...">
            </div>

            <div class="tyq-patient-list">
                <!-- البطاقة 1 -->
                <a href="#" class="tyq-patient-card is-active">
                    <span class="tyq-patient-avatar">خ</span>
                    <div class="tyq-patient-meta">
                        <div class="tyq-patient-top">
                            <span class="tyq-patient-name">خالد عبدالله السقاف</span>
                            <small class="text-muted tyq-ltr-en">04:20 PM</small>
                        </div>
                        <div class="tyq-patient-preview">مرفق صورة وصفة طبية للاستفسار عن البديل</div>
                        <div class="tyq-patient-bottom">
                            <span class="ph-badge-status info py-0 px-2" style="font-size: 0.7rem;">وصفة طبية</span>
                            <span class="tyq-unread-pill tyq-ltr-en">2</span>
                        </div>
                    </div>
                </a>

                <!-- البطاقة 2 -->
                <a href="#" class="tyq-patient-card">
                    <span class="tyq-patient-avatar">م</span>
                    <div class="tyq-patient-meta">
                        <div class="tyq-patient-top">
                            <span class="tyq-patient-name">مريم علي الحداد</span>
                            <small class="text-muted tyq-ltr-en">03:45 PM</small>
                        </div>
                        <div class="tyq-patient-preview">هل يتوفر Augmentin 1g في الفرع الآن؟</div>
                        <div class="tyq-patient-bottom">
                            <span class="ph-badge-status success py-0 px-2" style="font-size: 0.7rem;">توفر دواء</span>
                            <span class="tyq-unread-pill tyq-ltr-en">1</span>
                        </div>
                    </div>
                </a>

                <!-- البطاقة 3 -->
                <a href="#" class="tyq-patient-card">
                    <span class="tyq-patient-avatar">ع</span>
                    <div class="tyq-patient-meta">
                        <div class="tyq-patient-top">
                            <span class="tyq-patient-name">عمر صالح باحميد</span>
                            <small class="text-muted tyq-ltr-en">02:10 PM</small>
                        </div>
                        <div class="tyq-patient-preview">كم سعر علبة Panadol Extra؟</div>
                        <div class="tyq-patient-bottom">
                            <span class="ph-badge-status warning py-0 px-2" style="font-size: 0.7rem;">استفسار سعر</span>
                            <span class="tyq-unread-pill tyq-ltr-en">1</span>
                        </div>
                    </div>
                </a>

                <!-- البطاقة 4 (يظهر جزء منها والباقي في الاسكرول) -->
                <a href="#" class="tyq-patient-card">
                    <span class="tyq-patient-avatar">ن</span>
                    <div class="tyq-patient-meta">
                        <div class="tyq-patient-top">
                            <span class="tyq-patient-name">نادية حسن المقطري</span>
                            <small class="text-muted tyq-ltr-en">11:30 AM</small>
                        </div>
                        <div class="tyq-patient-preview">شكراً جزيلاً على التوضيح السريع</div>
                        <div class="tyq-patient-bottom">
                            <span class="text-muted" style="font-size: 0.72rem;">تم الرد</span>
                        </div>
                    </div>
                </a>

                <!-- البطاقة 5 (في الاسكرول) -->
                <a href="#" class="tyq-patient-card">
                    <span class="tyq-patient-avatar">س</span>
                    <div class="tyq-patient-meta">
                        <div class="tyq-patient-top">
                            <span class="tyq-patient-name">سمير عبدالواسع العولقي</span>
                            <small class="text-muted tyq-ltr-en">أمس</small>
                        </div>
                        <div class="tyq-patient-preview">هل يوجد بديل مصري بنفس المادة الفعالة؟</div>
                        <div class="tyq-patient-bottom">
                            <span class="text-muted" style="font-size: 0.72rem;">تم الرد</span>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- غرفة المحادثة -->
        <div class="ph-surface-card tyq-chat-room">

            <!-- رأس المحادثة الثابت -->
            <div class="tyq-chat-header">
                <div class="d-flex align-items-center gap-2">
                    <span class="tyq-patient-avatar">خ</span>
                    <div>
                        <h6 class="fw-bold mb-0">خالد عبدالله السقاف</h6>
                        <small class="text-muted tyq-ltr-en">+967-771-402-819</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="ph-badge-status info">وصفة طبية</span>
                    <button type="button" class="ph-action-tile py-1 px-2">
                        <i class="bi bi-check2-all"></i>
                        <span>تحديد كمقروء</span>
                    </button>
                </div>
            </div>

            <!-- منطقة الرسائل القابلة للتمرير -->
            <div class="tyq-chat-thread">
                <div class="tyq-msg-item incoming">
                    <div class="tyq-msg-box">
                        السلام عليكم، لو سمحتم هل يتوفر لديكم مضاد <strong class="tyq-ltr-en">Augmentin 1g</strong>؟
                    </div>
                    <small class="text-muted mt-1 tyq-ltr-en">04:18 PM</small>
                </div>

                <div class="tyq-msg-item outgoing">
                    <div class="tyq-msg-box">
                        وعليكم السلام أهلاً بك في صيدلية الشفاء الحديثة. نعم متوفر حالياً بسعر <strong class="tyq-ltr-en">4,800 ر.ي</strong> للعلبة.
                    </div>
                    <small class="text-muted mt-1 align-self-end tyq-ltr-en">04:19 PM</small>
                </div>

                <div class="tyq-msg-item incoming">
                    <div class="tyq-msg-box">
                        ممتاز، وهل يتوفر الدواء الموضح في هذه الروشتة؟
                        <div class="tyq-rx-badge">
                            <i class="bi bi-file-earmark-medical"></i>
                            <span>وصفة طبية مرفقة (<span class="tyq-ltr-en">RX-2026.jpg</span>)</span>
                        </div>
                    </div>
                    <small class="text-muted mt-1 tyq-ltr-en">04:20 PM</small>
                </div>

                <div class="tyq-msg-item outgoing">
                    <div class="tyq-msg-box">
                        نعم أخي الكريم، الصنف المكتوب في الوصفة متوفر لدينا ويمكنك المرور لاستلامه في أي وقت.
                    </div>
                    <small class="text-muted mt-1 align-self-end tyq-ltr-en">04:21 PM</small>
                </div>
            </div>

            <!-- شريط الإرسال والمرفقات المثبت في الأسفل -->
            <form action="#" method="POST" class="tyq-chat-composer">
                @csrf
                <button type="button" class="ph-action-tile py-2 px-3" title="إرفاق صورة أو ملف">
                    <i class="bi bi-paperclip"></i>
                    <span class="d-none d-sm-inline">مرفق</span>
                </button>
                <input type="text"
                       name="message"
                       class="form-control ph-pos-input flex-grow-1"
                       placeholder="اكتب ردك للمريض هنا..."
                       required>
                <button type="submit" class="ph-action-tile primary py-2 px-3">
                    <i class="bi bi-send"></i>
                    <span>إرسال</span>
                </button>
            </form>

        </div>

    </div>

</div>
@endsection