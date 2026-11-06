@extends('layouts.system.master')
@section('title', 'T-Shirt Report')
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">T-Shirt Report</h4>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.events.reports.tshirt') }}" method="GET" class="form-inline mb-3">
                <label class="mr-2">Select Event:</label>
                <select name="event_id" class="form-control mr-2" onchange="this.form.submit()">
                    <option value="">-- Select Event --</option>
                    @foreach($events as $e)
                        <option value="{{ $e->id }}" {{ request('event_id') == $e->id ? 'selected' : '' }}>
                            {{ $e->name_en }}
                        </option>
                    @endforeach
                </select>
            </form>

            @if(request('event_id') && count($report) > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Size</th>
                                <th>Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($report as $row)
                                <tr>
                                    <td>{{ $row->tshirt_size }}</td>
                                    <td>{{ $row->total }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @elseif(request('event_id'))
                <p>No data found for this event.</p>
            @endif
        </div>
    </div>
@endsection
