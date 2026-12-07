@extends('layouts.site.master')
@section('title',__('lang.rank'))
@section('styles')
    <link href="{{ asset('site/node_modules/select2/dist/css/select2.min.css')}}" rel="stylesheet"/>
    <style>
        .panel-rank .panel-heading .panel-ornament {
            font-size: 28px;
            position: absolute;
            inset-inline-end: 14px;
            top: 50%;
            transform: translateY(-50%);
        }
        .rank-icon {
            padding: 2px 5px;
            width: 30px;
            font-size: 15px;
        }
        .rank-progress {
            text-align: right;
            font-weight: 700;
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