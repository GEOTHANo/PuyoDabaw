<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\SupportConversation;
use App\Models\SupportMessage;
use App\Services\SupportChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SuperadminSupportController extends Controller
{
    public function __construct(
        protected SupportChatService $supportChat
    ) {}

    public function index(Request $request): View
    {
        $query = SupportConversation::query()
            ->with('user')
            ->withCount([
                'messages as unread_count' => fn ($q) => $q->where('sender_type', SupportMessage::SENDER_MANAGER)->whereNull('read_at'),
            ]);

        if ($request->filled('type') && in_array($request->string('type'), ['locked', 'manager'], true)) {
            $query->where('is_locked', $request->string('type') === 'locked');
        }

        if ($request->filled('status') && in_array($request->string('status'), ['open', 'closed'], true)) {
            $query->where('status', $request->string('status'));
        }

        $conversations = $query
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('superadmin.support.index', compact('conversations'));
    }

    public function show(SupportConversation $conversation): View
    {
        $this->supportChat->markRead($conversation, SupportMessage::SENDER_ADMIN);
        $conversation->load(['user', 'messages']);

        return view('superadmin.support.show', compact('conversation'));
    }

    public function poll(Request $request, SupportConversation $conversation): JsonResponse
    {
        $this->supportChat->markRead($conversation, SupportMessage::SENDER_ADMIN);

        return response()->json([
            'messages' => $this->supportChat->payload($conversation, SupportMessage::SENDER_ADMIN),
        ]);
    }

    public function store(Request $request, SupportConversation $conversation): JsonResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpeg,png,jpg,webp', 'max:10240'],
        ]);

        $this->supportChat->addMessage(
            $conversation,
            SupportMessage::SENDER_ADMIN,
            $request->user()->id,
            $request->user()->name,
            $validated['body'],
            $request->file('attachment')
        );

        return response()->json([
            'messages' => $this->supportChat->payload($conversation, SupportMessage::SENDER_ADMIN),
        ]);
    }

    public function close(SupportConversation $conversation): RedirectResponse
    {
        $conversation->forceFill(['status' => SupportConversation::STATUS_CLOSED])->save();

        return back()->with('status', 'Conversation closed.');
    }

    public function downloadAttachment(SupportMessage $message): StreamedResponse|RedirectResponse
    {
        if (! $message->attachment_path || ! Storage::disk('local')->exists($message->attachment_path)) {
            return back()->with('error', 'That attachment is no longer available.');
        }

        return Storage::disk('local')->download(
            $message->attachment_path,
            $message->attachment_name ?: 'attachment'
        );
    }
}
