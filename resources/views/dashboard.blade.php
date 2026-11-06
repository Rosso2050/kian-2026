@extends('layouts.system.master')
@section('title','Dashboard')
@section('styles')
    <link href="{{url('system')}}/dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/chartist.js/latest/chartist.min.css" rel="stylesheet" type="text/css"/>
    <style>
        .date-filter-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
        }

        .category-box {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            border-radius: 12px;
            padding: 20px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .category-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        .category-box.category-1 {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        }

        .category-box.category-2 {
            background: linear-gradient(135deg, #8e44ad 0%, #9b59b6 100%);
        }

        .category-box.category-3 {
            background: linear-gradient(135deg, #2980b9 0%, #3498db 100%);
        }

        .category-box.category-4 {
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        }

        .category-box.category-5 {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        }

        .category-box.category-6 {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
        }

        .category-box.category-7 {
            background: linear-gradient(135deg, #d35400 0%, #e67e22 100%);
        }

        .category-box.category-8 {
            background: linear-gradient(135deg, #7f8c8d 0%, #95a5a6 100%);
        }

        .category-box.category-9 {
            background: linear-gradient(135deg, #16a085 0%, #1abc9c 100%);
        }

        .category-box.category-10 {
            background: linear-gradient(135deg, #c0392b 0%, #e74c3c 100%);
        }

        .category-box.category-11 {
            background: linear-gradient(135deg, #8e44ad 0%, #9b59b6 100%);
        }

        .category-box.category-12 {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        }

        .category-box.category-13 {
            background: linear-gradient(135deg, #d35400 0%, #e67e22 100%);
        }

        .category-box.category-14 {
            background: linear-gradient(135deg, #2980b9 0%, #3498db 100%);
        }

        .category-box.category-15 {
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        }

        .category-box.category-16 {
            background: linear-gradient(135deg, #7f8c8d 0%, #95a5a6 100%);
        }

        .category-box.category-17 {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        }

        .category-amount {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .category-name {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .category-count {
            font-size: 0.9rem;
            opacity: 0.8;
            margin-top: 5px;
        }

        .btn-filter {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            color: white;
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #ddd;
        }

        .grand-total-bar {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            border-radius: 12px;
            padding: 25px;
            margin: 20px 0;
            color: white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .grand-total-bar::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .grand-total-content {
            position: relative;
            z-index: 1;
        }

        .grand-total-label {
            font-size: 1.2rem;
            font-weight: 500;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .grand-total-amount {
            font-size: 3rem;
            font-weight: bold;
            color: #fff;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .grand-total-currency {
            font-size: 1.5rem;
            margin-left: 10px;
            opacity: 0.8;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .category-box {
                margin-bottom: 15px;
                padding: 15px;
            }

            .category-amount {
                font-size: 1.5rem;
            }

            .date-filter-card {
                padding: 15px;
            }

            .grand-total-amount {
                font-size: 2rem;
            }

            .grand-total-currency {
                font-size: 1.2rem;
            }

            .grand-total-bar {
                padding: 20px;
                margin: 15px 0;
            }

            .btn-filter {
                width: 100%;
                margin-top: 10px;
            }
        }

        @media (max-width: 576px) {
            .category-box {
                padding: 12px;
            }

            .category-amount {
                font-size: 1.3rem;
            }

            .category-name {
                font-size: 1rem;
            }
        }

        /* Separator Line Styles */
        .separator-line {
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #2c3e50, #34495e, #2c3e50);
            margin: 30px 0;
            border-radius: 1px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Savings Report Section */
        .savings-report-section {
            margin-top: 20px;
        }

        .section-title {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 1.3rem;
            text-align: center;
        }

        /* Savings Box Styles */
        .savings-box-1 { background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%); color: #ffffff; }
        .savings-box-2 { background: linear-gradient(135deg, #8e44ad 0%, #9b59b6 100%); color: #ffffff; }
        .savings-box-3 { background: linear-gradient(135deg, #2980b9 0%, #3498db 100%); color: #ffffff; }
        .savings-box-4 { background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%); color: #ffffff; }
        .savings-box-5 { background: linear-gradient(135deg, #e67e22 0%, #f39c12 100%); color: #ffffff; }
        .savings-box-6 { background: linear-gradient(135deg, #16a085 0%, #1abc9c 100%); color: #ffffff; }
        .savings-box-7 { background: linear-gradient(135deg, #c0392b 0%, #e74c3c 100%); color: #ffffff; }
        .savings-box-8 { background: linear-gradient(135deg, #d35400 0%, #e67e22 100%); color: #ffffff; }

        .savings-box-1:hover { background: linear-gradient(135deg, #1a252f 0%, #2c3e50 100%); }
        .savings-box-2:hover { background: linear-gradient(135deg, #7d3c98 0%, #8e44ad 100%); }
        .savings-box-3:hover { background: linear-gradient(135deg, #2471a3 0%, #2980b9 100%); }
        .savings-box-4:hover { background: linear-gradient(135deg, #229954 0%, #27ae60 100%); }
        .savings-box-5:hover { background: linear-gradient(135deg, #ca6f1e 0%, #e67e22 100%); }
        .savings-box-6:hover { background: linear-gradient(135deg, #138d75 0%, #16a085 100%); }
        .savings-box-7:hover { background: linear-gradient(135deg, #a93226 0%, #c0392b 100%); }
        .savings-box-8:hover { background: linear-gradient(135deg, #ba4a00 0%, #d35400 100%); }

        @media (max-width: 768px) {
            .separator-line {
                margin: 20px 0;
            }

            .section-title {
                font-size: 1.1rem;
                margin-bottom: 15px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="loading-overlay">
        <div class="loading-spinner"></div>
    </div>

    <div class="row page-titles">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <h4 class="text-themecolor">Welcome {{\Illuminate\Support\Facades\Auth::user()->name}} </h4>
        </div>
    </div>
    @include('layouts.system.alert')

    @can('ادارة المصروفات')
        <!-- Date Filter Card -->
        <div class="date-filter-card">
            <div class="row">
                <div class="col-md-4">
                    <label for="date_from">From Date:</label>
                    <input type="date" id="date_from" class="form-control" value="{{ $date_from }}">
                </div>
                <div class="col-md-4">
                    <label for="date_to">To Date:</label>
                    <input type="date" id="date_to" class="form-control" value="{{ $date_to }}">
                </div>
                <div class="col-md-4">
                    <label>&nbsp;</label>
                    <button type="button" class="btn btn-filter form-control" onclick="updateDashboard()">
                        <i class="fa fa-filter"></i> Filter
                    </button>
                </div>
            </div>
        </div>

        <!-- Grand Total Expenses Bar -->
        <div class="grand-total-bar">
            <div class="grand-total-content">
                <div class="grand-total-label">Total Expenses</div>
                <div class="grand-total-amount">
                    {{ number_format(collect($expenseSummary)->sum('amount')) }}
                    <span class="grand-total-currency">EGP</span>
                </div>
            </div>
        </div>

        <!-- Expense Category Summary -->
        <div class="row" id="categoryContainer">
            @if(count($expenseSummary) > 0)
                @foreach($expenseSummary as $category)
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="category-box category-{{ $category['category_id'] }}"
                             onclick="navigateToExpenses({{ $category['category_id'] }})">
                            <div class="category-content">
                                <div class="category-amount">{{ number_format($category['amount']) }} EGP</div>
                                <div class="category-name">{{ __('lang.'.$category['category_name']) }}</div>
                                <div class="category-count">( <strong>{{ $category['count'] }}</strong> ) expenses</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-12">
                    <div class="empty-state">
                        <i class="fa fa-chart-bar"></i>
                        <h4>No Expenses Found</h4>
                        <p>No expense data available for the selected date range.</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Horizontal Separator -->
        @if(Auth::user()->id == 1)
            <div class="separator-line"></div>

            <!-- Savings Report Summary (Admin Only) -->
            <div class="savings-report-section">
                <h4 class="section-title">Savings Report Summary</h4>
                <div class="row" id="savingsContainer">
                    @if(isset($savingsData))
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="category-box savings-box-1">
                                <div class="category-content">
                                    <div class="category-amount">{{ number_format($savingsData['total_sales']) }} EGP</div>
                                    <div class="category-name">@lang('lang.sales')</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="category-box savings-box-2">
                                <div class="category-content">
                                    <div class="category-amount">{{ number_format($savingsData['total_annual_renew_fees']) }} EGP</div>
                                    <div class="category-name">@lang('lang.Annual Renew')</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="category-box savings-box-3">
                                <div class="category-content">
                                    <div class="category-amount">{{ number_format($savingsData['total_expired_pc']) }} EGP</div>
                                    <div class="category-name">@lang('lang.expired pc')</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="category-box savings-box-4">
                                <div class="category-content">
                                    <div class="category-amount">{{ number_format($savingsData['total_blocked_deducts']) }} EGP</div>
                                    <div class="category-name">@lang('lang.Blocked Deducts')</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="category-box savings-box-5">
                                <div class="category-content">
                                    <div class="category-amount">{{ number_format($savingsData['total_expired_accounts_deducts']) }} EGP</div>
                                    <div class="category-name">@lang('lang.Expired Deducts')</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="category-box savings-box-6">
                                <div class="category-content">
                                    <div class="category-amount">{{ number_format($savingsData['total_commissions']) }} EGP</div>
                                    <div class="category-name">@lang('lang.commissions')</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="category-box savings-box-7">
                                <div class="category-content">
                                    <div class="category-amount">{{ number_format($savingsData['total_released_pc']) }} EGP</div>
                                    <div class="category-name">@lang('lang.pc')</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="category-box savings-box-8">
                                <div class="category-content">
                                    <div class="category-amount">{{ number_format($savingsData['total_profit']) }} EGP</div>
                                    <div class="category-name">@lang('lang.profit')</div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    @endcan

@endsection

@section('scripts')
    <script src="{{url('system/')}}/dist/js/dashboard1.js"></script>
    <script>
        function updateDashboard() {
            const dateFrom = document.getElementById('date_from').value;
            const dateTo = document.getElementById('date_to').value;

            if (!dateFrom || !dateTo) {
                alert('Please select both from and to dates');
                return;
            }

            if (new Date(dateFrom) > new Date(dateTo)) {
                alert('From date cannot be greater than to date');
                return;
            }

            // Show loading overlay
            document.querySelector('.loading-overlay').style.display = 'flex';

            // Reload page with new date parameters
            const url = new URL(window.location.href);
            url.searchParams.set('date_from', dateFrom);
            url.searchParams.set('date_to', dateTo);
            window.location.href = url.toString();
        }

        function navigateToExpenses(categoryId) {
            const dateFrom = document.getElementById('date_from').value;
            const dateTo = document.getElementById('date_to').value;

            // Navigate to expenses page with filters
            const url = new URL('{{ route("admin.expenses.index") }}');
            url.searchParams.set('date_from', dateFrom);
            url.searchParams.set('date_to', dateTo);
            url.searchParams.set('category', categoryId);

            window.location.href = url.toString();
        }

        // Hide loading overlay when page loads
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelector('.loading-overlay').style.display = 'none';
        });
    </script>
@endsection
