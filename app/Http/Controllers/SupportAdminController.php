<?php

namespace App\Http\Controllers;

use App\Entities\Question;
use App\Entities\SupportDepartment;
use App\Entities\SupportMessageAttachment;
use App\Entities\SupportSubdepartment;
use App\Entities\SupportSetting;
use App\Entities\SupportTicket;
use App\Entities\User;
use App\Entities\Week;
use App\Services\Support\SupportAgentAssistService;
use App\Services\Support\SupportKnowledgeBaseService;
use App\Services\Support\SupportLegacySyncService;
use App\Services\Support\SupportTicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SupportAdminController extends Controller
{
    public function __construct(
        protected SupportTicketService $ticketService,
        protected SupportKnowledgeBaseService $knowledgeBaseService,
        protected SupportAgentAssistService $agentAssistService,
        protected SupportLegacySyncService $legacySyncService
    )
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $this->legacySyncService->importOpenQuestions();
        $stats = [
            'total' => SupportTicket::count(),
            'new' => SupportTicket::where('status', 'new')->count(),
            'open' => SupportTicket::whereIn('status', ['open', 'in_progress'])->count(),
            'waiting_support' => SupportTicket::where('status', 'waiting_for_support')->count(),
            'waiting_customer' => SupportTicket::where('status', 'waiting_for_customer')->count(),
            'escalated' => SupportTicket::where('requires_manual_review', 1)->count(),
            'resolved' => SupportTicket::where('status', 'resolved')->count(),
            'closed' => SupportTicket::where('status', 'closed')->count(),
            'rated' => SupportTicket::whereNotNull('rated_at')->count(),
        ];

        $ratings = DB::table('support_ticket_ratings')->avg('rating');

        return view('system.support.dashboard', compact('stats', 'ratings'));
    }

    public function index(Request $request)
    {
        $this->legacySyncService->importOpenQuestions();
        $query = SupportTicket::query()->with(['customer:id,fullname,ref_id,mobile,email,team_id', 'department', 'subdepartment', 'week', 'assignedAdmin:id,fullname', 'messages' => function ($q) {
            $q->latest()->limit(1);
        }, 'rating']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('department_id')) {
            $query->where('support_department_id', $request->department_id);
        }
        if ($request->filled('subdepartment_id')) {
            $query->where('support_subdepartment_id', $request->subdepartment_id);
        }
        if ($request->filled('week_id')) {
            $query->where('week_id', $request->week_id);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('assigned_admin_id')) {
            $query->where('assigned_admin_id', $request->assigned_admin_id);
        }
        if ($request->filled('customer')) {
            $customer = $request->customer;
            $query->whereHas('customer', function ($q) use ($customer) {
                $q->where('fullname', 'like', "%{$customer}%")
                    ->orWhere('ref_id', 'like', "%{$customer}%")
                    ->orWhere('mobile', 'like', "%{$customer}%")
                    ->orWhere('email', 'like', "%{$customer}%");
            });
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_no', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($user) use ($search) {
                        $user->where('fullname', 'like', "%{$search}%")
                            ->orWhere('ref_id', 'like', "%{$search}%")
                            ->orWhere('mobile', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('messages', function ($message) use ($search) {
                        $message->where('message', 'like', "%{$search}%");
                    });
            });
        }
        if ($request->filled('automation')) {
            if ($request->automation === 'automatic') {
                $query->where('requires_manual_review', 0);
            } elseif ($request->automation === 'manual') {
                $query->where('requires_manual_review', 1);
            }
        }

        $tickets = $query->orderByDesc('updated_at')->paginate(25)->appends($request->query());
        $departments = SupportDepartment::where('is_active', 1)->orderBy('sort_order')->get();
        $weeks = Week::query()->orderByDesc('id')->limit(12)->get();
        $admins = User::query()->where('type', 3)->orderBy('fullname')->get(['id', 'fullname', 'ref_id', 'mobile']);

        return view('system.support.index', compact('tickets', 'departments', 'weeks', 'admins'));
    }

    public function show($ticketId)
    {
        $ticket = SupportTicket::query()
            ->with(['customer.team', 'department', 'subdepartment', 'week', 'messages.attachments', 'assignedAdmin', 'rating', 'logs'])
            ->findOrFail($ticketId);

        $weeks = Week::query()->orderByDesc('id')->limit(12)->get();
        $admins = User::query()->where('type', 3)->orderBy('fullname')->get(['id', 'fullname', 'ref_id', 'mobile']);
        $departments = SupportDepartment::where('is_active', 1)->with('subdepartments')->orderBy('sort_order')->get();
        $assist = $this->agentAssistService->build($ticket);

        return view('system.support.show', compact('ticket', 'weeks', 'admins', 'departments', 'assist'));
    }

    public function reply(Request $request, $ticketId)
    {
        $ticket = SupportTicket::query()->findOrFail($ticketId);
        $data = Validator::make($request->all(), [
            'message' => 'required|string|min:1|max:5000',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:10240',
            'is_internal' => 'nullable|boolean',
        ])->validate();

        $this->ticketService->replyAsAdmin(
            $ticket,
            Auth::user(),
            $data['message'],
            $request->file('attachments', []),
            (bool) ($data['is_internal'] ?? false)
        );

        return back()->with('success', __('lang.data_has_been_saved'));
    }

    public function updateStatus(Request $request, $ticketId)
    {
        $ticket = SupportTicket::query()->findOrFail($ticketId);
        $data = Validator::make($request->all(), [
            'status' => 'required|in:new,open,waiting_for_support,waiting_for_customer,in_progress,escalated,resolved,closed',
            'resolution_note' => 'nullable|string|max:5000',
        ])->validate();

        $this->ticketService->updateStatus($ticket, Auth::user(), $data['status'], $data['resolution_note'] ?? null);

        return back()->with('success', __('lang.data_has_been_saved'));
    }

    public function assign(Request $request, $ticketId)
    {
        $ticket = SupportTicket::query()->findOrFail($ticketId);
        $data = Validator::make($request->all(), [
            'assigned_admin_id' => 'required|exists:users,id',
        ])->validate();

        $admin = User::query()->where('type', 3)->findOrFail($data['assigned_admin_id']);
        $this->ticketService->assignAdmin($ticket, Auth::user(), $admin);

        return back()->with('success', __('lang.data_has_been_saved'));
    }

    public function searchUsers(Request $request)
    {
        $term = trim((string) $request->get('q', ''));

        $users = User::query()
            ->where('type', 0)
            ->where(function ($q) use ($term) {
                $q->where('ref_id', 'like', "%{$term}%")
                    ->orWhere('mobile', 'like', "%{$term}%")
                    ->orWhere('fullname', 'like', "%{$term}%");
            })
            ->limit(20)
            ->get(['id', 'ref_id', 'fullname', 'mobile']);

        return response()->json([
            'results' => $users->map(function ($user) {
                return [
                    'id' => $user->id,
                    'text' => "{$user->fullname} ({$user->ref_id} - {$user->mobile})",
                ];
            }),
        ]);
    }

    public function legacy()
    {
        $messages = Question::query()
            ->with(['User:id,fullname,ref_id,mobile', 'Answerer:id,fullname', 'AssignedTo:id,fullname'])
            ->orderByDesc('updated_at')
            ->paginate(50);

        return view('system.support.legacy', compact('messages'));
    }

    public function settings()
    {
        $setting = SupportSetting::current();
        $departments = SupportDepartment::query()->with('subdepartments')->orderBy('sort_order')->get();

        return view('system.support.settings', compact('setting', 'departments'));
    }

    public function updateSettings(Request $request)
    {
        $data = Validator::make($request->all(), [
            'settings.first_response_sla_minutes' => 'required|integer|min:1|max:10080',
            'settings.resolution_sla_minutes' => 'required|integer|min:1|max:10080',
            'settings.auto_response_enabled' => 'nullable|boolean',
            'settings.legacy_archive_enabled' => 'nullable|boolean',
            'settings.default_priority' => 'required|in:low,normal,high,urgent',
            'departments.*.name_ar' => 'nullable|string|max:191',
            'departments.*.name_en' => 'nullable|string|max:191',
            'departments.*.sort_order' => 'nullable|integer',
            'departments.*.is_active' => 'nullable|boolean',
            'departments.*.requires_week' => 'nullable|boolean',
            'departments.*.automatic_response_enabled' => 'nullable|boolean',
            'subdepartments.*.name_ar' => 'nullable|string|max:191',
            'subdepartments.*.name_en' => 'nullable|string|max:191',
            'subdepartments.*.sort_order' => 'nullable|integer',
            'subdepartments.*.is_active' => 'nullable|boolean',
            'subdepartments.*.requires_week' => 'nullable|boolean',
            'subdepartments.*.automatic_response_enabled' => 'nullable|boolean',
        ])->validate();

        $setting = SupportSetting::current();
        $setting->fill([
            'first_response_sla_minutes' => $data['settings']['first_response_sla_minutes'],
            'resolution_sla_minutes' => $data['settings']['resolution_sla_minutes'],
            'auto_response_enabled' => !empty($data['settings']['auto_response_enabled']),
            'legacy_archive_enabled' => !empty($data['settings']['legacy_archive_enabled']),
            'default_priority' => $data['settings']['default_priority'],
        ])->save();

        foreach ($request->input('departments', []) as $id => $row) {
            SupportDepartment::query()->where('id', $id)->update([
                'name_ar' => $row['name_ar'] ?? null,
                'name_en' => $row['name_en'] ?? null,
                'sort_order' => (int) ($row['sort_order'] ?? 0),
                'is_active' => !empty($row['is_active']) ? 1 : 0,
                'requires_week' => !empty($row['requires_week']) ? 1 : 0,
                'automatic_response_enabled' => !empty($row['automatic_response_enabled']) ? 1 : 0,
                'updated_at' => now(),
            ]);
        }

        foreach ($request->input('subdepartments', []) as $id => $row) {
            SupportSubdepartment::query()->where('id', $id)->update([
                'name_ar' => $row['name_ar'] ?? null,
                'name_en' => $row['name_en'] ?? null,
                'sort_order' => (int) ($row['sort_order'] ?? 0),
                'is_active' => !empty($row['is_active']) ? 1 : 0,
                'requires_week' => !empty($row['requires_week']) ? 1 : 0,
                'automatic_response_enabled' => !empty($row['automatic_response_enabled']) ? 1 : 0,
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', __('lang.data_has_been_saved'));
    }

    public function rebuildKnowledgeBase()
    {
        $count = $this->knowledgeBaseService->refreshKnowledgeBase();

        return back()->with('success', "Knowledge base refreshed: {$count} playbooks");
    }

    public function attachment($attachmentId)
    {
        $attachment = SupportMessageAttachment::query()
            ->with('message.ticket')
            ->findOrFail($attachmentId);

        abort_unless($attachment->message && $attachment->message->ticket, 404);

        $path = storage_path('app/' . $attachment->path);
        abort_unless(file_exists($path), 404);

        return response()->file($path);
    }
}
