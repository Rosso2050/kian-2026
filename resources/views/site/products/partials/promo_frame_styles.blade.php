@once
    <style>
        /* Category listing promo frame */
        .product-default.is-promo-product {
            position: relative;
            border-radius: 18px;
            overflow: hidden;
            border: 2px solid transparent;
            background:
                linear-gradient(#fff, #fff) padding-box,
                linear-gradient(135deg, #f59e0b, #ef4444, #f97316) border-box;
            box-shadow:
                0 12px 32px rgba(245, 158, 11, 0.22),
                0 0 0 1px rgba(255, 255, 255, 0.6) inset;
            transform: translateY(0);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .product-default.is-promo-product:hover {
            transform: translateY(-4px);
            box-shadow:
                0 18px 40px rgba(245, 158, 11, 0.28),
                0 0 0 1px rgba(255, 255, 255, 0.7) inset;
        }

        .product-default.is-promo-product figure {
            position: relative;
        }

        .product-default.is-promo-product .product-details {
            background: linear-gradient(180deg, rgba(255, 251, 235, 0.65), #fff);
            padding-top: 8px;
        }

        .product-default.is-promo-product .price-box .product-price {
            color: #ea580c;
            font-weight: 800;
        }

        .product-promo-ribbon {
            position: absolute;
            top: 14px;
            left: 14px;
            z-index: 3;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #fff;
            background: linear-gradient(135deg, #f97316, #dc2626);
            box-shadow: 0 6px 18px rgba(220, 38, 38, 0.35);
        }

        html[dir="rtl"] .product-promo-ribbon {
            left: auto;
            right: 14px;
        }

        .product-default.is-promo-product .product-promo-notice {
            margin: 10px 12px 14px;
        }

        /* Single product page promo frame */
        .product-show-promo-frame {
            position: relative;
            border-radius: 22px;
            padding: 18px;
            margin-bottom: 24px;
            border: 2px solid transparent;
            background:
                linear-gradient(#fff, #fff) padding-box,
                linear-gradient(135deg, #f59e0b, #ef4444, #fb923c) border-box;
            box-shadow:
                0 16px 48px rgba(245, 158, 11, 0.2),
                0 0 0 1px rgba(255, 255, 255, 0.65) inset;
        }

        .product-show-promo-frame::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            border-radius: 20px 20px 0 0;
            background: linear-gradient(90deg, #f59e0b, #ef4444, #f97316, #f59e0b);
            background-size: 200% 100%;
            animation: productPromoShimmer 3s linear infinite;
        }

        .product-show-promo-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 800;
            color: #9a3412;
            background: linear-gradient(135deg, rgba(254, 243, 199, 0.95), rgba(255, 237, 213, 0.95));
            border: 1px solid rgba(245, 158, 11, 0.35);
        }

        .product-show-promo-frame .item-price {
            color: #ea580c !important;
            font-weight: 800;
        }

        .product-show-promo-frame .product-promo-notice {
            margin-top: 12px;
        }

        @keyframes productPromoShimmer {
            0% { background-position: 0% 50%; }
            100% { background-position: 200% 50%; }
        }

        @media (max-width: 767px) {
            .product-show-promo-frame {
                padding: 12px;
                border-radius: 16px;
            }

            .product-default.is-promo-product {
                border-radius: 14px;
            }
        }
    </style>
@endonce
