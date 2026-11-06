<ul>
    @foreach($nodes as $node)
        @php
            $activation = $node->activation_package;
        @endphp
        <li class="{{strtolower($activation['name'])}}">
            <div>
                ({{$node->actual_bv->get(1)}})
                <span>Dash 00{{$node->name}}</span>
                ({{$node->actual_bv->get(2)}})
            </div>

            <div>
                <span class="package">
                    @if($node->position)
                        ({{$node->position==1?'L':'R'}})
                    @else
                    (NF)
                    @endif
                </span>
            </div>

            <div>
                <span class="package">
                    ({{$activation['name']}})
                </span>
            </div>

            @if($node->type !=2)
                {{$node->user->fullname}}
            @endif

            <div>
                <a href="{{route('users_admin.show', ['ref_id'=>$node->user->ref_id])}}">{{$node->user->ref_id}}</a>
            </div>

            <div>
                @if($node->active !=0 && $node->activation->count()>0)
                    <span>
                        Activated:
                        <?=
                        \Carbon\Carbon::parse($node->activation->first()->timestamp)
                        ?>
                    </span>
                @else
                    <span>-</span>
                @endif
            </div>

            @if($node->children->count()>0)
                @include("system.user.partials.node", ['nodes'=>$node->children->sortBy('position')])
            @endif
        </li>
    @endforeach
</ul>
