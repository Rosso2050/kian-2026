@extends('layouts.system.master')
@section('title', $ticket->ticket_no)

@section('styles')
    <style>
        details.support-investigation-links > summary {
            cursor: pointer;
            list-style: none;
            display: flex;
            align-items: center;
            gap: 8px;
            user-select: none;
        }
        details.support-investigation-links > summary::-webkit-details-marker {
            display: none;
        }
        details.support-investigation-links .toggle-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            border: 1px solid rgba(0, 0, 0, 0.2);
            border-radius: 3px;
            background: #fff;
            font-weight: 700;
            line-height: 1;
        }
        details.support-investigation-links .toggle-icon::before {
            content: '+';
        }
        details.support-investigation-links[open] .toggle-icon::before {
            content: '−';
        }
    </style>
@endsection

@section('content')
    <div class="row page-titles">
        <div class="col-md-8">
            <h4 class="text-themecolor">{{ $ticket->ticket_no }}</h4>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('admin.support.index') }}" class="btn btn-default">{{ __('lang.back') }}</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h4>{{ $ticket->subject }}</h4>
                    <p class="text-muted">
                        {{ optional($ticket->department)->displayName() }}
                        @if($ticket->subdepartment) &rarr; {{ $ticket->subdepartment->displayName() }} @endif
                        @if($ticket->week) | {{ __('lang.support_week') }} {{ $ticket->week->id }} @endif
                    </p>

                    @if(!empty($assist))
                        <div class="alert {{ !empty($assist['requires_manual_review']) ? 'alert-warning' : 'alert-success' }}" style="white-space: normal;">
                            <h4 style="margin-top:0;">
                                {{ __('lang.support_auto_suggested_reply') }}
                                @if(!empty($assist['requires_manual_review']))
                                    <span class="label label-warning">{{ __('lang.support_needs_human_review') }}</span>
                                @else
                                    <span class="label label-success">{{ __('lang.support_ready_to_send') }}</span>
                                @endif
                            </h4>
                            <p>
                                <strong>{{ __('lang.support_analysis') }}:</strong>
                                {{ $assist['intent'] ?: '-' }}
                                @if(!empty($assist['week'])) | {{ $assist['week'] }} @endif
                            </p>

                            @if(!empty($assist['facts']))
                                <div class="row">
                                    @foreach($assist['facts'] as $fact)
                                        <div class="col-md-4 col-sm-6">
                                            <div class="well well-sm">
                                                <small class="text-muted">{{ $fact['label'] }}</small>
                                                <div><strong>{{ $fact['value'] }}</strong></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <label>{{ __('lang.support_suggested_customer_reply') }}</label>
                            <textarea id="suggested-reply" class="form-control" rows="7" readonly>{{ $assist['suggested_reply'] }}</textarea>
                            <button type="button" class="btn btn-info btn-sm m-t-10" id="copy-suggested-reply">{{ __('lang.support_copy_reply') }}</button>

                            @if(!empty($assist['next_steps']))
                                <hr>
                                <strong>{{ __('lang.support_next_steps') }}</strong>
                                <ol style="margin-top:8px; margin-bottom:0;">
                                    @foreach($assist['next_steps'] as $step)
                                        <li>{{ $step }}</li>
                                    @endforeach
                                </ol>
                            @endif

                            @if(!empty($assist['links']))
                                <hr>
                                <details class="support-investigation-links">
                                    <summary>
                                        <span class="toggle-icon" aria-hidden="true"></span>
                                        <strong>{{ __('lang.support_investigation_links') }}</strong>
                                    </summary>
                                    <div class="list-group m-t-10" style="margin-bottom:0;">
                                        @foreach($assist['links'] as $link)
                                            <a class="list-group-item" href="{{ $link['url'] }}" target="_blank" rel="noopener">
                                                <strong>{{ $link['label'] }}</strong>
                                                <div class="text-muted">{{ $link['hint'] }}</div>
                                            </a>
                                        @endforeach
                                    </div>
                                </details>
                            @endif

                            @if(!empty($assist['internal_note']))
                                <hr>
                                <div class="alert alert-danger" style="margin-bottom:0;">
                                    <strong>{{ __('lang.support_internal_note_hidden') }}</strong>
                                    <pre style="white-space: pre-wrap; margin: 8px 0 0;">{{ $assist['internal_note'] }}</pre>
                                </div>
                            @endif
                        </div>
                    @endif

                    @foreach($ticket->messages as $message)
                        <div class="panel {{ $message->is_internal ? 'panel-danger' : ($message->type === 'customer' ? 'panel-primary' : 'panel-success') }}">
                            <div class="panel-heading">
                                <strong>{{ __('lang.support_msg_' . $message->type) }}</strong>
                                <span class="pull-right">{{ $message->created_at->format('Y-m-d H:i') }}</span>
                            </div>
                            <div class="panel-body">
                                <p style="white-space: pre-wrap;">{{ $message->message }}</p>
                                @if($message->attachments->count())
                                    <div class="row">
                                        @foreach($message->attachments as $attachment)
                                            <div class="col-md-3 col-sm-4 col-xs-6">
                                                <a href="{{ route('admin.support.attachment', $attachment->id) }}" target="_blank">
                                                    <img src="{{ route('admin.support.attachment', $attachment->id) }}" class="img-responsive img-thumbnail" alt="">
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    <hr>

                    <form method="post" action="{{ route('admin.support.reply', $ticket->id) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row form-group">
                            <div class="col-md-12">
                                <label>{{ __('lang.support_reply_or_note') }}</label>
                                <textarea name="message" id="admin-reply-box" class="form-control" rows="5" required></textarea>
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-md-6">
                                <input type="file" name="attachments[]" class="form-control" multiple accept="image/jpeg,image/png,image/webp">
                            </div>
                            <div class="col-md-3">
                                <label style="display:block;">
                                    <input type="checkbox" name="is_internal" value="1"> {{ __('lang.support_internal_note') }}
                                </label>
                            </div>
                        </div>
                        <button class="btn btn-primary">{{ __('lang.support_send') }}</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h4>{{ __('lang.support_ticket_information') }}</h4>
                    <p><strong>{{ __('lang.support_customer') }}:</strong> {{ optional($ticket->customer)->fullname }}</p>
                    <p><strong>{{ __('lang.ref_id') }}:</strong> {{ optional($ticket->customer)->ref_id }}</p>
                    <p><strong>{{ __('lang.mobile') }}:</strong> {{ optional($ticket->customer)->mobile }}</p>
                    <p><strong>{{ __('lang.support_status') }}:</strong> {{ __('lang.support_status_' . $ticket->status) }}</p>
                    <p><strong>{{ __('lang.support_priority') }}:</strong> {{ __('lang.support_priority_' . $ticket->priority) }}</p>
                    <p><strong>{{ __('lang.support_assigned') }}:</strong> {{ optional($ticket->assignedAdmin)->fullname ?: '-' }}</p>
                    <p><strong>{{ __('lang.support_created') }}:</strong> {{ $ticket->created_at->format('Y-m-d H:i') }}</p>
                    <p><strong>{{ __('lang.support_updated') }}:</strong> {{ $ticket->updated_at->format('Y-m-d H:i') }}</p>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h4>{{ __('lang.support_customer_summary') }}</h4>
                    @if($ticket->customer)
                        <p><strong>{{ __('lang.support_money_balance') }}:</strong> {{ number_format((float) $ticket->customer->balance('ec'), 2) }}</p>
                        <p><strong>{{ __('lang.support_purchase_balance') }}:</strong> {{ number_format((float) purchaseCalc($ticket->customer, true)->sum('amount'), 2) }}</p>
                        <p><strong>{{ __('lang.support_current_package') }}:</strong> {{ optional($ticket->customer->primaryNode)->active ? __('lang.support_active') : __('lang.support_inactive') }}</p>
                    @else
                        <p class="text-muted" style="margin-bottom:0;">-</p>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <form method="post" action="{{ route('admin.support.assign', $ticket->id) }}">
                        @csrf
                        <label>{{ __('lang.support_assign_admin') }}</label>
                        <select name="assigned_admin_id" class="form-control">
                            <option value="">{{ __('lang.support_select_admin') }}</option>
                            @foreach($admins as $admin)
                                <option value="{{ $admin->id }}" {{ $ticket->assigned_admin_id == $admin->id ? 'selected' : '' }}>
                                    {{ $admin->fullname }} ({{ $admin->ref_id }})
                                </option>
                            @endforeach
                        </select>
                        <button class="btn btn-info btn-block m-t-10">{{ __('lang.support_assign') }}</button>
                    </form>

                    <hr>

                    <form method="post" action="{{ route('admin.support.status', $ticket->id) }}">
                        @csrf
                        <label>{{ __('lang.support_status') }}</label>
                        <select name="status" class="form-control">
                            @foreach(['new','open','waiting_for_support','waiting_for_customer','in_progress','escalated','resolved','closed'] as $status)
                                <option value="{{ $status }}" {{ $ticket->status === $status ? 'selected' : '' }}>{{ __('lang.support_status_' . $status) }}</option>
                            @endforeach
                        </select>
                        <textarea name="resolution_note" class="form-control m-t-10" rows="4" placeholder="{{ __('lang.support_resolution_comment') }}"></textarea>
                        <button class="btn btn-success btn-block m-t-10">{{ __('lang.support_update') }}</button>
                    </form>
                </div>
            </div>

            @if($ticket->rating)
                <div class="card">
                    <div class="card-body">
                        <h4>{{ __('lang.support_customer_rating') }}</h4>
                        <p style="font-size:22px; color:#f5c518; letter-spacing:2px;">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa fa-star{{ $i <= (int) $ticket->rating->rating ? '' : '-o' }}" style="color: {{ $i <= (int) $ticket->rating->rating ? '#f5c518' : '#cbd5e1' }};"></i>
                            @endfor
                        </p>
                        <p>{{ $ticket->rating->comment }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        (function () {
            var copyBtn = document.getElementById('copy-suggested-reply');
            var source = document.getElementById('suggested-reply');
            var target = document.getElementById('admin-reply-box');
            if (!copyBtn || !source || !target) {
                return;
            }
            copyBtn.addEventListener('click', function () {
                target.value = source.value;
                target.focus();
            });
        })();
    </script>
@endsection
