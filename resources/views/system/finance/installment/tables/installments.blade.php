@if($installments->total() > 0)
    <div class="box-body no-padding">
        <table class="table table-hover table-condensed table-striped">
            <thead>
            <tr>
                <th>#</th>
                <th>ID</th>
                <th>Name</th>
                <th class="text-center">Percentage %</th>
                <th class="text-center">Total</th>
                <th class="text-center">Paid</th>
                <th class="text-center">Remaining</th>
                <th>Created At</th>
                <th class="text-center">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($installments as $installment)
                <tr>
                    <td>{{$loop->index + 1}}</td>

                    <td>{{$installment->getUser()->ref_id}}</td>
                    <td>{{$installment->getUser()->fullname}}</td>

                    <td class="text-center">{{$installment->getPercentage()}}%</td>
                    <td class="text-center">{{$installment->getTotal()}}</td>
                    <td class="text-center">{{$installment->getPaid()}}</td>
                    <td class="text-center">{{$installment->getRemaining()}}</td>

                    <td>@datetime($installment->created_at)</td>
                    <td class="text-center">
                        <a href="{{route('Finance.installment.view', ['id'=>$installment->id])}}">view</a>
                        -
                        <a href="{{route('Finance.installment.edit', ['id'=>$installment->id])}}">edit</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="box-body">
        <div class="callout callout-info">
            Nothing found.
        </div>
    </div>
@endif