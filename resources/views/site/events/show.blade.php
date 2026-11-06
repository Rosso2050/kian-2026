@extends('layouts.site.master')
@section('title', app()->getLocale() == 'ar' ? $event->name_ar : $event->name_en)
@section('content')
<section class="container" id="content">
    @include('layouts.system.alert')
    
    <div class="card">
        <div class="card-header">
            <h3>{{ app()->getLocale() == 'ar' ? $event->name_ar : $event->name_en }}</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <p><strong>@lang('lang.description'):</strong></p>
                    <p>{!! nl2br(e(app()->getLocale() == 'ar' ? $event->description_ar : $event->description_en)) !!}</p>
                    
                    <p><strong>@lang('lang.date'):</strong> {{ $event->start_date->format('Y-m-d H:i') }} - {{ $event->end_date->format('Y-m-d H:i') }}</p>
                    <p><strong>@lang('lang.location'):</strong> {{ app()->getLocale() == 'ar' ? $event->location_ar : $event->location_en }}</p>
                </div>
                <div class="col-md-4">
                    <div class="card border-primary mb-3">
                        <div class="card-header bg-primary text-white">@lang('lang.registration')</div>
                        <div class="card-body">
                            @if($activeRate)
                                <h4 class="card-title text-center">{{ $activeRate->price }} @lang('lang.currency')</h4>
                                <p class="text-center text-muted">{{ app()->getLocale() == 'ar' ? $activeRate->name_ar : $activeRate->name_en }}</p>
                                
                                <form action="{{ route('site.events.register', $event->id) }}" method="POST">
                                    @csrf
                                    
                                    @if($event->allow_installments && $activeRate->allow_installments)
                                        <div class="form-group">
                                            <label>@lang('lang.payment_method')</label>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="payment_method" id="pay_full" value="full" checked>
                                                <label class="form-check-label" for="pay_full">
                                                    @lang('lang.full_payment') ({{ $activeRate->price }} @lang('lang.currency'))
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="payment_method" id="pay_install" value="installment">
                                                <label class="form-check-label" for="pay_install">
                                                    @lang('lang.installments') 
                                                    (@lang('lang.first_payment'): 
                                                    @if($activeRate->first_payment_type == 'percent')
                                                        {{ ($activeRate->price * $activeRate->first_payment_value) / 100 }} @lang('lang.currency')
                                                    @else
                                                        {{ $activeRate->first_payment_value }} @lang('lang.currency')
                                                    @endif
                                                    )
                                                </label>
                                            </div>
                                        </div>
                                    @endif

                                    @if($event->has_tshirt)
                                        <div class="form-group">
                                            <label>@lang('lang.tshirt_size')</label>
                                            <select name="tshirt_size" class="form-control" required>
                                                <option value="">@lang('lang.select_size')</option>
                                                @foreach($event->tshirt_sizes ?? [] as $size)
                                                    <option value="{{ $size }}">{{ trans('lang.size_'.$size) !== 'lang.size_'.$size ? trans('lang.size_'.$size) : $size }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif

                                    @foreach($event->fields as $field)
                                        <div class="form-group">
                                            <label>{{ app()->getLocale() == 'ar' ? $field->label_ar : $field->label_en }}</label>
                                            @if($field->type == 'text')
                                                <input type="text" name="fields[{{ $field->field_name }}]" class="form-control" {{ $field->is_required ? 'required' : '' }}>
                                            @elseif($field->type == 'number')
                                                <input type="number" name="fields[{{ $field->field_name }}]" class="form-control" {{ $field->is_required ? 'required' : '' }}>
                                            @elseif($field->type == 'date')
                                                <input type="date" name="fields[{{ $field->field_name }}]" class="form-control" {{ $field->is_required ? 'required' : '' }}>
                                            @elseif($field->type == 'select')
                                                <select name="fields[{{ $field->field_name }}]" class="form-control" {{ $field->is_required ? 'required' : '' }}>
                                                    <option value="">@lang('lang.select')</option>
                                                    @foreach($field->options as $option)
                                                        <option value="{{ $option }}">{{ $option }}</option>
                                                    @endforeach
                                                </select>
                                            @endif
                                        </div>
                                    @endforeach
                                    <input type="hidden" name="rate_id" value="{{ $activeRate->id }}">
                                    
                                    @if($event->purchase_type == 'others')
                                        <div class="form-group">
                                            <label>@lang('lang.ticket_holder_name')</label>
                                            <input type="text" name="ticket_holder_name" class="form-control" value="{{ Auth::user()->name }}" placeholder="@lang('lang.ticket_holder_name_placeholder')">
                                            <small class="form-text text-muted">@lang('lang.ticket_holder_help')</small>
                                        </div>
                                    @endif

                                    <button type="submit" class="btn btn-success btn-block">@lang('lang.register_now')</button>
                                </form>
                            @else
                                <div class="alert alert-warning">
                                    @lang('lang.registration_closed')
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
