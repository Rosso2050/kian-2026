<ul>
    @foreach($nodes as $node)

        @php
            $activation = $node->activation_package;
            $is_hidden = in_array($node->uid, []);
        @endphp
@if($node->actual_bv)
        <li class="{{strtolower($activation['name'])}} {{$is_hidden?"hide":""}}">
            <div>
                ({{$node->actual_bv->get(1)}})
                <span>Dash {{sprintf('%03d', $node->name)}}</span>
                ({{$node->actual_bv->get(2)}})
            </div>

            <div>
                @if($node->position && $node->id !== $primaryNode->id)
                    <span class="package">
                        @if($node->position==1)<i class="fa fa-arrow-left"></i>@else<i class="fa fa-arrow-right"></i>@endif
                    </span>
                @endif
            </div>

            <div>
                <span class="package">
                    ({{$activation['name']}})
                </span>
            </div>

            @if($node->type !=2)
                {{$node->user->fullname}}
            @endif

            {{--@if($node->type !=2)--}}
            <div>
                <a class="btn-sm btn-info text-dark" style="font-size: 15px"
                   href="{{route('auth.network.tree', ['user_id'=>$node->user->id])}}">{{$node->user->ref_id}}</a>
            </div>
            {{--@else--}}
            {{--({{$node->user->ref_id}})--}}
            {{--@endif--}}


            @if($node->children->count()>0)
                @include("site.network.partials.node", ['nodes'=>$node->children->sortBy('position')])
            @endif
        </li>
        @endif
    @endforeach
</ul>
