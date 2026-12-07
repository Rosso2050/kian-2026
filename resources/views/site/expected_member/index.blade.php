@extends('layouts.site.master')
@section('title',__('lang.followers'))
@section('styles')
    <link href="{{ asset('site/node_modules/select2/dist/css/select2.min.css')}}" rel="stylesheet"/>
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css" rel="stylesheet">
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css" rel="stylesheet">
    <style>
        .stat-card {
            border-radius: 16px;
            padding: 20px;
            color: #fff;
            position: relative;
            overflow: hidden;
            min-height: 150px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            transition: transform .3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        /* ألوان مختلفة تلقائي */
        .stat-0 { background: linear-gradient(135deg, #667eea, #764ba2); }
        .stat-1 { background: linear-gradient(135deg, #43cea2, #185a9d); }
        .stat-2 { background: linear-gradient(135deg, #ff9966, #ff5e62); }
        .stat-3 { background: linear-gradient(135deg, #56ab2f, #a8e063); }

        .stat-title {
            font-size: 18px;
            font-weight: bold;
        }

        .stat-city {
            font-size: 18px;
            opacity: 0.9;
            margin-top: 5px;
        }

        .stat-count {
            position: absolute;
            bottom: 15px;
            right: 20px;
            font-size: 36px;
            font-weight: bold;
            opacity: 0.9;
        }

    </style>
@endsection

@section('content')
    <section id="content">
        <div id="breadcrumb-container">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{route('home')}}">@lang('lang.home')</a></li>
                    <li><a href="{{route('user.followers.user_list')}}">@lang('lang.followers')</a></li>
                    <li class="active">@lang('lang.List')</li>
                </ul>
            </div>
        </div>
        <div class="container">
            <a href="{{route('user.followers.buy_create')}}" class="btn btn-block btn-danger">@lang('lang.buy_followers')</a>
            <br>
            @include('layouts.system.alert')
            <ul class="nav nav-tabs" role="tablist">
                @foreach(FollowerStatuses as $key=>$status)
                    <li class="nav-item">
                        <a class="nav-link {{$key==0?'active':''}}" data-toggle="tab" href="#{{$status}}" role="tab"
                           aria-selected="true">
                            <span class="hidden-xs-down">{{__('lang.'.$status)}}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="tab-content tabcontent-border">
                @foreach(FollowerStatuses as $key=>$status)
                    <div class="tab-pane  {{$key==0?'active':''}}" id="{{$status}}" role="tabpanel">
                        <?php $items = $followers->where('status', $key) ?>
                        @include('site.expected_member.partials.general')
                    </div>
                @endforeach
            </div>
            <div class="row">
                @foreach($totals as $index => $total)
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 mb-3">
                        <div class="stat-card stat-{{ $index % 4 }}">
                            <div class="stat-title">
                                {{ optional($total->Country)['name_'.app()->getLocale()] ?? optional($total->Country)->name_en }}
                            </div>

                            <div class="stat-city">
                                {{ optional($total->Governorate)->name ?? (app()->getLocale() == 'en' ? (optional($total->Governorate)->name_en ?: optional($total->Governorate)->name) : optional($total->Governorate)->name) ?? '-' }}
                                @if(optional($total->City)['name_'.app()->getLocale()] && optional($total->City)['name_'.app()->getLocale()] !== optional($total->Governorate)->name)
                                    - {{ optional($total->City)['name_'.app()->getLocale()] }}
                                @endif
                            </div>

                            <div class="stat-count">
                                {{ $total->total }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </section>

@endsection
@section('scripts')
    <script src="{{asset('site/node_modules/select2/dist/js/select2.full.min.js')}}"></script>
    <script src="{{url('system')}}/assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="{{url('system')}}/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    @include('layouts.system.modals.partials.dt_script')

    <script>
        $('#country_id').select2();
        $('#city_id').select2();
        @foreach(FollowerStatuses as $status)
        $('#example_{{$status}}').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 25,
            "bSort": false,
        });
        @endforeach

    </script>
    <script>
        $(document).ready(function () {


            $('#count').bind('keyup mouseup', function () {
                if (parseInt($('#count').val()) !== 0) {
                    $('#total').val(parseInt($('#cost').val()) * parseInt($('#count').val()));
                } else {
                    isNaN($('#count').val()) ? $('#total').val(0) : false;
                    $('#total').val(0);
                }
            })
        });
    </script>
@endsection
