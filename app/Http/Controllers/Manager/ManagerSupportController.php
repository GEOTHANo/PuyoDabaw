<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\SupportMessage;
use App\Services\SupportChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagerSupportController extends Controller
{
    public function __construct(
        protected SupportChatService $supportChat
    ) {}

    public function index(Request $request): View
    {
        $conversation = $this->supportChat->conversationForManager($request->user());
        $this->supportChat->markRead($conversation, SupportMessage::SENDER_MANAGER);
        $conversation->load('messages');

        return view('manager.support.index', compact('conversation'));
    }

    public function poll(Request $request): JsonResponse
    {
        $conversation = $this->supportChat->conversationForManager($request->user());
        $this->supportChat->markRead($conversation, SupportMessage::SENDER_MANAGER);

        return response()->json([
            'messages' => $this->supportChat->payload($conversation, SupportMessage::SENDER_MANAGER),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpeg,png,jpg,webp', 'max:10240'],
        ]);

        $conversation = $this->supportChat->conversationForManager($request->user());

        $this->supportChat->addMessage(
            $conversation,
            SupportMessage::SENDER_MANAGER,
            $request->user()->id,
            $request->user()->name,
            $validated['body'],
            $request->file('attachment')
        );

        return response()->json([
            'messages' => $this->supportChat->payload($conversation, SupportMessage::SENDER_MANAGER),
        ]);
    }
}
