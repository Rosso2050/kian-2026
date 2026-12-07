@extends('layouts.site.master')
@section('title',__('lang.my_team'))
@section('styles')
    <link href="{{asset('site/node_modules/select2/dist/css/select2.min.css')}}" rel="stylesheet"/>

    <link href="{{asset('site/css/jquery.orgchart.css')}}?v={{VERSION}}" media="all" rel="stylesheet"
          type="text/css"/>
@endsection
@section('content')

    <section class="container" id="content">
        <style>
            .white a {
                color: #FFF;
            }

            div.node {
                padding: 10px 0 !important;
            }

            div.node.doxonly {
                background: #5C6098 !important;
            }

            .orgChart a {
                color: #CCC;
            }

            .full-width {
                width: 100%;
            }

            div.orgChart {
                padding: 15px;
                overflow-x: auto;
                border: none;
            }

            .orgChart a {
                color: #FFF;
            }

            .fixed {
                position: fixed;
                width: 100%;
                top: 0;
            }
        </style>


        @if($tree_user->primaryNode->parent && $tree_user->id !== $user->id)
            <a href="{{route('auth.network.tree', ['user_id'=>$tree_user->primaryNode->parent->user->id])}}"
               class="btn btn-info full-width" style="font-size: 2em">
                <i class="fa fa-arrow-up"></i> UP one level
                ({{$tree_user->primaryNode->parent->user->ref_id}}) <i class="fa fa-arrow-up"></i></a>
        @endif
        <br>
        <br>
        <div class="row align-items-center justify-content-center" style="margin-bottom: 24px;">
            <div class="col-md-5 col-sm-8 col-xs-12">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <label style="font-weight: 800; font-size: 14px; margin: 0; white-space: nowrap; color: var(--kian-text-main);"><i class="fa fa-search text-primary"></i> @lang('lang.search'):</label>
                    <div style="flex: 1;"><select id="search_tree" class="form-control"></select></div>
                </div>
            </div>
        </div>
        <div id="main-network">

        </div>

        <ul id="tree-con" class="hide" style="border: none">

            @include("site.network.partials.node", ['nodes'=>$tree])
        </ul>
        <?php if (NETWORK == true): ?>
        <div class="container">
            @include('layouts.system.alert')
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                    @if($primaryNode["active"] == 0 && $totalBv>= 90 && $primaryNode->pid != null)

                    @else
                        <?php
                        $first_bv_class = reset($bvclasses);
                        if ($totalBv >= $first_bv_class["bv"] && $primaryNode["active"] == 0 && $primaryNode->pid != null): ?>
                        <h3>ACTIVATE 001</h3>
                        <div>
                            <form method="post" class="dox-form request-pin"
                                  action="/network/activate">
                                @csrf
                                <div class="table-responsive">
                                    <table id="select-doxs" class="table table-hover">
                                        <thead>
                                        <tr>
                                            <th style="">ID</th>
                                            <th style="width: 130px">Package</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td scope="row"> Dash 001</td>
                                            <td><select name="activate[<?= $primaryNode['id'] ?>][package]"
                                                        data-class="pos"
                                                        class="form-control">
                                                    <option value="">Select package</option>
                                                    <?php foreach ($bvclasses as $bv): ?>
                                                    <option <?= ($bv['bv'] > $totalBv ? "disabled" : ""); ?>
                                                            value="<?= $bv['id'] ?>"><?= $bv['name'] ?></option>
                                                    <?php endforeach; ?>
                                                </select></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                @if($user->hold_activation==0)
                                    <button class="btn btn-primary text-white" type="submit" name="activateNode">
                                        Activate
                                    </button>
                                @endif
                            </form>
                        </div>
                        <?php endif; ?>
                        <?php if ($totalBv >= $first_bv_class["bv"] && $primaryNode["active"] > 0 && count($inactive_nodes) > 0 && $primaryNode->pid != null): ?>

                        <h3>ACTIVATE</h3>
                        <div>
                            <form method="post" class="dox-form request-pin"
                                  action="/network/activate">
                                @csrf
                                <div class="table-responsive">
                                    <table id="select-doxs"
                                           class="table dashboard-table table-hover">
                                        <thead>
                                        <tr>
                                            <th style="">ID</th>
                                            <th style="width: 130px">Package</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i = 1;
                                        foreach ($namedChildNodes as $node): if ($node["active"] == 0): ?>
                                        <tr>
                                            <td scope="row"><?= $node["node_name"]; ?></td>
                                            <td><select name="activate[<?= $node['id'] ?>][package]"
                                                        data-class="pos"
                                                        class="form-control">
                                                    <option value="">Select package</option>
                                                    <?php
                                                    foreach ($bvclasses as $bv):
                                                    ?>
                                                    <option <?= ($bv['bv'] > $totalBv ? "disabled" : ""); ?>
                                                            value="<?= $bv['id'] ?>"> <?= $bv['name'] ?></option>
                                                    <?php endforeach; ?>
                                                </select></td>
                                        </tr>
                                        <?php endif; endforeach; ?>

                                        </tbody>
                                    </table>
                                </div>
                                @if($user->hold_activation==0)
                                    <button class="btn btn-primary text-white" type="submit" name="activateNode">
                                        Activate
                                    </button>
                                @endif
                            </form>
                        </div>

                        <?php endif; ?>
                        <?php if (count($inactive_nodes) == 0 && $totalBv >= $first_bv_class["bv"] && $user_nodes_count < 15 && $primaryNode->pid != null): ?>
                        @include("site.network.partials.tracking_center")
                        <?php endif; ?>
                    @endif
                    <form method="post" class="dox-form request-pin" role="form" data-toggle="validator"
                          style="margin-bottom: 30px" action="/network/add">
                        <input type="hidden" id="pin-code" name="pinCode" value="">
                        <input type="hidden" name="addUsers">
                        @csrf
                    </form>
                    <?php if ($result && count($result) > 0): ?>
                    <h3 style="text-transform: uppercase">Select your direct referrals</h3>


                    <div class="table-responsive">
                        <table id="select-doxs" class="table dashboard-table table-hover">
                            <thead>
                            <tr>

                                <th>IR</th>
                                <th>@lang('lang.fullname')</th>
                                <th>@lang('lang.under')</th>
                                <th>@lang('lang.node')</th>
                                <th>@lang('lang.direction')</th>
                                <th>@lang('lang.PinCode')</th>
                                <th>@lang('lang.actions')</th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($result as $row)

                                <tr>

                                    <form method="post" action="{{route('auth.network.add_users')}}"
                                          id="form_{{$row->PrimaryNode->id}}">
                                        <input id="form_{{$row->PrimaryNode->id}}_pin" name="pinCode" type="hidden">
                                        @csrf
                                        <td scope="row">


                                            <strong><?= $row->ref_id; ?> </strong>
                                        </td>
                                        <td><?= $row->fullname; ?></td>
                                        <td><select style="width: 100%" required
                                                    name="user[<?= $row->PrimaryNode->id; ?>][node]"
                                                    id="uid_{{$row->PrimaryNode->id}}"
                                                    class="typeahead select-account select-parent form-control ">

                                            </select>
                                        </td>
                                        <td><select required name="user[<?= $row->PrimaryNode->id; ?>][pnode]"
                                                    data-class="node" id="node_{{$row->PrimaryNode->id}}"
                                                    class=" form-control">
                                                <option value="">@lang('lang.Select node')</option>
                                                {{--<?php if ($childNodes): $i = 2;--}}
                                                {{--foreach ($childNodes as $listResult):  ?>--}}
                                                {{--<option value="<?= $listResult['id'] ?>">--}}
                                                {{--00<?= $listResult['name'] ?></option>--}}
                                                {{--<?php endforeach; endif; ?>--}}
                                            </select></td>
                                        <td><select required name="user[<?= $row->PrimaryNode->id; ?>][pos]"
                                                    data-class="pos" id="position_{{$row->PrimaryNode->id}}"
                                                    class=" form-control">

                                                <option value="1">@lang('lang.left')</option>
                                                <option value="2">@lang('lang.right')</option>
                                            </select></td>
                                        <td>
                                            <input type="password" id="pinCode" name="pinCode" class="form-control">
                                        </td>
                                        <td>

                                            <button
                                                    class="btn btn-primary  text-white">
                                                <i class="fa fa-plus-square"></i> @lang('lang.AddToNetwork')
                                            </button>
                                        </td>
                                    </form>
                                </tr>

                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <?php else: ?>
                    <div style="margin-top: 15px;" class="alert alert-success" role="alert">
                        Time to refer someone! <br> Your referral ID: <span
                                style="text-transform: uppercase"><?= $user->ref_id ?></span>
                    </div>
                    <?php endif; ?>
                    </form>
                </div>
            </div>
            {{--<div class="row" style="box-shadow: 0 0 3px 1px black;border-radius: 8px;padding: 10px;">--}}
            {{--<h3>Current BV</h3>--}}
            {{--<div class="table-responsive">--}}
            {{--<table class="table">--}}
            {{--<thead>--}}
            {{--<tr>--}}
            {{--<th>Node</th>--}}
            {{--<th>Status</th>--}}
            {{--<th>Earn Left</th>--}}
            {{--<th>Earn Right</th>--}}
            {{--<th>Total Left</th>--}}
            {{--<th>Total Right</th>--}}
            {{--</tr>--}}
            {{--</thead>--}}
            {{--<tbody>--}}
            {{--<?php foreach ($user_nodes as $user_node): ?>--}}
            {{--<tr>--}}
            {{--<td>--}}
            {{--00<?= $user_node->name ?>--}}
            {{--</td>--}}
            {{--<td>--}}
            {{--<?= $user_node->active > 0 ? "Active" : "Inactive" ?>--}}
            {{--</td>--}}
            {{--<td>--}}
            {{--<?= $user_node->bv->bv_left ?>--}}
            {{--</td>--}}
            {{--<td>--}}
            {{--<?= $user_node->bv->bv_right ?>--}}
            {{--</td>--}}
            {{--<td>--}}
            {{--<?= $user_node->bv->total_bv_left ?>--}}
            {{--</td>--}}
            {{--<td>--}}
            {{--<?= $user_node->bv->total_bv_right ?>--}}
            {{--</td>--}}

            {{--</tr>--}}
            {{--<?php endforeach; ?>--}}
            {{--</tbody>--}}
            {{--</table>--}}
            {{--</div>--}}
            {{--</div>--}}
            <br>
            <br>
            <br>
        </div>
        <?php else: ?>
        <div class="container">
            <div class="alert alert-warning">
                Network action are disabled for the moment.
            </div>
        </div>

        <?php endif; ?>
    </section>
@endsection
@section('scripts')



    <script type="text/javascript" src="{{asset('site/js/jquery.orgchart.min.js')}}?v=<?= VERSION ?>"></script>
    <script src="{{asset('site/node_modules/select2/dist/js/select2.full.min.js')}}"></script>

    <script>
        $('#search_tree').on('change', function () {
            var res = $('#search_tree').val();
            if (res != undefined && res != null && res !={{$user->id}}) {
                window.location.href = '/network?user_id=' + res;
            }
        });
        @foreach($result as $row)

        $("#uid_{{$row->PrimaryNode->id}}").select2({
            ajax: {
                url: '/get_available_nodes?searchTerm=' + $("#uid_{{$row->PrimaryNode->id}}").val(),
                type: "get",
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        searchTerm: params.term
                    };
                },
                processResults: function (response) {
                    return {
                        results: response
                    };
                },
                cache: true
            }, search: true,
            minimumInputLength: 3,
            placeholder: '{!! __('lang.enter IR') !!}'
        });
        @endforeach
        $("#tree-con").orgChart({container: $("#main-network"), interactive: true, showLevels: 3});
    </script>
@endsection