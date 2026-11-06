@extends('layouts.system.master')
@section('title', 'Process Refund Request')

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Process Refund Request #{{ $refundRequest->id }}</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
             <a href="{{ route('admin.events.refunds.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Request Details</div>
                <div class="card-body">
                    <p><strong>User:</strong> {{ $refundRequest->user->name }} ({{ $refundRequest->user->ref_id }})</p>
                    <p><strong>Event:</strong> {{ $refundRequest->registration->event->name_en }}</p>
                    <p><strong>Registration ID:</strong> {{ $refundRequest->registration->id }}</p>
                    <p><strong>Refund Amount:</strong> {{ $refundRequest->amount }} EGP</p>
                    <p><strong>Requested At:</strong> {{ $refundRequest->created_at->format('Y-m-d H:i') }}</p>
                    
                    @if($refundRequest->registration->event->phone_wallet_number)
                        <div class="alert alert-info">
                            <strong>Event Wallet Number:</strong> {{ $refundRequest->registration->event->phone_wallet_number }}
                            <br>
                            <small>Use this if refunding from the same wallet, or check user's contact info.</small>
                        </div>
                    @endif
                    
                    <p><strong>User Phone:</strong> {{ $refundRequest->user->mobile }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Action / Status</div>
                <div class="card-body">
                    @if($refundRequest->status == 'pending')
                        <h5>Complete Refund</h5>
                        <p class="text-muted">Manually transfer <strong>{{ $refundRequest->amount }}</strong> to the user, then upload the proof below.</p>
                        
                        <form action="{{ route('admin.events.refunds.complete', $refundRequest->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label>Proof Image <span class="text-danger">*</span></label>
                                <input type="file" name="proof_image" class="form-control" required accept="image/*">
                            </div>
                            <div class="form-group">
                                <label>Admin Note (Optional)</label>
                                <textarea name="admin_note" class="form-control" rows="2"></textarea>
                            </div>
                            <button type="submit" class="btn btn-success btn-block">Upload Proof & Mark Completed</button>
                        </form>
                        
                        <hr>
                        
                        <h5>Reject Request</h5>
                        <form action="{{ route('admin.events.refunds.reject', $refundRequest->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label>Reason <span class="text-danger">*</span></label>
                                <textarea name="admin_note" class="form-control" required placeholder="Reason for rejection"></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger btn-block" onclick="return confirm('Are you sure you want to reject this refund request?')">Reject Request</button>
                        </form>
                    @elseif($refundRequest->status == 'completed')
                        <div class="alert alert-success">
                            <h4 class="alert-heading"><i class="fa fa-check-circle"></i> Refund Completed</h4>
                            <p>This request has been processed and completed.</p>
                        </div>
                        
                        <p><strong>Processed Date:</strong> {{ $refundRequest->updated_at->format('Y-m-d H:i') }}</p>
                        
                        @if($refundRequest->admin_note)
                            <p><strong>Admin Note:</strong><br> {{ $refundRequest->admin_note }}</p>
                        @endif
                        
                        @if($refundRequest->proof_image)
                            <div class="mt-3">
                                <strong>Transaction Proof:</strong><br>
                                <a href="{{ asset('refund_proofs/' . $refundRequest->proof_image) }}" target="_blank">
                                    <img src="{{ asset('refund_proofs/' . $refundRequest->proof_image) }}" alt="Proof" class="img-fluid img-thumbnail" style="max-height: 300px;">
                                </a>
                            </div>
                        @endif

                    @elseif($refundRequest->status == 'rejected')
                        <div class="alert alert-danger">
                            <h4 class="alert-heading"><i class="fa fa-times-circle"></i> Refund Rejected</h4>
                            <p>This request has been rejected.</p>
                        </div>
                        <p><strong>Rejected Date:</strong> {{ $refundRequest->updated_at->format('Y-m-d H:i') }}</p>
                        <p><strong>Rejection Reason:</strong><br> {{ $refundRequest->admin_note }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
