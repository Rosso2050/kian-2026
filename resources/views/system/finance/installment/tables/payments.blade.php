
    <table class="table table-hover table-condensed table-striped">
        <thead>
        <tr>
            <th>#</th>
            <th class="text-center">@lang('lang.Paid')</th>
            <th>@lang('lang.datetime')</th>
        </tr>
        </thead>
        <tbody>
        @foreach($payments as $payment)
            <tr>
                <td>{{$loop->index + 1}}</td>
                <td class="text-center">{{$payment->cashAmount}}</td>
                <td>{{Carbon\Carbon::parse($payment->timestamp)}}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
