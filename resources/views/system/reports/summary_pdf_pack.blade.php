<html >
<head>
    <title>TMC General Claim Invoice</title>
    {{--    <script src="{{url('en')}}/app-assets\vendors\js\core\jquery-3.2.1.min.js" type="text/javascript"></script>--}}
    {{--    <script src="{{url('en/app-assets/js/custom.js')}}" type="javascript"></script>--}}

    <style>
        * {
            font-family: DejaVu Sans, sans-serif;
        }

        .en_text {
            font-family: 'Cairo', sans-serif;
        }
.border-right{border-right: 2px solid black}
        .ar_text {
            text-align: right;
            color: #414042;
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
    <meta content="text/html; charset=utf-8" http-equiv="Content-Type" />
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
    <small style="float: left;padding-top: 10px"> Prepared By : {{!is_null(\Illuminate\Support\Facades\Auth::user())?\Illuminate\Support\Facades\Auth::user()->name:'TMC'}}</small>
</footer>
<main>
    <br>
    <br>
    <br>
    <br>
    <table width="100%" style="text-align: center;margin-bottom: 3px" cellspacing="0" cellpadding="0">

        <tr>
            <td class="to_be_img">Invoice Type : <strong>Credit</strong></td>
        </tr>
        <tr>
            <td style="height: 5px"></td>
        </tr>
        <tr>
            <td class="to_be_img" style="border: 1px solid black">

                Invoice No. :{{'INV/'.date('Y').'/'.date('m').'/001'}} <strong></strong>
            </td>
        </tr>

    </table>



    <table class="services" style="width: 100%;" cellspacing="0" cellpadding="1">
        <thead>
        <tr>
            <th>Group Name</th>
            <th>Policy No.</th>
            <th>Claim Count</th>

            <th>Gross</th>
            <th>Discount</th>
            <th>Deductible</th>
            <th>Net Billed</th>

            <th>Patient VAT</th>
            <th>Insurance VAT</th>
            <th>Net Payable (NET+VAT)</th>
        </tr>
        </thead>
        <tbody>

        @foreach($fin_arr as  $item)
            <tr class="odd" style="border: 1px solid black;">
                <td>{{$item['policy']->title}}</td>
                <td>{{$item['policy']->policy_no}}</td>
                <td>{{$item['claim_count']}}</td>
                <td>{{number_format((float)$item['amount'], 2, '.', '')}}</td>
                <td>{{number_format((float)$item['discount'], 2, '.', '')}}</td>
                <td>{{number_format((float)$item['copay'], 2, '.', '')}}</td>
                <td>{{number_format((float)$item['amount_net'], 2, '.', '')}}</td>

                <td>{{number_format((float)$item['copay'], 2, '.', '')}}</td>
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
            <td>{{number_format((float)$all_copay, 2, '.', '')}}</td>
            <td>{{number_format((float)$all_vat, 2, '.', '')}}</td>
            <td>{{number_format((float)$all_amount_net_after_vat, 2, '.', '')}}</td>
        </tr>

        </tbody>
    </table>
    <br>
    <br>
    <table class="bordered" width="100%" style="text-align: center;margin-bottom: 3px;font-size: 12px" cellspacing="0" cellpadding="0" border="1">
        <tr style="background-color: lightgrey;font-weight: 800;font-size: 18px;">
            <td style="width: 50px">Seller</td>
            <td style="width: 50px">{{$company->title}}</td>
            <td style="width: 50px">{{$company->title}}</td>
            <td style="width: 50px" class="border-right">Seller</td>
            <td style="width: 50px">Buyer</td>
            <td style="width: 50px">Waiting Info</td>
            <td style="width: 50px">Waiting Info</td>
            <td style="width: 50px">Buyer</td>
        </tr>
        <tr>
            <td>Building No.</td>
            <td>{{$company->building_no}}</td>
            <td>{{$company->building_no}}</td>
            <td class="border-right">Building No.</td>
            <td>Building No.</td>
            <td>Waiting Info</td>
            <td>Waiting Info</td>
            <td>Building No.</td>
        </tr>
        <tr>
            <td>Street Name</td>
            <td>{{$company->street}}</td>
            <td>{{$company->street}}</td>
            <td class="border-right">Street Name</td>
            <td>Street Name</td>
            <td>Waiting Info</td>
            <td>Waiting Info</td>
            <td>Street Name</td>
        </tr>
        <tr>
            <td>District</td>
            <td>{{$company->district}}</td>
            <td>{{$company->district}}</td>
            <td class="border-right">District</td>
            <td>District</td>
            <td>Waiting Info</td>
            <td>Waiting Info</td>
            <td>District</td>
        </tr>
        <tr>
            <td>City</td>
            <td>{{$company->city}}</td>
            <td>{{$company->city}}</td>
            <td class="border-right">City</td>
            <td>City</td>
            <td>Waiting Info</td>
            <td>Waiting Info</td>
            <td>City</td>
        </tr>
        <tr>
            <td>Country</td>
            <td>{{$company->country}}</td>
            <td>{{$company->country}}</td>
            <td class="border-right">Country</td>
            <td>Country</td>
            <td>Waiting Info</td>
            <td>Waiting Info</td>
            <td>Country</td>
        </tr>
        <tr>
            <td>Postal Code</td>
            <td>{{$company->postal_code}}</td>
            <td>{{$company->postal_code}}</td>
            <td class="border-right">Postal Code</td>
            <td>Postal Code</td>
            <td>Waiting Info</td>
            <td>Waiting Info</td>
            <td>Postal Code</td>
        </tr>
        <tr>
            <td>Additional No.</td>
            <td>{{$company->additional_no}}</td>
            <td>{{$company->additional_no}}</td>
            <td class="border-right">Additional No.</td>
            <td>Additional No.</td>
            <td>Waiting Info</td>
            <td>Waiting Info</td>
            <td>Additional No.</td>
        </tr>
        <tr>
            <td>VAT No.</td>
            <td>{{$company->vat_no}}</td>
            <td>{{$company->vat_no}}</td>
            <td class="border-right">VAT No.</td>
            <td>VAT No.</td>
            <td>Waiting Info</td>
            <td>Waiting Info</td>
            <td>VAT No.</td>
        </tr>
        <tr>
            <td>Other Seller ID</td>
            <td>{{$company->other_id}}</td>
            <td>{{$company->other_id}}</td>
            <td class="border-right">Other Seller ID</td>
            <td>Other Buyer ID</td>
            <td>Waiting Info</td>
            <td>Waiting Info</td>
            <td>Other Buyer ID</td>
        </tr>
    </table>
    <style>
        .summary tr td {
            border-bottom: 1px solid black !important;
            padding: 2px 2px;
        }

    </style>
    <?php

    use Salla\ZATCA\GenerateQrCode;
    use Salla\ZATCA\Tags\InvoiceDate;
    use Salla\ZATCA\Tags\InvoiceTaxAmount;
    use Salla\ZATCA\Tags\InvoiceTotalAmount;
    use Salla\ZATCA\Tags\Seller;
    use Salla\ZATCA\Tags\TaxNumber;
    $vat_amount=number_format((float)$all_vat, 2, '.', '');
    $due_amount=number_format((float)$all_amount_net_after_vat, 2, '.', '');
    //    $qrcode = base64_encode(QrCode::format('svg')->size(100)->errorCorrection('H')->generate(utf8_encode("Agent: Twareat Medical Company;\n\nVAT No: 301099371600003;\n\nDate: ".date('d-m-Y h:i',strtotime(date('Y-m-d')))." \n\nTotal: ".$due_amount." SAR \n\nVAT: ".$vat_amount." SAR")));
//    $qrcode = ZATCA_generate_qr('Twareat Medical Company','301099371600003',date('Y-m-dTH:i:sZ'),number_format((float)$all_amount_net_after_vat, 2, '.', ''),number_format((float)$all_vat, 2, '.', ''));
    $displayQRCodeAsBase64 = GenerateQrCode::fromArray([
        new Seller('Twareat Medical Company'), // seller name
        new TaxNumber('301099371600003'), // seller tax number
        new InvoiceDate(date('Y-m-dTH:i:sZ')), // invoice date as Zulu ISO8601 @see https://en.wikipedia.org/wiki/ISO_8601
        new InvoiceTotalAmount(number_format((float)$all_amount_net_after_vat, 2, '.', '')), // invoice total amount
        new InvoiceTaxAmount(number_format((float)$all_vat, 2, '.', '')) // invoice tax amount
        // TODO :: Support others tags
    ])->render();

    ?>

    <div style="float: right">
        <img style="width: 120px" src="{!! $displayQRCodeAsBase64 !!}" />
    </div>
    <table style="width: 40%;" cellpadding="0" cellspacing="0" class="summary">
        <tr  style="background-color: lightgrey;">
            <td><strong style="text-align: left">Total Amount Before VAT</strong>:</td><td> <strong
                    style="font-size: 12px;float: right">{{number_format((float)$all_amount, 2, '.', '')}}</strong></td>
        </tr>
        <tr>
            <td style="text-align: left"><strong>Discount</strong>: </td><td><b
                    style="float: right">{{number_format((float)$all_discount, 2, '.', '')}}</b></td>
        </tr>
        <tr>
            <td><strong>Net After Discount</strong>: </td><td><b
                    style="float: right">{{number_format((float)$all_amount_net, 2, '.', '')}}</b></td>
        </tr>
        <tr>

            <td><strong>VAT Amount 15%</strong>: </td><td><b
                    style="float: right">{{$vat_amount}}</b>
            </td>
        </tr>
        <tr>
            <td><strong>Client VAT Amount</strong>: </td><td><b
                    style="float: right">{{number_format((float)$all_copay, 2, '.', '')}}</b></td>
        </tr>
        <tr>
            <td><strong>Company VAT Amount</strong>: </td><td><b
                    style="float: right">{{number_format((float)$vat_amount, 2, '.', '')}}</b></td>
        </tr>
        <tr>
            <td><strong>Co Payment</strong>: </td><td><b
                    style="float: right">{{number_format((float)$all_copay, 2, '.', '')}}</b></td>
        </tr>
        <tr>
            <td><strong>Paid Amount + VAT</strong>: </td><td><b
                    style="float: right">{{number_format((float)$all_amount_net_after_vat , 2, '.', '') }}</b>
            </td>
        </tr>
        <tr style="background-color: lightgrey">
            <td style="padding-bottom: 5px"><strong>Due Amount</strong>: </td><td><strong
                    style="font-size: 14px;float: right">{{$due_amount}}</strong></td>
        </tr>

    </table>

</main>
</body>
</html>
