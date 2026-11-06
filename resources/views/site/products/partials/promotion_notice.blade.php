@php
    $promoService = app(\App\Services\ProductPromotionService::class);
@endphp

@if($promoService->shouldShowPromotionNotice($product))
    <div class="product-promo-notice">
        <div class="product-promo-notice__icon">🔥</div>
        <div class="product-promo-notice__content">
            <div class="product-promo-notice__title">{{ __('lang.limited_time_offer') }}</div>
            <div class="product-promo-notice__text">{{ __('lang.special_promotional_price_valid_until') }}</div>
            <div class="product-promo-notice__date">{{ $productPromotion['formatted'] ?? '' }}</div>
            <div class="product-promo-notice__countdown-wrap">
                <span class="product-promo-notice__countdown-label">{{ __('lang.promo_ends_in') }}</span>
                <span class="product-promo-countdown"
                      data-expires="{{ $productPromotion['expires_timestamp'] ?? '' }}">--:--:--</span>
            </div>
        </div>
    </div>
@endif

@once
    <style>
        .product-promo-notice {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin: 14px 0 18px;
            padding: 16px 18px;
            border-radius: 14px;
            border: 1px solid rgba(245, 158, 11, 0.45);
            background: linear-gradient(135deg, rgba(254, 243, 199, 0.95), rgba(255, 237, 213, 0.95));
            box-shadow: 0 10px 30px rgba(245, 158, 11, 0.15);
        }
        .product-promo-notice__icon {
            font-size: 28px;
            line-height: 1;
            flex-shrink: 0;
        }
        .product-promo-notice__title {
            font-weight: 800;
            color: #9a3412;
            margin-bottom: 4px;
            font-size: 15px;
        }
        .product-promo-notice__text {
            color: #7c2d12;
            font-size: 13px;
            line-height: 1.4;
        }
        .product-promo-notice__date {
            margin-top: 6px;
            font-weight: 700;
            color: #c2410c;
            font-size: 14px;
        }
        .product-promo-notice__countdown-wrap {
            margin-top: 10px;
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid rgba(234, 88, 12, 0.25);
        }
        .product-promo-notice__countdown-label {
            font-size: 12px;
            font-weight: 700;
            color: #9a3412;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .product-promo-countdown {
            font-family: "Courier New", Courier, monospace;
            font-size: 16px;
            font-weight: 800;
            color: #ea580c;
            min-width: 110px;
            text-align: center;
        }
        .product-promo-countdown.is-ended {
            color: #b91c1c;
            font-size: 13px;
            font-family: inherit;
            min-width: auto;
        }
        @media (max-width: 767px) {
            .product-promo-notice {
                padding: 14px;
            }
            .product-promo-notice__icon {
                font-size: 24px;
            }
            .product-promo-countdown {
                font-size: 14px;
            }
        }
    </style>
    <script>
        (function () {
            function pad(n) {
                return n < 10 ? '0' + n : String(n);
            }

            function formatCountdown(ms) {
                if (ms <= 0) {
                    return null;
                }

                var totalSeconds = Math.floor(ms / 1000);
                var days = Math.floor(totalSeconds / 86400);
                var hours = Math.floor((totalSeconds % 86400) / 3600);
                var minutes = Math.floor((totalSeconds % 3600) / 60);
                var seconds = totalSeconds % 60;

                if (days > 0) {
                    return days + 'd ' + pad(hours) + ':' + pad(minutes) + ':' + pad(seconds);
                }

                return pad(hours) + ':' + pad(minutes) + ':' + pad(seconds);
            }

            function tickCountdowns() {
                var nodes = document.querySelectorAll('.product-promo-countdown[data-expires]');
                var now = Date.now();
                var endedLabel = @json(__('lang.promo_ended'));

                nodes.forEach(function (node) {
                    var expires = parseInt(node.getAttribute('data-expires'), 10);
                    if (!expires) {
                        return;
                    }

                    var remaining = expires - now;
                    var formatted = formatCountdown(remaining);

                    if (!formatted) {
                        node.textContent = endedLabel;
                        node.classList.add('is-ended');
                        return;
                    }

                    node.textContent = formatted;
                    node.classList.remove('is-ended');
                });
            }

            tickCountdowns();
            setInterval(tickCountdowns, 1000);
        })();
    </script>
@endonce
