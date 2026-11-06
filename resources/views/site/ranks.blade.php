@extends('layouts.site.master')
@section('title',__('lang.rank'))
@section('styles')
    <link href="{{ asset('site/node_modules/select2/dist/css/select2.min.css')}}" rel="stylesheet"/>
    <style>
        .panel-rank.current .panel-heading {
            background-color: #d7b805 !important;
            color: #000000 !important;
        }
        .dashboard .dashboard-header {
            padding: 0 0;
            background-color: #FBFBFB;
            margin-bottom: 25px;
        }

        .panel-rank {
            background: #FFFFFF;
            border: 1px solid #DEDEDE;
            height: auto;
        }

        .panel-rank .panel-heading {
            background: #9d9d9d;
            color: #000000 !important;
            position: relative;
        }

        .panel-rank .panel-heading .panel-title {
            text-transform: uppercase;
            text-align: left;
            font-weight: lighter;
            font-size: 18px;
        }

        .panel-rank.current .panel-heading {
            color: #585858;
        }

        .panel-rank.current table.rank-conditions tr.completed .rank-icon {
            color: #438932;
        }

        .panel-rank.current .panel-heading .panel-title {
            font-weight: bold;
        }

        .panel-rank .panel-heading .panel-ornament {
            font-size: 28px;
            position: absolute;
            right: 10px;
            top: 0;
        }

        .panel-rank.completed .panel-heading {
            color: #c3912f !important;
            background-color: black;
        }

        .panel-rank.completed .panel-heading .panel-title {
            font-weight: lighter;
        }

        .panel-rank .panel-body {
            min-height: 100px;
        }

        .panel-rank .panel-body {
            color: #989898;
        }

        .panel-rank.current .panel-body {
            color: #585858;
        }

        table.rank-conditions {
            width: 100%;
        }


        .rank-icon {
            padding: 2px 5px;
            width: 30px;
        }

        .rank-progress {
            text-align: right;
        }
    </style>
@endsection

@section('content')

    <section id="content">

        <div class="container">
            <br>
            <br>
            <div class="row">
                <?php foreach ($ranks as $rank): ?>
                <div class="col-sm-4">
                    <div class="panel panel-rank<?= $rank->is_completed ? ' completed' : '' ?><?= $rank->is_current ? ' current' : '' ?>">
                        <div class="panel-heading">
                            <h3 class="panel-title"><?= $rank->name ?></h3>
                            <div class="panel-ornament">
                                <?php if (isset($rankOrnaments[$rank->id])): ?>
                                        <?= $rankOrnaments[$rank->id] ?>
                                    <?php endif; ?>
                            </div>
                        </div>
                        <div class="panel-body">
                            <table class="rank-conditions">
                                <tbody>
                                <?php foreach ($rank->conditions as $condition): ?>
                                <tr class="<?= $rank->is_current ? 'current' : '' ?> <?= $condition['is_completed'] ? 'completed' : ''; ?>">
                                    <td class="rank-icon">
                                        <?php if (!$condition['is_completed']): ?>
                                        <i class="fa fa-exclamation-circle"></i>
                                        <?php else: ?>
                                        <i class="fa fa-check-circle"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td class="rank-text">
                                        <?= sprintf($condition['message'], $condition['condition']) ?>
                                    </td>
                                    <td class="rank-progress">
                                        <?= $condition['progress'] ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endforeach ?>
            </div>
        </div>
    </section>

@endsection
@section('scripts')
    <script src="{{asset('site/node_modules/select2/dist/js/select2.full.min.js')}}"></script>
    <script src="https://www.google.com/recaptcha/api.js"></script>

    <script>
        $('#country_id').select2();
        $('#city_id').select2();


    </script>

@endsection