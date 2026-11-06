@if($order->cards->count() > 0)
    <div class="box box-solid">
        <div class="box-header">
            <h3 class="box-title">Cards <span class="dimm">({{$order->cards()->count()}})</span></h3>
        </div>
        <div class="box-body">
            <table class="table table-condensed table-hover">
                <thead>
                <tr>
                    <th width="50">#</th>
                    <th width="50">ID</th>
                    <th width="100">Image</th>
                    <th>Name</th>
                    <th>Coupons</th>
                    <th>Status</th>
                    <th>Last Updated</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($order->cards as $card)
                    <tr>
                        <td>{{$loop->index + 1}}</td>
                        <td>{{$card->id}}</td>
                        <td>
                            <img src="{{thumbnail($card->product->defaultImage()->url, 'xs')}}" alt="">
                        </td>
                        <td>{{getDataOfLang($card->product->product_name)}}</td>
                        <td>{{$card->product->coupons()->count()}}</td>
                        <td>{{ucwords($card->status_slug)}}</td>
                        <td>{{$card->updated_at}}</td>
                        <td>
                            @can('access_admin')
                                <a href="{{route('admin.card.coupons', ['user_card_id'=> $card->id])}}"
                                   class="btn btn-info" target="_blank">View</a>
                            @endcan
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif