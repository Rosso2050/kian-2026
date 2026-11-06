<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>إيصال استرجاع منتجات — {{ $user->fullname }} [{{ $user->ref_id }}]</title>
    <style>
        * {
            font-family: Cairo, Tahoma, Arial, sans-serif;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px;
            background: #fff;
            color: #111;
            direction: rtl;
            text-align: right;
        }

        .sheet {
            max-width: 800px;
            margin: 0 auto;
            border: 2px solid #222;
            padding: 40px 48px;
            min-height: 90vh;
        }

        h1 {
            text-align: center;
            font-size: 28px;
            margin: 0 0 36px;
            text-decoration: underline;
        }

        .line {
            font-size: 18px;
            line-height: 2.1;
            margin: 0 0 10px;
        }

        .fill {
            display: inline-block;
            min-width: 280px;
            border-bottom: 1px solid #333;
            padding: 0 8px;
            font-weight: 700;
        }

        .fill.short {
            min-width: 160px;
        }

        .para {
            font-size: 17px;
            line-height: 2.15;
            margin: 18px 0 28px;
            text-align: justify;
        }

        .footer {
            margin-top: 48px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .sign {
            text-align: center;
            min-width: 220px;
        }

        .sign .label {
            font-size: 17px;
            margin-bottom: 40px;
        }

        .sign .name {
            border-top: 1px solid #333;
            padding-top: 8px;
            font-weight: 700;
        }

        .no-print {
            text-align: center;
            margin-bottom: 16px;
        }

        @media print {
            body {
                padding: 0;
            }

            .no-print {
                display: none !important;
            }

            .sheet {
                border: none;
                padding: 20px;
                min-height: auto;
            }
        }
    </style>
</head>
<body onload="window.print()">
<div class="no-print">
    <button onclick="window.print()" style="padding:8px 18px;font-size:16px;cursor:pointer;">طباعة</button>
</div>

<div class="sheet">
    <h1>إيصال استرجاع منتجات</h1>

    <p class="line">
        استلمت انا /
        <span class="fill">{{ $user->fullname ?: '...............................' }}</span>
    </p>

    <p class="line">
        مقيم /
        <span class="fill">{{ $user->address ?: '.......................................' }}</span>
    </p>

    <p class="line">
        بطاقة رقم قومي
        <span class="fill short">{{ $user->national_id ?: '.................................' }}</span>
    </p>

    <p class="para">
        قيمة ما قمت بسداده حيث اننى تعاقدت على منتجات من موقع شركة كيان تيم لتكنولوجيا المعلومات والتجارة الالكترونية وإدارة المواقع الالكترونية ولظروف خاصة قمت بارجاع البضائع المشتراه من الشركة وبموجب هذا الايصال أكون استلمت كامل مستحقاتي لدى الشركة وممثلها القانوني ولا يحق لي المطالبة باي حقوق أخرى من اى نوع
    </p>

    <p class="line">
        تحريرا في
        <span class="fill short">{{ $date }}</span>
    </p>

    <p class="line" style="margin-top: 24px;">وهذا إقرار مني بذلك</p>

    <div class="footer">
        <div></div>
        <div class="sign">
            <div class="label">المقر بما فيه</div>
            <div class="name">{{ $user->fullname ?: '...........................' }}</div>
        </div>
    </div>
</div>
</body>
</html>
