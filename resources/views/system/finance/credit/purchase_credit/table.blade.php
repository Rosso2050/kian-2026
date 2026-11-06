@extends('layouts.system.master')
@section('title', $title)

@section('content')

    <section class="content">
        @include('layouts.system.alert')
        <div class="row">

            <div class="col-md-5">
                <div class="box box-solid">
                    <div class="box-header">
                        <h3 class="box-title">Summary</h3>
                    </div>
                    <div class="box-body">
                        <div class="chart" id="sales-chart" style="height: 250px; position: relative;"></div>
                        <hr>
                        <div class="table-responsive">
                            <table class="table table-condensed table-bordered table-striped table-hover">
                                <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Amount</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($totals as $key=>$value)
                                    <tr>
                                        <td>{{$lang[$key]}}</td>
                                        <td>@money($value)</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @if(count($prospects_New_Sold)>0)
                    <div class="box box-solid">
                        <div class="box-header">
                            <h3 class="box-title">Prospects Summary (New - New Sold - Total Sold)</h3>
                            <h4 class=" btn btn-success " style="width: 100%;">Total Prospects Income {{\App\Entities\Transaction::where('affecting','LIKE','%Prospects%')->sum('cashAmount')}} EGP</h4>

                        </div>
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover table-condensed table-bordered ">
                                            <thead>
                                            <tr>
                                                <th width="20%">#</th>
                                                <th width="20%">Date</th>
                                                <th width="20%">New</th>
                                                <th width="20%">New Sold</th>
                                                <th width="20%">Total Sold</th>
                                            </tr>
                                            </thead>

                                            <tbody>
                                            <?php $total_new = 0;$total_new_sold = 0;$total_total_sold = 0;  ?>
                                            @foreach($prospects_New_Sold as $prospects_New_Sold_item)
                                                <?php
                                                $total_new += intval($prospects_New_Sold_item['New']);
                                                $total_new_sold += intval($prospects_New_Sold_item['New_Sold']);
                                                $total_total_sold += intval($prospects_New_Sold_item['Total_Sold']);  ?>
                                                <tr>
                                                    <td>{{$loop->index + 1}}</td>
                                                    <td>{{$prospects_New_Sold_item['date']}}</td>
                                                    <td>{{$prospects_New_Sold_item['New']}}</td>
                                                    <td style="color: #00a65a">{{$prospects_New_Sold_item['New_Sold']}}</td>
                                                    <td style="color: red">{{$prospects_New_Sold_item['Total_Sold']}}</td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                            <tfoot>
                                            <tr>
                                                <td>#</td>
                                                <td>#</td>
                                                <td>{{$total_new}}</td>
                                                <td>{{$total_new_sold}}</td>
                                                <th>{{$total_total_sold}}</th>
                                            </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <h2 class="btn btn-success btn-block">Online Payments <strong>({{$all_payments->sum('cashAmount')}})</strong></h2>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                سجل العمليات
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="dataTable_wrapper">
                                    <table width="100%" class="table table-striped table-bordered table-hover" id="dataTables-example">
                                        <thead>
                                        <tr>
                                            <th>IR</th>
                                            <th>رقم العملية</th>
                                            <th>المبلغ المدفوع</th>
                                            <th>الرصيد</th>
                                            <th>التاريخ - الوقت</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($all_payments as $item)
                                            <tr class="odd gradeX">
                                                <td>{{$item->User->ref_id}}</td>
                                                <td>{{$item->transId}}</td>
                                                <td>{{$item->amount}}</td>
                                                <td>{{$item->cashAmount}}</td>
                                                <td>{{date('d-m-Y',strtotime($item->created_at))}} <small>{{date('h:i a',strtotime($item->created_at))}}</small></td>
                                            </tr>
                                        @endforeach

                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive -->

                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
            </div>

            <div class="col-md-7">
                <div class="box box-solid">
                    <div class="box-header">
                        <h3 class="box-title">Packages</h3>
                    </div>
                    <div class="box-body">
                        @if($packages)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover table-condensed table-bordered">
                                    <thead>
                                    <tr>
                                        <th width="30">#</th>
                                        <th width="50">Code</th>
                                        <th>Name</th>
                                        <th width="100">PC</th>
                                        <th width="100">Sales</th>
                                        <th width="100">Total</th>
                                        <th width="100" title="This is a simulation, not an accurate number">
                                            <i class="fa fa-exclamation-triangle text-warning"></i>
                                            Spent
                                        </th>
                                    </tr>
                                    </thead>
                                    @php
                                        $total_pc = 0;
                                        $total_sales = 0;
                                    @endphp
                                    <tbody>
                                    @foreach($packages as $package)
                                        <tr>
                                            <td>{{$loop->index + 1}}</td>
                                            <td style="white-space: nowrap">
                                                {{$package->product_code}}

                                                @if($package->merged)
                                                    &nbsp;<small>
                                                        <a title="{{$package->merged_with}}">
                                                            <i class="fa fa-plus"></i>
                                                        </a>
                                                    </small>
                                                @endif
                                            </td>
                                            <td>{{$package->product_name}}</td>
                                            <td>{{$package->product_cashback}}</td>
                                            <td>@money($package->sales)</td>
                                            <td>@money($package->total_pc)</td>
                                            <td>@money($package->spent)</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <th>{{$packages->sum('sales')}}</th>
                                        <th>@money($packages->sum('total_pc'))</th>
                                        <td></td>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
                @if(count($prospects_summary)>0)
                    <div class="box box-solid">
                        <div class="box-header">
                            <h3 class="box-title">Prospects Summary</h3>
                        </div>
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover table-condensed table-bordered ">
                                            <thead>
                                            <tr>
                                                <th width="20%">#</th>
                                                <th width="20%">Governorate</th>
                                                <th width="20%">New</th>
                                                <th width="20%">Used</th>
                                                <th width="20%">Total</th>
                                            </tr>
                                            </thead>

                                            <tbody>
                                            <?php $total_aval = 0;$total_used = 0;$total_total = 0;  ?>
                                            @foreach($prospects_summary as $prospect)
                                                <?php
                                                $total_aval += intval($prospect['avail']);
                                                $total_used += intval($prospect['used']);
                                                $total_total += intval($prospect['total']);  ?>
                                                <tr>
                                                    <td>{{$loop->index + 1}}</td>
                                                    <td>{{$prospect['gov_name']}}</td>
                                                    <td style="color: #00a65a">{{$prospect['avail']}}</td>
                                                    <td style="color: red">{{$prospect['used']}}</td>
                                                    <td>{{$prospect['total']}}</td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                            <tfoot>
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td>{{$total_aval}}</td>
                                                <td>{{$total_used}}</td>
                                                <th>{{$total_total}}</th>
                                            </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <div class="row">
                    <div class="col-md-12">
                        <div class="box box-solid">
                            <div class="box-header">
                                <h3 class="box-title">Courses Summary</h3>
                            </div>
                            <div class="box-body">
                                <table class="table table-hover">
                                    <tbody>

                                    <tr>
                                        <td>Total BPP</td>
                                        <td>{{$totals_BPP}}</td>
                                    </tr>
                                    <tr>
                                        <td>Total VIP</td>
                                        <td>{{$totals_VIP}}</td>
                                    </tr>
                                    <tr>
                                        <td>Total Course Only</td>
                                        <td>{{$totals_ESMC_Course}}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Total Course Includes (BPP + VIP + Dream)</b></td>
                                        <td>{{$totals_ESMC_Course+$totals_BPP+$totals_VIP}}</td>
                                    </tr>
                                    <tr>
                                        <td>Done</td>
                                        <td>{{2700}}</td>
                                    </tr>
                                    <tr>
                                        <td>Remaining</td>
                                        <td>{{($totals_ESMC_Course+$totals_BPP+$totals_VIP)-2700}}</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('extra_css')
    <link href="{{asset('css/morris/morris.css')}}" rel="stylesheet" type="text/css"/>
@endpush
@push('extra_js')
    <!-- Morris.js charts -->
    <script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
    <script src="{{asset('js/plugins/morris/morris.min.js')}}" type="text/javascript"></script>

    <script>
        var donut = new Morris.Donut({
            element: 'sales-chart',
            resize: true,
            colors: ["#f56954", "#00a65a"],
            data: [
                {label: "Remaining", value: '{{$totals['purchase_credit_remaining']}}'},
                {label: "Spent", value: '{{$totals['purchase_credit_out']}}'}
            ],
            hideHover: 'auto'
        });
    </script>
@endpush