<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Entities\Events\Event;
use App\Entities\Events\EventRate;
use App\Entities\Events\EventRegistration;
use App\Entities\Events\EventPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Event::where('end_date', '>', now());
        
        // Visibility Check
        // If event.active_agencies_only is true, check if user is active
        // Active Agency: user->primarynode->active != 0
        // Updated to remove require_agency
        
        $isActive = false;
        if ($user && $user->primaryNode && $user->primaryNode->active != 0) {
            $isActive = true;
        }
        
        if (!$isActive) {
            $query->where('active_agencies_only', false);
        }
        
        $events = $query->orderBy('start_date', 'asc')->get();
        return view('site.events.index', compact('events'));
    }

    public function show($id)
    {
        $event = Event::with(['rates', 'fields'])->findOrFail($id);
        
        if ($event->end_date < now()) {
            return redirect()->route('site.events.index')->with('error', trans('lang.registration_closed'));
        }
        
        // Visibility Check again
        $user = Auth::user();
        $isActive = false;
        if ($user && $user->primaryNode && $user->primaryNode->active != 0) {
            $isActive = true;
        }
        
        if ($event->active_agencies_only && !$isActive) {
             return redirect()->route('site.events.index')->with('error', trans('lang.access_denied'));
        }

        $activeRate = $event->rates()
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();

        return view('site.events.show', compact('event', 'activeRate'));
    }

    public function register(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        
        // Validation
        $rules = [
            'rate_id' => 'required|exists:event_rates,id',
            'tshirt_size' => $event->has_tshirt ? 'required' : 'nullable',
        ];
        
        foreach ($event->fields as $field) {
            if ($field->is_required) {
                $rules['fields.'.$field->field_name] = 'required';
            }
        }
        
        $request->validate($rules);
        
        // Prevent double registration? 
        // "Events are fully isolated". 
        // But same user shouldn't register twice for same event usually.
        // Update: If purchase_type is 'others', allow multiple.
        
        if ($event->purchase_type == 'self') {
            $existing = EventRegistration::where('user_id', Auth::id())->where('event_id', $event->id)->first();
            if ($existing) {
                return redirect()->route('site.events.my_registrations')->with('info', trans('lang.already_registered'));
            }
        }
        
        // If purchase_type is others, validate ticket_holder_name if provided, or default to auth user
        $ticketHolderName = Auth::user()->name; // Default
        if ($event->purchase_type == 'others') {
             if ($request->filled('ticket_holder_name')) {
                 $ticketHolderName = $request->ticket_holder_name;
             }
        }

        // Calculate Amount
        $currentDate = now();
        $rate = $event->rates()
            ->where('id', $request->rate_id)
            ->where('start_date', '<=', $currentDate)
            ->where('end_date', '>=', $currentDate)
            ->firstOrFail();
            
        $totalAmount = $rate->price;
        $paidAmount = 0;
        $remainingAmount = $totalAmount;
        
        // Check installment choice
        // If allow_installments is true on EVENT and RATE
        // And user chose it? 
        // Let's assume if they select a rate, they follow that rate's rules.
        // But a rate might say "Installment Allowed". Does that mean MANDATORY?
        // Usually "Allowed" means optional.
        // I should have a radio button in form: "Full Payment" or "Installment" (if allowed).
        
        $isInstallment = false;
        if ($rate->allow_installments && $request->payment_method == 'installment') {
            $isInstallment = true;
            if ($rate->first_payment_type == 'percent') {
                $firstPayment = ($totalAmount * $rate->first_payment_value) / 100;
            } else {
                $firstPayment = $rate->first_payment_value;
            }
            // For the record, we set paid/remaining based on what happens NEXT (payment).
            // But here we initialize.
            // Actually, we don't set paid_amount until they pay.
            // But we can store the PLAN.
        }

        DB::beginTransaction();
        try {
            $reg = EventRegistration::create([
                'user_id' => Auth::id(),
                'event_id' => $event->id,
                'rate_id' => $rate->id,
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'paid_amount' => 0,
                'remaining_amount' => $totalAmount,
                'tshirt_size' => $request->tshirt_size,
                'custom_fields' => $request->fields, // Cast to array in model
                'is_installment' => $isInstallment,
                'ticket_holder_name' => $ticketHolderName,
            ]);
            
            DB::commit();
            return redirect()->route('site.events.payment', $reg->id);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function payment($id)
    {
        $reg = EventRegistration::findOrFail($id);
        if ($reg->user_id != Auth::id()) abort(403);
        
        // Late Payment / Price Increase Logic
        // Check if there is a currently active rate that is different from the registration rate
        // And if the user has NOT paid fully yet.
        
        $currentDate = now();
        $activeRate = $reg->event->rates()
            ->where('start_date', '<=', $currentDate)
            ->where('end_date', '>=', $currentDate)
            ->orderBy('price', 'asc') // Assuming we want the cheapest valid one, or maybe specific logic?
            ->first();

        // Requirement: "Remaining amount based on current active rate if late"
        // If the user has paid 0, and current rate is higher, we should probably update the total_amount to the new rate?
        // Or if they have paid some amount, we update the TOTAL, so remaining increases.
        
        if ($activeRate && $activeRate->id != $reg->rate_id) {
             // Rate has changed.
             // If the new rate price is different (likely higher)
             if ($activeRate->price != $reg->total_amount) {
                 // Update the total amount to the new active rate price
                 // But only if we are in "late" scenario?
                 // The requirement implies we should always look at the ACTIVE rate for the remaining balance.
                 
                 // However, we shouldn't change the history.
                 // Let's just update the registration's rate_id and total_amount if it's not fully paid.
                 if ($reg->status != 'approved' && $reg->remaining_amount > 0) {
                     $reg->rate_id = $activeRate->id;
                     $reg->total_amount = $activeRate->price;
                     $reg->remaining_amount = $reg->total_amount - $reg->paid_amount;
                     $reg->save();
                     
                     session()->flash('warning', trans('lang.price_updated_warning', ['rate' => app()->getLocale() == 'ar' ? $activeRate->name_ar : $activeRate->name_en]));
                     $reg->refresh();
                 }
             }
        }

        // Logic to determine what to pay
        $amountToPay = 0;
        $rate = $reg->rate; // Reload rate in case it changed
        
        if ($reg->payments()->where('status', 'confirmed')->count() == 0 && $reg->payments()->where('status', 'pending')->count() == 0) {
             // First Payment
             // Use stored preference or default logic if not set (for backward compat)
             $shouldPayInstallment = $reg->is_installment;
             
             // If allow_installments is true, we show them the option to pay minimum?
             // Or we just calculate the minimum required.
             
             if ($shouldPayInstallment && $rate->allow_installments) {
                 if ($rate->first_payment_type == 'percent') {
                    $minPayment = ($reg->total_amount * $rate->first_payment_value) / 100;
                } else {
                    $minPayment = $rate->first_payment_value;
                }
                $amountToPay = $minPayment;
             } else {
                 $amountToPay = $reg->total_amount;
             }
        } else {
            // Remaining
            $amountToPay = $reg->remaining_amount;
        }
        
        // If pending payment exists, show it
        $pendingPayment = $reg->payments()->where('status', 'pending')->first();
        
        return view('site.events.payment', compact('reg', 'amountToPay', 'pendingPayment'));
    }

    public function storePayment(Request $request, $id)
    {
        $reg = EventRegistration::findOrFail($id);
        if ($reg->user_id != Auth::id()) abort(403);
        
        $request->validate([
            'proof_image' => 'required|image',
            'amount' => 'required|numeric',
            'wallet_number' => 'required'
        ]);
        
        $path = '';
        if ($request->has('proof_image')) {
            $image = $request->file('proof_image');
            $valid = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array(strtolower($image->getClientOriginalExtension()), $valid)) {
                $name_photo = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                $destinationPath = public_path('/payment_proofs');
                $image->move($destinationPath, $name_photo);
                $path = 'payment_proofs/' . $name_photo;
            }
        }
        
        $reg->payments()->create([
            'amount' => $request->amount,
            'proof_image' => $path,
            'status' => 'pending',
            'wallet_number' => $request->wallet_number
        ]);
        
        return redirect()->route('site.events.my_registrations')->with('success', trans('lang.payment_proof_uploaded'));
    }

    public function myRegistrations()
    {
        $registrations = EventRegistration::where('user_id', Auth::id())
            ->with(['event', 'payments', 'rate'])
            ->latest()
            ->get();
        return view('site.events.my_registrations', compact('registrations'));
    }

    public function requestRefund(Request $request, $id)
    {
        $reg = EventRegistration::with(['event', 'rate', 'payments'])->findOrFail($id);
        if ($reg->user_id != Auth::id()) abort(403);
        if ($reg->status != 'approved') {
            return back()->with('error', 'Registration is not refundable.');
        }

        // Check if already requested
        $existingRequest = \App\Entities\Events\EventRefundRequest::where('event_registration_id', $id)->first();
        if ($existingRequest) {
            return back()->with('info', 'Refund request already submitted.');
        }

        $totalPaid = $reg->payments()->where('status', 'approved')->sum('amount');

        if ($reg->event->refund_eligibilty_period && now()->greaterThan($reg->event->refund_eligibilty_period)) {
            return back()->with('error', 'Refund eligibility period has expired.');
        }

        $refundPercent = $reg->event->refund_percent ?? 30;
        $refundAmount = $reg->rate->price * ($refundPercent / 100);
        $finalRefund = min($totalPaid, $refundAmount);

        if ($finalRefund <= 0) {
            return back()->with('info', 'No refundable amount available.');
        }

        DB::beginTransaction();
        try {
            \App\Entities\Events\EventRefundRequest::create([
                'event_registration_id' => $reg->id,
                'user_id' => $reg->user_id,
                'amount' => $finalRefund,
                'status' => 'pending',
            ]);

            $reg->status = 'refund_requested';
            $reg->save();

            DB::commit();
            return back()->with('success', 'Refund request submitted successfully. Please wait for admin processing.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
