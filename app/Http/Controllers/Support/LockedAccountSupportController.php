<?php

namespace App\Http\Controllers\Support;

use App\Http\Controllers\Controller;
use App\Models\SupportConversation;
use App\Models\SupportMessage;
use App\Models\User;
use App\Services\SupportChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LockedAccountSupportController extends Controller
{
    public function __construct(
        protected SupportChatService $supportChat
    ) {}

    public function showForm(): View
    {
        return view('support.locked-form');
    }

    public function start(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'message' => ['required', 'string', 'max:2000'],
            'proof' => ['nullable', 'file', 'mimes:pdf,jpeg,png,jpg,webp', 'max:10240'],
        ]);

        $manager = User::where('email', $validated['email'])
            ->where('role', 'manager')
            ->first();

        if (! $manager) {
            return back()->withInput()->withErrors([
                'email' => 'No host manager account matches this email address.',
            ]);
        }

        if (! $manager->isLocked()) {
            return back()->withInput()->withErrors([
                'email' => 'This account is not locked. Please sign in normally.',
            ]);
        }

        $conversation = $this->supportChat->startLockedConversation($manager);

        $this->supportChat->addMessage(
            $conversation,
            SupportMessage::SENDER_MANAGER,
            null,
            $conversation->alias,
            "Locked account: {$manager->email}\n\n{$validated['message']}",
            $request->file('proof')
        );

        $request->session()->push('locked_support_tokens', $conversation->access_token);

        return redirect()->route('locked.support.chat', $conversation->access_token)
            ->with('success', "Message sent to the superadmin. You are chatting as {$conversation->alias}.");
    }

    public function chat(Request $request, SupportConversation $conversation): View
    {
        $this->ensureLocked($conversation);
        $this->supportChat->markRead($conversation, SupportMessage::SENDER_MANAGER);
        $conversation->load('user');

        return view('support.locked-chat', compact('conversation'));
    }

    public function poll(Request $request, SupportConversation $conversation): JsonResponse
    {
        $this->ensureLocked($conversation);
        $this->supportChat->markRead($conversation, SupportMessage::SENDER_MANAGER);

        return response()->json([
            'messages' => $this->supportChat->payload($conversation, SupportMessage::SENDER_MANAGER),
        ]);
    }

    public function store(Request $request, SupportConversation $conversation): JsonResponse|RedirectResponse
    {
        $this->ensureLocked($conversation);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpeg,png,jpg,webp', 'max:10240'],
        ]);

        $this->supportChat->addMessage(
            $conversation,
            SupportMessage::SENDER_MANAGER,
            null,
            $conversation->alias,
            $validated['body'],
            $request->file('attachment')
        );

        if ($request->expectsJson()) {
            return response()->json([
                'messages' => $this->supportChat->payload($conversation, SupportMessage::SENDER_MANAGER),
            ]);
        }

        return back()->with('success', 'Message sent.');
    }

    private function ensureLocked(SupportConversation $conversation): void
    {
        if (! $conversation->is_locked) {
            abort(404);
        }
    }
}
