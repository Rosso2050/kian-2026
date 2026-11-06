<?php

namespace App\Http\Controllers;

use App\Entities\Question;
use App\Entities\SupportDepartment;
use App\Entities\SupportMessageAttachment;
use App\Entities\SupportSubdepartment;
use App\Entities\SupportTicket;
use App\Entities\User;
use App\Entities\Week;
use App\Services\Support\SupportIntentService;
use App\Services\Support\SupportKnowledgeBaseService;
use App\Services\Support\SupportLegacySyncService;
use App\Services\Support\SupportTicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SupportController extends Controller
{
    public function __construct(
        protected SupportTicketService $ticketService,
        protected SupportIntentService $intentService,
        protected SupportKnowledgeBaseService $knowledgeBaseService,
        protected SupportLegacySyncService $legacySyncService
    )
    {
        $this->middleware('auth')->except(['landing']);
    }

    public function landing()
    {
        if (Auth::check()) {
            return $this->index();
        }

        $departments = SupportDepartment::query()
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->get();

        return view('site.support.guest', compact('departments'));
    }

    public function index()
    {
        $user = Auth::user();
        $this->legacySyncService->importOpenQuestions((int) $user->id);

        $tickets = SupportTicket::query()
            ->where('user_id', $user->id)
            ->with(['department', 'subdepartment', 'week', 'messages' => function ($query) {
                $query->latest()->limit(1);
            }, 'rating'])
            ->orderByDesc('updated_at')
            ->paginate(12);

        $counts = [
            'open' => SupportTicket::query()->where('user_id', $user->id)->whereIn('status', ['new', 'open', 'in_progress'])->count(),
            'waiting_support' => SupportTicket::query()->where('user_id', $user->id)->where('status', 'waiting_for_support')->count(),
            'waiting_customer' => SupportTicket::query()->where('user_id', $user->id)->where('status', 'waiting_for_customer')->count(),
            'resolved' => SupportTicket::query()->where('user_id', $user->id)->where('status', 'resolved')->count(),
            'closed' => SupportTicket::query()->where('user_id', $user->id)->where('status', 'closed')->count(),
        ];

        $legacyQuestions = Question::query()
            ->where('user_id', $user->id)
            ->when(\Illuminate\Support\Facades\Schema::hasColumn('questions', 'solved'), function ($q) {
                $q->where('solved', 1);
            })
            ->orderByDesc('updated_at')
            ->paginate(10, ['*'], 'legacy_page');

        return view('site.support.index', [
            'tickets' => $tickets,
            'counts' => $counts,
            'legacyQuestions' => $legacyQuestions,
        ]);
    }

    public function create(Request $request)
    {
        $departments = SupportDepartment::query()
            ->where('is_active', 1)
            ->with(['subdepartments' => function ($query) {
                $query->where('is_active', 1)->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();

        $weeks = Week::query()->orderByDesc('id')->limit(12)->get();

        return view('site.support.create', compact('departments', 'weeks'));
    }

    public function subdepartments($departmentId)
    {
        $items = SupportSubdepartment::query()
            ->where('support_department_id', $departmentId)
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->displayName(),
                    'requires_week' => (bool) $item->requires_week,
                ];
            });

        return response()->json($items);
    }

    public function suggest(Request $request)
    {
        $data = Validator::make($request->all(), [
            'text' => 'required|string|max:2000',
        ])->validate();

        return response()->json([
            'suggestions' => $this->knowledgeBaseService->getSuggestedOptions($data['text'], 6),
        ]);
    }

    public function store(Request $request)
    {
        $department = SupportDepartment::query()->where('is_active', 1)->findOrFail($request->support_department_id);
        $subdepartment = null;

        if ($request->filled('support_subdepartment_id')) {
            $subdepartment = SupportSubdepartment::query()
                ->where('support_department_id', $department->id)
                ->where('is_active', 1)
                ->findOrFail($request->support_subdepartment_id);
        }

        $rules = [
            'support_department_id' => 'required|exists:support_departments,id',
            'support_subdepartment_id' => 'nullable|exists:support_subdepartments,id',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:5|max:5000',
            'week_id' => 'nullable|exists:weeks,id',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:10240',
        ];

        if ($this->intentService->needsWeek($department, $subdepartment)) {
            $rules['week_id'] = 'required|exists:weeks,id';
        }

        $data = Validator::make($request->all(), $rules)->validate();

        $ticket = $this->ticketService->createTicket(Auth::user(), array_merge($data, [
            'department' => $department,
            'subdepartment' => $subdepartment,
        ]), $request->file('attachments', []));

        return redirect()->route('site.support.show', $ticket->id)->with('success', __('lang.data_has_been_saved'));
    }

    public function show($ticketId)
    {
        $ticket = SupportTicket::query()
            ->where('user_id', Auth::id())
            ->with(['customer', 'department', 'subdepartment', 'week', 'messages.attachments', 'rating'])
            ->findOrFail($ticketId);

        $weeks = Week::query()->orderByDesc('id')->limit(12)->get();

        return view('site.support.show', compact('ticket', 'weeks'));
    }

    public function reply(Request $request, $ticketId)
    {
        $ticket = SupportTicket::query()->where('user_id', Auth::id())->findOrFail($ticketId);

        $data = Validator::make($request->all(), [
            'message' => 'required|string|min:2|max:5000',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:10240',
        ])->validate();

        $this->ticketService->replyAsCustomer($ticket, Auth::user(), $data['message'], $request->file('attachments', []));

        return back()->with('success', __('lang.data_has_been_saved'));
    }

    public function close($ticketId)
    {
        $ticket = SupportTicket::query()->where('user_id', Auth::id())->findOrFail($ticketId);
        $this->ticketService->updateStatus($ticket, Auth::user(), 'closed');

        return back()->with('success', __('lang.data_has_been_saved'));
    }

    public function rate(Request $request, $ticketId)
    {
        $ticket = SupportTicket::query()
            ->where('user_id', Auth::id())
            ->with('rating')
            ->findOrFail($ticketId);

        if ($ticket->rating) {
            return back();
        }

        $data = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ])->validate();

        $this->ticketService->rateTicket($ticket, Auth::user(), $data['rating'], $data['comment'] ?? null);

        return back()->with('success', __('lang.data_has_been_saved'));
    }

    public function legacy()
    {
        $user = Auth::user();
        $questions = Question::query()
            ->where('user_id', $user->id)
            ->orderByDesc('updated_at')
            ->paginate(20);

        return view('site.support.legacy', compact('questions'));
    }

    public function attachment($attachmentId)
    {
        $attachment = SupportMessageAttachment::query()
            ->with('message.ticket')
            ->findOrFail($attachmentId);

        $ticket = $attachment->message->ticket;
        if ((int) $ticket->user_id !== (int) Auth::id()) {
            abort(403);
        }

        $path = storage_path('app/' . $attachment->path);
        abort_unless(file_exists($path), 404);

        return response()->file($path);
    }
}
