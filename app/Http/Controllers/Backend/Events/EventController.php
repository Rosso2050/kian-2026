<?php

namespace App\Http\Controllers\Backend\Events;

use App\Http\Controllers\Controller;
use App\Entities\Events\Event;
use App\Entities\Events\EventRate;
use App\Entities\Events\EventField;
use App\Entities\Events\EventRegistration;
use App\Entities\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('registrations')->orderBy('start_date', 'desc')->get();
        return view('system.events.index', compact('events'));
    }

    public function create()
    {
        return view('system.events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_en' => 'required',
            'name_ar' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'refund_percent' => 'nullable|numeric|min:0|max:100',
            'refund_eligibilty_period' => 'nullable|date|before_or_equal:start_date',
        ]);

        DB::beginTransaction();
        try {
            $data = $request->only([
                'name_en', 'name_ar', 'description_en', 'description_ar',
                'location_en', 'location_ar',
                'start_date', 'end_date',
                'purchase_type', 'require_approval', 'has_tshirt',
                'active_agencies_only', 'phone_wallet_number', 'refund_percent', 'refund_eligibilty_period'
            ]);

            $data['require_approval'] = $request->has('require_approval');
            $data['has_tshirt'] = $request->has('has_tshirt');
            $data['active_agencies_only'] = $request->has('active_agencies_only');
            // Normalize refund fields
            $data['refund_percent'] = $request->has('refund_percent') ? intval($request->refund_percent) : 30;
            $data['refund_eligibilty_period'] = $request->refund_eligibilty_period ? $request->refund_eligibilty_period : null;

            $event = Event::create($data);

            if ($request->tshirt_sizes && $event->has_tshirt) {
                if (is_array($request->tshirt_sizes)) {
                    $event->tshirt_sizes = $request->tshirt_sizes;
                } else {
                    $event->tshirt_sizes = array_map('trim', explode(',', $request->tshirt_sizes));
                }
                $event->save();
            }

            // Save Rates
            if ($request->has('rates')) {
                foreach ($request->rates as $rateData) {
                    $rateData['allow_installments'] = isset($rateData['allow_installments']);
                    if (!$rateData['allow_installments']) {
                        $rateData['first_payment_type'] = null;
                        $rateData['first_payment_value'] = null;
                        $rateData['remaining_deadline'] = null;
                    }
                    $event->rates()->create($rateData);
                }
            }

            // Save Fields
            if ($request->has('fields')) {
                foreach ($request->fields as $fieldData) {
                    $fieldData['is_required'] = isset($fieldData['is_required']);
                    // Parse options if provided as string
                    if (isset($fieldData['options']) && is_string($fieldData['options'])) {
                        $decoded = json_decode($fieldData['options'], true);
                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                            $fieldData['options'] = $decoded;
                        } else {
                            $fieldData['options'] = array_map('trim', explode(',', $fieldData['options']));
                        }
                    }
                    $event->fields()->create($fieldData);
                }
            }

            DB::commit();
            return redirect()->route('admin.events.index')->with('success', __('lang.event_created'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $event = Event::with(['rates', 'fields'])->findOrFail($id);
        return view('system.events.edit', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name_en' => 'required',
            'name_ar' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'refund_percent' => 'nullable|numeric|min:0|max:100',
            'refund_eligibilty_period' => 'nullable|date|before_or_equal:start_date',
        ]);

        $event = Event::findOrFail($id);

        DB::beginTransaction();
        try {
            $data = $request->only([
                'name_en', 'name_ar', 'description_en', 'description_ar',
                'location_en', 'location_ar',
                'start_date', 'end_date',
                'purchase_type', 'require_approval', 'has_tshirt',
                'active_agencies_only', 'phone_wallet_number', 'refund_percent', 'refund_eligibilty_period'
            ]);

            $data['require_approval'] = $request->has('require_approval');
            $data['has_tshirt'] = $request->has('has_tshirt');
            $data['active_agencies_only'] = $request->has('active_agencies_only');
            // Normalize refund fields
            $data['refund_percent'] = $request->has('refund_percent') ? intval($request->refund_percent) : ($event->refund_percent ?? 30);
            $data['refund_eligibilty_period'] = $request->refund_eligibilty_period ? $request->refund_eligibilty_period : null;

            $event->update($data);

            if ($request->tshirt_sizes && $event->has_tshirt) {
                if (is_array($request->tshirt_sizes)) {
                    $event->tshirt_sizes = $request->tshirt_sizes;
                } else {
                    $event->tshirt_sizes = array_map('trim', explode(',', $request->tshirt_sizes));
                }
                $event->save();
            }

            // Handle Rates
            $keepRateIds = [];
            if ($request->has('rates')) {
                foreach ($request->rates as $rateData) {
                    $rateData['allow_installments'] = isset($rateData['allow_installments']);

                    if (!$rateData['allow_installments']) {
                        $rateData['first_payment_type'] = null;
                        $rateData['first_payment_value'] = null;
                        $rateData['remaining_deadline'] = null;
                    }

                    if (isset($rateData['id'])) {
                        $rate = $event->rates()->find($rateData['id']);
                        if ($rate) {
                            $rate->update($rateData);
                            $keepRateIds[] = $rate->id;
                        }
                    } else {
                        $newRate = $event->rates()->create($rateData);
                        $keepRateIds[] = $newRate->id;
                    }
                }
            }
            // Delete removed rates
            $event->rates()->whereNotIn('id', $keepRateIds)->delete();

            // Handle Fields
            $keepFieldIds = [];
            if ($request->has('fields')) {
                foreach ($request->fields as $fieldData) {
                    $fieldData['is_required'] = isset($fieldData['is_required']);
                    if (isset($fieldData['options']) && is_string($fieldData['options'])) {
                        $decoded = json_decode($fieldData['options'], true);
                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                            $fieldData['options'] = $decoded;
                        } else {
                            $fieldData['options'] = array_map('trim', explode(',', $fieldData['options']));
                        }
                    }

                    if (isset($fieldData['id'])) {
                        $field = $event->fields()->find($fieldData['id']);
                        if ($field) {
                            $field->update($fieldData);
                            $keepFieldIds[] = $field->id;
                        }
                    } else {
                        $newField = $event->fields()->create($fieldData);
                        $keepFieldIds[] = $newField->id;
                    }
                }
            }
            // Delete removed fields
            $event->fields()->whereNotIn('id', $keepFieldIds)->delete();

            DB::commit();
            return redirect()->route('admin.events.index')->with('success', __('lang.event_updated'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function registrations(Request $request)
    {
        $query = EventRegistration::with(['user', 'event', 'rate']);

        if ($request->has('event_id') && $request->event_id) {
            $query->where('event_id', $request->event_id);
        }
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $registrations = $query->latest()->paginate(20);
        $events = Event::all();

        return view('system.events.registrations', compact('registrations', 'events'));
    }

    public function allPayments(Request $request)
    {
        $query = \App\Entities\Events\EventPayment::with(['registration.user', 'registration.event']);

        if ($request->has('event_id') && $request->event_id) {
            $query->whereHas('registration', function ($q) use ($request) {
                $q->where('event_id', $request->event_id);
            });
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $payments = $query->latest()->paginate(20);
        $events = Event::all();

        return view('system.events.all_payments', compact('payments', 'events'));
    }

    public function approveRegistration($id)
    {
        $reg = EventRegistration::findOrFail($id);
        $reg->status = 'approved';
        $reg->save();

        return back()->with('success', 'Registration approved successfully');
    }

    public function rejectRegistration($id)
    {
        $reg = EventRegistration::with(['rate', 'user', 'payments'])->findOrFail($id);

        DB::beginTransaction();
        try {
            $reg->status = 'rejected';
            $reg->save();

            // Refund Logic: use event->refund_percent and refund_eligibilty_period
            $totalPaid = $reg->payments()->where('status', 'approved')->sum('amount');
            $refundPercent = $reg->event->refund_percent ?? 30;
            $refundAmount = $reg->rate->price * ($refundPercent / 100);

            $finalRefund = 0;
            $refundMsg = '';

            // Check eligibility period
            if ($reg->event->refund_eligibilty_period && now()->greaterThan($reg->event->refund_eligibilty_period)) {
                $refundMsg = ' Refund eligibility period has expired.';
            } else {
                if ($totalPaid > 0) {
                    $finalRefund = min($totalPaid, $refundAmount);
                }

                if ($finalRefund > 0) {
                    // Create Transaction (Deposit to Wallet)
                    $transId = generateRandomString(10);

                    Transaction::create([
                        'transId' => $transId,
                        'fromId' => 0, // System
                        'toId' => $reg->user_id,
                        'type' => 25, // Deposit
                        'cashAmount' => $finalRefund,
                        'BvAmount' => 0,
                        'affecting' => $reg->id, // Tracking the registration ID
                        'category_id' => 1,
                        'hide' => 0,
                        'notes' => 'Refund for event rejection: ' . $reg->event->name_en
                    ]);
                }
            }

            DB::commit();
            $msg = 'Registration rejected.' . ($refundMsg ?? '');
            if ($finalRefund > 0) {
                $msg .= ' Refund of ' . $finalRefund . ' processed to wallet.';
            }
            return back()->with('success', $msg);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function registrationPayments($id)
    {
        $registration = EventRegistration::with(['user', 'event', 'rate', 'payments'])->findOrFail($id);
        return view('system.events.payments', compact('registration'));
    }

    public function approvePayment($id)
    {
        $payment = \App\Entities\Events\EventPayment::with('registration')->findOrFail($id);
        if ($payment->status == 'approved') return back();

        DB::beginTransaction();
        try {
            $payment->status = 'approved';
            $payment->save();

            $reg = $payment->registration;
            $reg->paid_amount += $payment->amount;
            $reg->remaining_amount = max(0, $reg->total_amount - $reg->paid_amount);

            // If fully paid
            if ($reg->remaining_amount <= 0.5) {
                $reg->remaining_amount = 0;
                $reg->status = 'approved';
            }
            $reg->save();

            DB::commit();
            return back()->with('success', __('lang.payment_approved_success'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function rejectPayment($id)
    {
        $payment = \App\Entities\Events\EventPayment::findOrFail($id);
        if ($payment->status == 'approved') return back()->with('error', __('lang.cannot_reject_approved'));

        $payment->status = 'rejected';
        $payment->save();
        return back()->with('success', __('lang.payment_rejected_success'));
    }

    public function tshirtReport(Request $request)
    {
        $events = Event::where('has_tshirt', 1)->get();
        $report = [];

        if ($request->has('event_id') && $request->event_id) {
            $report = EventRegistration::where('event_id', $request->event_id)
                ->select('tshirt_size', DB::raw('count(*) as count'))
                ->whereNotNull('tshirt_size')
                ->groupBy('tshirt_size')
                ->get();
        }

        return view('system.events.reports.tshirts', compact('events', 'report'));
    }

    public function latePaymentsReport(Request $request)
    {
        $events = Event::all();
        $latePayments = [];

        if ($request->has('event_id') && $request->event_id) {
            // Find registrations where remaining > 0 AND rate deadline < now
            $latePayments = EventRegistration::where('event_id', $request->event_id)
                ->where('remaining_amount', '>', 0)
                ->whereHas('rate', function ($q) {
                    $q->whereNotNull('remaining_deadline')
                        ->where('remaining_deadline', '<', now());
                })
                ->with(['user', 'rate'])
                ->get();
        }

        return view('system.events.reports.late_payments', compact('events', 'latePayments'));
    }
}
