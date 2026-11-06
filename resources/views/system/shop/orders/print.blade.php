<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <title>{{$order->id}}</title>
    <script type="text/javascript">
        function loaded()
        {
            window.print();
        }
    </script>
</head>
<body onload="loaded()">
<table border="1" cellspacing="1" style="direction: rtl;text-align: right;padding: 3px">
    <tr>
        <td colspan="2" style="text-align: center"><img src="/system/assets/images/logo-text.png" width="50" alt="KIANORG.COM"> </td>
    </tr>
    <tr>
        <td>اسم العميل</td>
        <td>{{$order->user->fullname}}</td>
    </tr>
    <tr>
        <td>الرقم القومي</td>
        <td>{{$order->user->national_id}}</td>
    </tr>
    <tr>
        <td>IR</td>
        <td>{{$order->user->ref_id}}</td>
    </tr>
    <tr>
        <td>الموبايل</td>
        <td>{{$order->user->mobile}}</td>
    </tr>
    <tr>
        <td>العنوان</td>
        <td>{{$order->address}}</td>
    </tr>
    <tr>
        <td>المحافظة</td>
        <td>{{$order->state?$order->state->name:''}}</td>
    </tr>
    <tr>
        <td>شخص أخر للتواصل</td>
        <td>{{$order->other_person_name.' -- '.$order->other_person_mobile}}</td>
    </tr>
    <tr>
        <td>الاوقات المناسبة</td>
        <td>{{$order->suit_hours}}</td>
    </tr>
    <tr>
        <td>عدد القطع</td>
        <td>{{$order->items->sum('quantity')}}</td>
    </tr>
</table>
<br>
<table border="1" cellspacing="1" style="direction: rtl;text-align: right;padding: 3px">
    <tr>
        <td colspan="2" style="text-align: center"><img src="/system/assets/images/logo-text.png" width="50" alt="KIANORG.COM"> </td>
    </tr>
    <tr>
        <td>اسم العميل</td>
        <td>{{$order->user->fullname}}</td>
    </tr>
    <tr>
        <td>الرقم القومي</td>
        <td>{{$order->user->national_id}}</td>
    </tr>
    <tr>
        <td>IR</td>
        <td>{{$order->user->ref_id}}</td>
    </tr>
    <tr>
        <td>الموبايل</td>
        <td>{{$order->user->mobile}}</td>
    </tr>
    <tr>
        <td>العنوان</td>
        <td>{{$order->address}}</td>
    </tr>
    <tr>
        <td>المحافظة</td>
        <td>{{$order->state?$order->state->name:''}}</td>
    </tr>
    <tr>
        <td>شخص أخر للتواصل</td>
        <td>{{$order->other_person_name.' -- '.$order->other_person_mobile}}</td>
    </tr>
    <tr>
        <td>الاوقات المناسبة</td>
        <td>{{$order->suit_hours}}</td>
    </tr>
    <tr>
        <td>عدد القطع</td>
        <td>{{$order->items->sum('quantity')}}</td>
    </tr>
</table>
</body>
</html>