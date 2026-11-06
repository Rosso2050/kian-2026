<html>
<head>
    <title>{{'Summary_' . $visit_from.' TO '.$visit_to}}</title>
    {{--    <script src="{{url('en')}}/app-assets\vendors\js\core\jquery-3.2.1.min.js" type="text/javascript"></script>--}}
    {{--    <script src="{{url('en/app-assets/js/custom.js')}}" type="javascript"></script>--}}

    <style>
        * {
            font-family: DejaVu Sans;
        }



        @page {
            margin: 100px 25px 20px 25px;
        }

        header {
            position: fixed;
            top: -100px;
            left: 0px;
            right: 0px;
            /*border-bottom: 1px solid #75787d;*/
            height: 158px;
        }

        footer {
            position: fixed;
            bottom: -5px;
            left: 0px;
            right: 0px;
            border-top: 1px solid maroon;
            height: 40px;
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
            text-align: right;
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
            background-color: lightblue;
            padding: 0px !important;
            font-size: 8px;
        }

        .services tr td {
            border: 1px solid black !important;
            font-size: 8px;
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
            font-size: 8px;
        }

        td strong {
            font-size: 9px;
        }

        footer .page-number:after {
            content: counter(page);
        }
        .border-top {
            border-top: 1px solid black;
        }
        .border-left {
            border-left: 1px solid black;
        }
        .nopadding tr{
            padding: 0px;
        }
        .nopadding  td{
            padding: 2px;
        }
        .to_be_img,.to_be_img strong{
            font-size: 14px;
        }
    </style>
</head>
<body>


<header>
    {{--<img src="{{url('header.jpg')}}" >--}}
    <div class="right_header">
        <div style="text-align: center">
            @if(live())
                <img src="{{url('assets/images/invoic_header.jpg')}}">
            @endif
        </div>
    </div>
</header>
<footer>
    <small style="float: right;padding-top: 10px"> Printed Date : {{date('d/m/Y')}}</small>
    <small style="float: left;padding-top: 10px"> Prepared By : {{!is_null(\Illuminate\Support\Facades\Auth::user())?\Illuminate\Support\Facades\Auth::user()->name:$visit->Doctor->name}}</small>
</footer>
<main>


    <style>
        .summary tr td {
            border-bottom: 1px solid black !important;
            padding: 2px 2px;
        }

    </style>



    <table class="bordered" width="100%" style="text-align: center;margin-bottom: 3px;font-size: 12px" cellspacing="0" cellpadding="0" border="1">

            <tr style="border: 1px solid black; background-color: #00aced">
                <td><strong>Group Name</strong></td>
                <td><strong>Policy No.</strong></td>
                <td><strong>Claim Count</strong></td>
                <td><strong>Gross</strong></td>
                <td><strong>Discount</strong></td>
                <td><strong>Deductible</strong></td>
                <td><strong>Net Billed</strong></td>
                <td><strong>VAT</strong></td>
                <td><strong>Net Payable(NET+VAT)</strong></td>
            </tr>
        @foreach($fin_arr as  $item)
            <tr class="odd" style="border: 1px solid black;">
                <td>{{$item['policy']->title}}</td>
                <td>{{$item['policy']->policy_no}}</td>
                <td>{{$item['claim_count']}}</td>
                <td>{{number_format((float)$item['amount'], 2, '.', '')}}</td>
                <td>{{number_format((float)$item['discount'], 2, '.', '')}}</td>
                <td>{{number_format((float)$item['copay'], 2, '.', '')}}</td>
                <td>{{number_format((float)$item['amount_net'], 2, '.', '')}}</td>
                <td>{{number_format((float)$item['vat'], 2, '.', '')}}</td>
                <td>{{number_format((float)$item['amount_net_after_vat'], 2, '.', '')}}</td>
            </tr>
        @endforeach
        <tr class="bg-info font-weight-bolder" style="border: 1px solid black;">
            <td>Grand Total</td>
            <td>{{$policy_count}}</td>
            <td>{{$all_claim_count}}</td>
            <td>{{number_format((float)$all_amount, 2, '.', '')}}</td>
            <td>{{number_format((float)$all_discount, 2, '.', '')}}</td>
            <td>{{number_format((float)$all_copay, 2, '.', '')}}</td>
            <td>{{ number_format((float)$all_amount_net, 2, '.', '')}}</td>
            <td>{{number_format((float)$all_vat, 2, '.', '')}}</td>
            <td>{{number_format((float)$all_amount_net_after_vat, 2, '.', '')}}</td>
        </tr>

        </table>
    <br>

    <?php
    $vat_amount=number_format((float)$all_vat, 2, '.', '');
    $due_amount=number_format((float)$all_amount_net_after_vat, 2, '.', '');
//    $qrcode = base64_encode(QrCode::format('svg')->size(100)->errorCorrection('H')->generate(utf8_encode("Agent: Twareat Medical Company;\n\nVAT No: 301099371600003;\n\nDate: ".date('d-m-Y h:i',strtotime(date('Y-m-d')))." \n\nTotal: ".$due_amount." SAR \n\nVAT: ".$vat_amount." SAR")));



    $qrcode = ZATCA_generate_qr('Twareat Medical Company','301099371600003',date('Y-m-dTH:i:sZ'),number_format((float)$all_amount_net_after_vat, 2, '.', ''),number_format((float)$all_vat, 2, '.', ''));
    ?>
    <div style="float: right">
        <img src="{!! $qrcode !!}" />
    </div>

</main>
</body>
</html>
