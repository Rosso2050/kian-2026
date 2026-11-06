<div id="user-profile" class="auth-box col-sm-12 col-md-12 col-sm-12 col-xs-12 ">
    <header class="auth-header">
        <h4>
            <i class="fa fa-user"></i>
            Profile <a target="_blank" id="scb-whatsapp-button" href="https://api.whatsapp.com/send/?phone=+2{{$user->mobile}}&amp;text=عزيزى عميل شركة كيان&amp;type=phone_number&amp;app_absent=0"  title="WhatsApp" rel="external">
                <img src="{{asset('WhatsApp_icon.png')}}" style="width: 25px">
            </a>
            <a href="javascript:void(0)" onclick="notes_initial_popup('user',{!! $user->id !!},'{{\Illuminate\Support\Str::limit($user->fullname,25,'..').' ['.$user->ref_id.']'}}')" class="btn btn-primary">
                <i class="fa fa-edit"></i>
            </a>
            <hr>
        </h4>
    </header>
    <div>
        {!! check_annual_renew_remaining($user) !!}
        <table class="table table-bordered table-striped">
            <tbody>
            <tr>
                <td>@lang('lang.nid_front')</td>
                <td>@lang('lang.nid_back')</td>
                <td>@lang('lang.photo')</td>
                <td>@lang('lang.contract')</td>
                
                
            </tr>
            <tr>
                <td><img src="{{url('users/'.$user->nid_front)}}" style="width: 100px;float: right;"></td>
                <td><img src="{{url('users/'.$user->nid_back)}}" style="width: 100px;float: right;"></td>
                <td><img src="{{url('users/'.$user->photo)}}" style="width: 100px;float: right;"></td>
                <td>
                    @foreach($user->orders as $ha)
                        <?php $prod= $ha->products->first(); ?>
                        @if($prod && $prod->product_type!=0)
                    <a class="btn btn-block btn-danger" target="_blank" href="{{route('shop.orders.contract',$ha->id)}}"><i class="fa fa-print"></i> {{getDataOfLang($prod->product_name).' '.$ha->timestamp}}</a>
                        @endif
                    @endforeach
                </td>
            </tr>
            </tbody>
            <table class="table table-bordered table-striped">
            <tbody>
            <tr>
                <td>ID</td>
                <td class="text-capitalize">{{$user->id}}</td>
            </tr>
            <tr>
                <td>Fullname</td>
                <td class="text-capitalize">{{$user->fullname}}</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>{{$user->email}}</td>
            </tr>
            <tr>
                <td>Mobile</td>
                <td>{{$user->mobile}}</td>
            </tr>
            <tr>
                <td>Team</td>
                <td>{{$user->team->title}}</td>
            </tr>
            <tr>
                <td>National ID</td>
                <td>{{$user->national_id}}</td>
            </tr>
            <tr>
                <td>Join Date</td>
                <td><?= $user->timestamp ?></td>
            </tr>
            <tr>
                <td>Referrer</td>
                <td>
                    @if($user->referrer)
                        <a href="{{route("users_admin.show", ['ref_id'=>$user->referrer->ref_id])}}">
                            {{$user->referrer->ref_id}}
                        </a>
                    @else
                        -
                    @endif
                </td>
            </tr>
            <tr>
                <td>Directs</td>
                <td>
                    <a href="{{route("users_admin.referrals", ['userId'=>$user->id])}}">{{$user->directs()->count()}}</a>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>