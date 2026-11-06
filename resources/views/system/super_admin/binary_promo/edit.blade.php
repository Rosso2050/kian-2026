@extends('layouts.system.master')
@section('title', $title)

@section('content')
    <section class="content">
        @include('layouts.system.alert')
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ $title }}</h3>
            </div>
            <div class="card-body">
                <form method="post" action="{{ route('admin.binary_promo.update') }}">
                    @csrf
                    <div class="row form-group">
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <label for="default_check_amount"><strong>Default check amount</strong></label>
                            <input type="number" step="0.01" min="0" name="default_check_amount" id="default_check_amount"
                                   value="{{ old('default_check_amount', $binaryPromo->default_check_amount) }}"
                                   class="form-control @error('default_check_amount') is-invalid @enderror" required>
                            @error('default_check_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <hr>
                    <h5>Station 2</h5>
                    <div class="row form-group">
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <label for="station_2_condition"><strong>Station 2 condition</strong></label>
                            <input type="number" min="0" step="1" name="station_2_condition" id="station_2_condition"
                                   value="{{ old('station_2_condition', $binaryPromo->station_2_condition) }}"
                                   class="form-control @error('station_2_condition') is-invalid @enderror" required>
                            @error('station_2_condition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <label for="station_2_check_amount"><strong>Station 2 check amount</strong></label>
                            <input type="number" step="0.01" min="0" name="station_2_check_amount" id="station_2_check_amount"
                                   value="{{ old('station_2_check_amount', $binaryPromo->station_2_check_amount) }}"
                                   class="form-control @error('station_2_check_amount') is-invalid @enderror" required>
                            @error('station_2_check_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <h5>Station 3</h5>
                    <div class="row form-group">
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <label for="station_3_condition"><strong>Station 3 condition</strong></label>
                            <input type="number" min="0" step="1" name="station_3_condition" id="station_3_condition"
                                   value="{{ old('station_3_condition', $binaryPromo->station_3_condition) }}"
                                   class="form-control @error('station_3_condition') is-invalid @enderror" required>
                            @error('station_3_condition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <label for="station_3_check_amount"><strong>Station 3 check amount</strong></label>
                            <input type="number" step="0.01" min="0" name="station_3_check_amount" id="station_3_check_amount"
                                   value="{{ old('station_3_check_amount', $binaryPromo->station_3_check_amount) }}"
                                   class="form-control @error('station_3_check_amount') is-invalid @enderror" required>
                            @error('station_3_check_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <h5>Station 4</h5>
                    <div class="row form-group">
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <label for="station_4_condition"><strong>Station 4 condition</strong></label>
                            <input type="number" min="0" step="1" name="station_4_condition" id="station_4_condition"
                                   value="{{ old('station_4_condition', $binaryPromo->station_4_condition) }}"
                                   class="form-control @error('station_4_condition') is-invalid @enderror" required>
                            @error('station_4_condition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <label for="station_4_check_amount"><strong>Station 4 check amount</strong></label>
                            <input type="number" step="0.01" min="0" name="station_4_check_amount" id="station_4_check_amount"
                                   value="{{ old('station_4_check_amount', $binaryPromo->station_4_check_amount) }}"
                                   class="form-control @error('station_4_check_amount') is-invalid @enderror" required>
                            @error('station_4_check_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <h5>Station 5</h5>
                    <div class="row form-group">
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <label for="station_5_condition"><strong>Station 5 condition</strong></label>
                            <input type="number" min="0" step="1" name="station_5_condition" id="station_5_condition"
                                   value="{{ old('station_5_condition', $binaryPromo->station_5_condition) }}"
                                   class="form-control @error('station_5_condition') is-invalid @enderror" required>
                            @error('station_5_condition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <label for="station_5_check_amount"><strong>Station 5 check amount</strong></label>
                            <input type="number" step="0.01" min="0" name="station_5_check_amount" id="station_5_check_amount"
                                   value="{{ old('station_5_check_amount', $binaryPromo->station_5_check_amount) }}"
                                   class="form-control @error('station_5_check_amount') is-invalid @enderror" required>
                            @error('station_5_check_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">@lang('lang.update')</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
