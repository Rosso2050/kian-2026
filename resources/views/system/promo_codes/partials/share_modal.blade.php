{{-- Promo Code Details & Share Modal + Instant Copy Script --}}
<style>
    .promo-toast-notification {
        position: fixed;
        bottom: 25px;
        left: 25px;
        z-index: 999999;
        background: #0f172a;
        color: #ffffff;
        padding: 14px 20px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.35);
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 13px;
        animation: promoToastSlideIn 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        border-right: 4px solid #10b981;
        max-width: 440px;
    }
    @keyframes promoToastSlideIn {
        from { transform: translateY(30px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    .promo-detail-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 14px;
        height: 100%;
        transition: border-color .2s ease;
    }
    .promo-detail-box:hover {
        border-color: #0284c7;
    }
    .promo-detail-label {
        font-size: 11px;
        text-transform: uppercase;
        color: #64748b;
        font-weight: 600;
        margin-bottom: 3px;
        display: block;
    }
    .promo-detail-val {
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        word-break: break-word;
    }
</style>

{{-- Modal --}}
<div class="modal fade" id="promoShareModal" tabindex="-1" role="dialog" aria-labelledby="promoShareModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 14px; overflow: hidden; border: none; box-shadow: 0 20px 40px rgba(0,0,0,0.25);">
            <div class="modal-header bg-primary text-white" style="padding: 14px 20px;">
                <h5 class="modal-title font-weight-bold" id="promoShareModalLabel" style="font-size: 16px;">
                    <i class="fa fa-share-alt mr-1"></i> تفاصيل ومشاركة كود الخصم: <span id="modalCodeHeader" class="badge badge-light text-primary font-weight-bold ml-1" style="font-size: 15px; letter-spacing: 1px;"></span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.9;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 20px; background: #f8fafc;">
                {{-- Quick Details Grid --}}
                <div class="row mb-3">
                    <div class="col-md-6 col-lg-3 mb-2">
                        <div class="promo-detail-box">
                            <span class="promo-detail-label"><i class="fa fa-ticket-alt text-primary"></i> كود الخصم</span>
                            <div class="d-flex align-items-center justify-content-between mt-1">
                                <span class="promo-detail-val text-primary font-mono" id="modalFieldCode" style="font-size: 15px; letter-spacing: 1px;">-</span>
                                <button type="button" class="btn btn-xs btn-outline-secondary" id="btnModalCopyCodeOnly" title="نسخ الكود فقط">
                                    <i class="fa fa-copy"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 mb-2">
                        <div class="promo-detail-box">
                            <span class="promo-detail-label"><i class="fa fa-percent text-success"></i> قيمة الخصم</span>
                            <span class="promo-detail-val text-success" id="modalFieldDiscount">-</span>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 mb-2">
                        <div class="promo-detail-box">
                            <span class="promo-detail-label"><i class="fa fa-globe text-primary"></i> مجموعة الدول</span>
                            <span class="promo-detail-val text-info" id="modalFieldCountryGroup">-</span>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 mb-2">
                        <div class="promo-detail-box">
                            <span class="promo-detail-label"><i class="fa fa-shopping-cart text-info"></i> الحد الأدنى للطلب</span>
                            <span class="promo-detail-val" id="modalFieldMinOrder">-</span>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-2">
                        <div class="promo-detail-box">
                            <span class="promo-detail-label"><i class="fa fa-calendar-alt text-warning"></i> الصلاحية</span>
                            <span class="promo-detail-val" id="modalFieldValidity" style="font-size: 12px;">-</span>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 mb-2">
                        <div class="promo-detail-box">
                            <span class="promo-detail-label"><i class="fa fa-sync-alt text-primary"></i> الاستخدام المتبقي</span>
                            <span class="promo-detail-val" id="modalFieldUsage">-</span>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 mb-2">
                        <div class="promo-detail-box">
                            <span class="promo-detail-label"><i class="fa fa-th-large text-secondary"></i> الأقسام المشمولة</span>
                            <span class="promo-detail-val" id="modalFieldCategories">-</span>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-6 mb-2">
                        <div class="promo-detail-box">
                            <span class="promo-detail-label"><i class="fa fa-credit-card text-dark"></i> طرق الدفع المتاحة</span>
                            <span class="promo-detail-val" id="modalFieldPayment">-</span>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 mb-2">
                        <div class="promo-detail-box">
                            <span class="promo-detail-label"><i class="fa fa-user text-primary"></i> الحد لكل عميل</span>
                            <span class="promo-detail-val" id="modalFieldUserLimit">-</span>
                        </div>
                    </div>
                </div>

                {{-- Formatted share message --}}
                <div class="form-group mb-2">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <label class="font-weight-bold text-dark mb-0" style="font-size: 13px;">
                            <i class="fa fa-comment-dots text-primary"></i> النص الجاهز للمشاركة (يمكنك نسخه أو التعديل عليه مباشرة قبل الإرسال):
                        </label>
                        <span class="badge badge-secondary">جاهز للصق والمشاركة</span>
                    </div>
                    <textarea id="modalShareTextarea" class="form-control" rows="8" style="direction: rtl; font-size: 13px; line-height: 1.8; background: #ffffff; border-color: #cbd5e1; font-family: inherit; border-radius: 8px;"></textarea>
                </div>

                {{-- Quick Social Share Links & Actions --}}
                <div class="d-flex flex-wrap align-items-center justify-content-between mt-3 pt-3 border-top">
                    <div class="mb-2 mb-md-0">
                        <span class="text-muted small ml-2 font-weight-bold">مشاركة فورية:</span>
                        <a href="#" id="modalShareWhatsapp" target="_blank" class="btn btn-sm btn-success mr-1 font-weight-bold">
                            <i class="fa fa-whatsapp"></i> واتساب
                        </a>
                        <a href="#" id="modalShareTelegram" target="_blank" class="btn btn-sm btn-info mr-1 font-weight-bold">
                            <i class="fa fa-paper-plane"></i> تليجرام
                        </a>
                        <a href="#" id="modalPreviewUrl" target="_blank" class="btn btn-sm btn-outline-dark">
                            <i class="fa fa-external-link"></i> صفحة العرض
                        </a>
                    </div>
                    <div>
                        <button type="button" class="btn btn-primary font-weight-bold" id="btnModalCopyAll">
                            <i class="fa fa-copy"></i> نسخ النص كاملاً
                        </button>
                        <button type="button" class="btn btn-secondary mr-1" data-dismiss="modal">إغلاق</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    // Universal copy function with fallback
    function copyTextToClipboard(text, callback) {
        if (!text) return;
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(function() {
                if (typeof callback === 'function') callback(true);
            }).catch(function() {
                fallbackCopy(text, callback);
            });
        } else {
            fallbackCopy(text, callback);
        }
    }

    function fallbackCopy(text, callback) {
        var textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.position = "fixed";
        textArea.style.left = "-999999px";
        textArea.style.top = "-999999px";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        var successful = false;
        try {
            successful = document.execCommand('copy');
        } catch (err) {
            successful = false;
        }
        document.body.removeChild(textArea);
        if (typeof callback === 'function') callback(successful);
    }

    // Floating toast alert
    function showPromoToast(code, fullText, details) {
        var existing = document.getElementById('promoGlobalToast');
        if (existing) existing.remove();

        var toast = document.createElement('div');
        toast.id = 'promoGlobalToast';
        toast.className = 'promo-toast-notification';
        toast.innerHTML = 
            '<i class="fa fa-check-circle" style="color: #10b981; font-size: 22px; flex-shrink: 0;"></i>' +
            '<div style="flex-grow: 1;">' +
                '<div style="font-weight: 700; margin-bottom: 2px;">تم نسخ تفاصيل كود الخصم (' + escapeHtml(code) + ') بنجاح!</div>' +
                '<div style="font-size: 12px; color: #cbd5e1;">تم نسخ جميع التفاصيل والشروط للحافظة. ' +
                    '<a href="javascript:void(0)" class="open-modal-from-toast" style="color: #38bdf8; text-decoration: underline; font-weight: 700; margin-right: 4px;">[معاينة ومشاركة]</a>' +
                '</div>' +
            '</div>' +
            '<button type="button" style="background:none; border:none; color:#94a3b8; font-size:18px; cursor:pointer; padding: 0 4px;" onclick="this.parentElement.remove()">&times;</button>';

        document.body.appendChild(toast);

        toast.querySelector('.open-modal-from-toast').addEventListener('click', function() {
            toast.remove();
            populateAndOpenModal(details, fullText);
        });

        setTimeout(function() {
            if (toast && toast.parentElement) {
                toast.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(20px)';
                setTimeout(function() { if (toast.parentElement) toast.remove(); }, 400);
            }
        }, 5000);
    }

    function escapeHtml(text) {
        if (!text) return '';
        var div = document.createElement('div');
        div.innerText = text;
        return div.innerHTML;
    }

    function populateAndOpenModal(details, fullText) {
        if (!details && fullText) {
            details = { code: '', full_text: fullText };
        }
        if (!details) return;

        var code = details.code || '';
        document.getElementById('modalCodeHeader').innerText = code;
        document.getElementById('modalFieldCode').innerText = code;
        document.getElementById('modalFieldDiscount').innerText = details.discount || '-';
        document.getElementById('modalFieldCountryGroup').innerText = details.country_group || 'عام (كل المجموعات)';
        document.getElementById('modalFieldMinOrder').innerText = details.min_order || 'بدون حد أدنى';
        document.getElementById('modalFieldCategories').innerText = details.categories || 'جميع الأقسام';
        document.getElementById('modalFieldPayment').innerText = details.payment_methods || 'جميع طرق الدفع';
        document.getElementById('modalFieldValidity').innerText = details.validity || 'مفتوح الصلاحية';
        document.getElementById('modalFieldUsage').innerText = details.usage || 'غير محدود';
        document.getElementById('modalFieldUserLimit').innerText = details.user_limit || 'غير محدود';

        var shareText = fullText || details.full_text || '';
        var textarea = document.getElementById('modalShareTextarea');
        textarea.value = shareText;

        updateSocialLinks(shareText, details.url);

        textarea.oninput = function() {
            updateSocialLinks(textarea.value, details.url);
        };

        if (typeof jQuery !== 'undefined' && typeof jQuery.fn.modal !== 'undefined') {
            jQuery('#promoShareModal').modal('show');
        }
    }

    function updateSocialLinks(text, rawUrl) {
        var encodedText = encodeURIComponent(text || '');
        var whatsappBtn = document.getElementById('modalShareWhatsapp');
        var telegramBtn = document.getElementById('modalShareTelegram');
        var previewBtn = document.getElementById('modalPreviewUrl');

        if (whatsappBtn) {
            whatsappBtn.href = 'https://api.whatsapp.com/send?text=' + encodedText;
        }
        if (telegramBtn) {
            telegramBtn.href = 'https://t.me/share/url?url=' + encodeURIComponent(rawUrl || '') + '&text=' + encodedText;
        }
        if (previewBtn) {
            previewBtn.href = rawUrl || '#';
        }
    }

    // Attach click listeners to all copy buttons
    document.addEventListener('DOMContentLoaded', function() {
        initPromoCopyButtons();
    });

    if (document.readyState === 'interactive' || document.readyState === 'complete') {
        initPromoCopyButtons();
    }

    function initPromoCopyButtons() {
        document.querySelectorAll('.btn-copy-details').forEach(function(btn) {
            if (btn.dataset.promoCopyBound) return;
            btn.dataset.promoCopyBound = 'true';

            btn.addEventListener('click', function(e) {
                e.preventDefault();
                var text = btn.getAttribute('data-clipboard');
                var code = btn.getAttribute('data-code') || '';
                var details = null;
                try {
                    details = JSON.parse(btn.getAttribute('data-details'));
                } catch(err) {
                    details = { code: code, full_text: text };
                }

                var originalHtml = btn.innerHTML;
                copyTextToClipboard(text, function(success) {
                    if (success) {
                        btn.innerHTML = '<i class="fa fa-check text-success"></i> تم النسخ!';
                        btn.classList.add('btn-success');
                        btn.classList.remove('btn-outline-primary', 'btn-outline-secondary');
                        setTimeout(function() {
                            btn.innerHTML = originalHtml;
                            btn.classList.remove('btn-success');
                            btn.classList.add('btn-outline-primary');
                        }, 2200);

                        showPromoToast(code, text, details);
                    } else {
                        populateAndOpenModal(details, text);
                    }
                });
            });
        });

        document.querySelectorAll('.btn-open-share-modal').forEach(function(btn) {
            if (btn.dataset.promoModalBound) return;
            btn.dataset.promoModalBound = 'true';

            btn.addEventListener('click', function(e) {
                e.preventDefault();
                var code = btn.getAttribute('data-code') || '';
                var details = null;
                try {
                    details = JSON.parse(btn.getAttribute('data-details'));
                } catch(err) {
                    details = { code: code, full_text: '' };
                }
                var text = details.full_text || btn.getAttribute('data-clipboard') || '';
                populateAndOpenModal(details, text);
            });
        });

        var btnModalCopyAll = document.getElementById('btnModalCopyAll');
        if (btnModalCopyAll && !btnModalCopyAll.dataset.bound) {
            btnModalCopyAll.dataset.bound = 'true';
            btnModalCopyAll.addEventListener('click', function() {
                var text = document.getElementById('modalShareTextarea').value;
                copyTextToClipboard(text, function() {
                    btnModalCopyAll.innerHTML = '<i class="fa fa-check"></i> تم نسخ النص كاملاً!';
                    btnModalCopyAll.classList.add('btn-success');
                    btnModalCopyAll.classList.remove('btn-primary');
                    setTimeout(function() {
                        btnModalCopyAll.innerHTML = '<i class="fa fa-copy"></i> نسخ النص كاملاً';
                        btnModalCopyAll.classList.remove('btn-success');
                        btnModalCopyAll.classList.add('btn-primary');
                    }, 2200);
                });
            });
        }

        var btnModalCopyCodeOnly = document.getElementById('btnModalCopyCodeOnly');
        if (btnModalCopyCodeOnly && !btnModalCopyCodeOnly.dataset.bound) {
            btnModalCopyCodeOnly.dataset.bound = 'true';
            btnModalCopyCodeOnly.addEventListener('click', function() {
                var code = document.getElementById('modalFieldCode').innerText;
                copyTextToClipboard(code, function() {
                    btnModalCopyCodeOnly.innerHTML = '<i class="fa fa-check text-success"></i>';
                    setTimeout(function() {
                        btnModalCopyCodeOnly.innerHTML = '<i class="fa fa-copy"></i>';
                    }, 2000);
                });
            });
        }
    }

    window.openPromoShareModal = populateAndOpenModal;
})();
</script>
