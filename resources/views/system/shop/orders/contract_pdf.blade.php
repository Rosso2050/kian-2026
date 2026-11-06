<html>
<head>

    <title>{{$order->user->fullname.'_'.$order->user->ref_id}}</title>
    <style>
        * {
            font-family: DejaVu Sans;
        }

        .bordered {
            border: 1px solid black;
        }

        .en_text {
            font-family: 'Cairo', sans-serif;
        }

        .ar_text {
            text-align: right;
            color: #414042;
        }

        @page {
            text-align: right;
            direction: rtl;
            font-size: 12px;
            margin: 10px -50px -50px 10px;
        }

        header {
            position: fixed;
            top: -10px;
            left: 0px;
            right: 0px;
            /*border-bottom: 1px solid #75787d;*/
            height: 10px;
        }

        footer {
            position: fixed;
            bottom: -10px;
            left: 0px;
            right: 0px;
            /*border-top: 1px solid #75787d;*/
            height: 10px;
        }

        p {
            page-break-after: always;
        }

        p:last-child {
            page-break-after: never;
        }

        .right_header {
            right: 0px;
            position: absolute;
            /*width: 45% ;*/
            direction: rtl;
            text-align: center !important;
        }

        .right_header table {
            text-align: right;
        }

        .right_header table td {
            padding-right: 0;
            margin-right: 0;
            color: #414042;
        }

        .rx_sign {
            color: #289fff;
        }

        h2 {
            margin: 2px auto;
        }

        .services thead tr th {
            border: 1px solid black !important;
            background-color: lightgrey;
            padding: 0px !important;
            font-size: 10px;
        }

        .services tr td {
            border: 1px solid black !important;
            font-size: 10px;
        }

        .invoice_sq {
            border: solid 1px #000000;
            width: 100%;
            text-align: center;
            font-size: 9px;
            margin-bottom: 3px;
            color: black;
        }

        td {
            font-size: 9px;
        }

        td strong {
            font-size: 10px;
        }

        footer .page-number:after {
            content: counter(page);
        }

        .red_th th {
            color: red;
            border-color: black;
        }

        .blue_td td {
            color: blue;
            border-color: black;
            text-align: left;
        }
    </style>
</head>

<body>


<header>
    {{--<img src="{{url('header.jpg')}}" >--}}
    <div class="right_header">
        <div style="text-align: center;color: #ccc;">
            شركة كيان تيم لتكنولوجيا المعلومات والتجارة الالكترونية
        </div>
    </div>
    <br>
    <br>
</header>
<footer>
    <small style="float: right;padding-top: 10px"> Printed Date : {{date('d/m/Y')}}</small>
    {{--<small style="float: left;padding-top: 10px"> Prepared By--}}
    {{--: {{!is_null(\Illuminate\Support\Facades\Auth::user())?\Illuminate\Support\Facades\Auth::user()->name:final_visit($visit)->Doctor->name}}</small>--}}
</footer>
<main>

    <pre style="text-align: center">
        عقد اتفاق بتبادل بيانات الكترونية وتدريب لاستخدام محتوى الكترونى وتسويق عبر الانترنت
        شركة كيان تيم لتكنولوجيا المعلومات والتجارة الالكترونية

    </pre>


    <table width="100%" border="0" cellpadding="1" cellspacing="0"
           style="text-align: right;width: 100%">
        <tr>
            <td>
                <strong style="text-align: justify-all">

                    حيث ان الطرف الاول لديه من الخبرة فى مجال ادارة تكنولوجيا المعلومات والتجارة الالكترونية والتسويق الالكتروني ويمتلك من
                    الامكانيات المتاحة لديه لادارة عملية التسويق الالكتروني لصالحه ولصالح الغير وهذا من ضمن غرض الشركة الرئيسي من خلال
                    موقعه الالكتروني  WWW.KIANORG.COM بالاضافة الى كونه (الطرف الاول ) متخصص فى اعمال التدريب وتنمية المهارات
                    لانشاء كادر تسويقي متميز وتدريب على عمليات التسويق الالكتروني من خلال تنظيم المؤتمرات والحفلات العامة وحيث رغب
                    الطرف الثانى فى استخدام الموقع الالكترونى المملوك للطرف الاول فى اعمال التسويق الالكتروني للمنتجات الخاصة بالشركة او
                    المسئول عن تسويقها من خلال الموقع الالكتروني الرسمي للشركة للمنتجات المملوكة للشركة او المسئولة عن تسويقها وفى سبيل
                    ذلك يلتزم الطرف الثانى بسداد مبلغ مالى وقدره ......... (فقط وقدره ............................ لاغير ) على ان يمنح مقابل ذلك دوره
                    تدريبيه لاعمال التسويق الالكترونى من خلال المؤتمرات او من خلال شبكات التواصل الالكترونى وكافه المواقع التابعه للشركه
                    سواء المرئيه او المسموعه عن بعد   بالاضافه الى باقة اختياريه لمنتجات الشركه يقوم باختيارها  الطرف الثانى كاملة نظير مبلغ
                    مالى متفق عليه بالعقد تمنح له في موعد أقصاه 21 يوم من تاريخ التعاقد ولايجوز استرداداها وبذلك يكون الطرف الثانى طرف
                    اصيل في التعاقد عليه كافة التزامات العقد وله كافة الحقوق الخاصة لكونه متلقي خدمة للتسويق الالكتروني كذلك له الحق فى استخدام
                    الموقع الالكتروني الخاص بالشركة من خلال كود مستخدم يمنح من خلال الطرف الاول للطرف الثانى بعد تلقيه التدريب الكامل بادارة
                    المنتجات لتسويقها من خلال الموقع الالكتروني وبذلك يصبح اركان العقد كاملة وتامة قانونا بعد أن اقر الطرفان بأهيليتهما للتعاقد والاتفاق
                    القانونى واقرار الطرفان بخلو المنتجات من أية عيوب جسيمة تحول دون قانونية التعاقد كما يقر الطرف الاول بحيازته الكاملة للبضائع
                    الممنوحة وعدم خضوعه للكسب غير المشروع  .
                </strong>
            </td>
        </tr>

    </table>


</main>
</body>
</html>
