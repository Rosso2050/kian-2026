<?php

namespace App\Http\Controllers\Backend\Events;

use App\Http\Controllers\Controller;
use App\Entities\Events\EventRefundRequest;
use App\Entities\Events\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RefundController extends Controller
{
    public function index(Request $request)
    {
        $query = EventRefundRequest::with(['registration.event', 'user']);

        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        } else {
             // Default to pending if no status is provided, or maybe show all?
             // The user said "keep done requests when filter of status is 'done'"
             // This suggests that if I don't filter, I might see something else or nothing?
             // Usually, default view shows 'pending' to focus on work items.
             if (!$request->has('status')) {
                 $query->where('status', 'pending');
             }
        }

        $requests = $query->latest()->paginate(20);
            
        return view('system.events.refunds.index', compact('requests'));
    }

    public function show($id)
    {
        $refundRequest = EventRefundRequest::with(['registration.event', 'user'])->findOrFail($id);
        return view('system.events.refunds.show', compact('refundRequest'));
    }

    public function complete(Request $request, $id)
    {
        $request->validate([
            'proof_image' => 'required|image|max:2048',
            'admin_note' => 'nullable|string'
        ]);

        $refundRequest = EventRefundRequest::findOrFail($id);
        if ($refundRequest->status != 'pending') {
            return back()->with('error', 'Request is not pending.');
        }

        DB::beginTransaction();
        try {
            $path = '';
            if ($request->has('proof_image')) {
                 $image = $request->file('proof_image');
                 $valid = ['jpg', 'jpeg', 'png', 'gif'];
                 if (in_array(strtolower($image->getClientOriginalExtension()), $valid)) {
                     $name_photo = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                     $destinationPath = public_path('/refund_proofs');
                     $image->move($destinationPath, $name_photo);
                     $path = 'refund_proofs/' . $name_photo;
                     $refundRequest->proof_image = $name_photo; // Only store filename or path depending on usage? 
                     // The user snippet uses: $item->contract_file = $name_photo; 
                     // And in show.blade.php I used asset('storage/' . $refundRequest->proof_image) which implies storage link.
                     // But user says: "remove word 'storage' from showing any photo because i don't want link storage to public"
                     // So I should store in public_path and access directly via asset($refundRequest->proof_image) if I store relative path, or just filename.
                     // The user snippet stores filename only in DB: $item->contract_file = $name_photo;
                     // But also defines $file_photo = (public_path() . '/contracts/' . $item->contract_file);
                     
                     // Let's store just the filename in DB to be consistent with their snippet, 
                     // OR store the relative path 'refund_proofs/filename.jpg' if that's easier.
                     // However, their snippet just stores $name_photo.
                     // I will store the filename, but I need to make sure I update the view to look in 'refund_proofs/'
                     
                     $refundRequest->proof_image = $name_photo;
                 }
            }

            $refundRequest->status = 'completed';
            $refundRequest->admin_note = $request->admin_note;
            $refundRequest->save();

            // Mark registration as refunded/rejected
            $refundRequest->registration->status = 'refunded'; // Using 'refunded' to distinguish from rejected
            $refundRequest->registration->save();

            DB::commit();
            return redirect()->route('admin.events.refunds.index')->with('success', 'Refund marked as completed.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
    
    public function reject(Request $request, $id)
    {
         $request->validate([
            'admin_note' => 'required|string'
        ]);

        $refundRequest = EventRefundRequest::findOrFail($id);
        if ($refundRequest->status != 'pending') {
            return back()->with('error', 'Request is not pending.');
        }
        
        $refundRequest->status = 'rejected';
        $refundRequest->admin_note = $request->admin_note;
        $refundRequest->save();
        
        // Revert registration status to approved? Or keep as refund_requested?
        // If rejected, user still holds the ticket? Or is it cancelled without refund?
        // Usually if refund is rejected, they keep the ticket (status approved) or it's cancelled without refund (rejected).
        // Let's assume they keep the ticket if refund is denied.
        $refundRequest->registration->status = 'approved';
        $refundRequest->registration->save();
        
        return redirect()->route('admin.events.refunds.index')->with('success', 'Refund request rejected.');
    }
}
