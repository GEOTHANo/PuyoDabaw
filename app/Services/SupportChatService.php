<?php

namespace App\Services;

use App\Models\SupportConversation;
use App\Models\SupportMessage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class SupportChatService
{
    /**
     * The single ongoing support conversation for an authenticated manager.
     */
    public function conversationForManager(User $manager): SupportConversation
    {
        return SupportConversation::firstOrCreate(
            ['user_id' => $manager->id, 'is_locked' => false],
            [
                'alias' => $this->generateUniqueAlias('SUPPORT_'),
                'access_token' => SupportConversation::generateAccessToken(),
                'status' => SupportConversation::STATUS_OPEN,
            ]
        );
    }

    /**
     * Start (or resume) an anonymous, token-based chat for a locked manager.
     */
    public function startLockedConversation(User $manager): SupportConversation
    {
        $conversation = SupportConversation::where('user_id', $manager->id)
            ->where('is_locked', true)
            ->where('status', SupportConversation::STATUS_OPEN)
            ->latest('id')
            ->first();

        if ($conversation) {
            return $conversation;
        }

        return SupportConversation::create([
            'user_id' => $manager->id,
            'locked_account_email' => $manager->email,
            'alias' => $this->generateUniqueAlias(),
            'access_token' => SupportConversation::generateAccessToken(),
            'is_locked' => true,
            'status' => SupportConversation::STATUS_OPEN,
        ]);
    }

    public function addMessage(
        SupportConversation $conversation,
        string $senderType,
        ?int $senderUserId,
        string $senderName,
        string $body,
        ?UploadedFile $attachment = null
    ): SupportMessage {
        $path = null;
        $originalName = null;

        if ($attachment) {
            $path = $attachment->store('support-attachments', 'local');
            $originalName = $attachment->getClientOriginalName();
        }

        $message = $conversation->messages()->create([
            'sender_type' => $senderType,
            'sender_user_id' => $senderUserId,
            'sender_name' => $senderName,
            'body' => $body,
            'attachment_path' => $path,
            'attachment_name' => $originalName,
        ]);

        $conversation->forceFill([
            'last_message_at' => $message->created_at,
            'status' => SupportConversation::STATUS_OPEN,
        ])->save();

        return $message;
    }

    /**
     * Mark the counterpart's messages as read for the active viewer.
     */
    public function markRead(SupportConversation $conversation, string $viewerType): void
    {
        $conversation->messages()->unreadFor($viewerType)->update(['read_at' => now()]);
    }

    /**
     * Serialize a conversation for the polling widget.
     *
     * @return array<int, array<string, mixed>>
     */
    public function payload(SupportConversation $conversation, string $viewerType): array
    {
        $viewerIsAdmin = $viewerType === SupportMessage::SENDER_ADMIN;

        return $conversation->messages()->get()->map(function (SupportMessage $message) use ($viewerType, $viewerIsAdmin) {
            $isMine = $message->sender_type === $viewerType;

            return [
                'id' => $message->id,
                'sender_type' => $message->sender_type,
                'sender_name' => $message->sender_name,
                'body' => $message->body,
                'is_mine' => $isMine,
                'time' => $message->created_at?->format('M d, h:i A'),
                'attachment_name' => $message->attachment_name,
                'attachment_url' => ($viewerIsAdmin && $message->attachment_path)
                    ? route('superadmin.support.attachment', $message)
                    : null,
            ];
        })->all();
    }

    /**
     * Generate a random alias that never exposes the locked account's real name.
     */
    public function generateUniqueAlias(string $prefix = 'LOCKED_'): string
    {
        do {
            $alias = $prefix.strtoupper(Str::random(6));
        } while (SupportConversation::where('alias', $alias)->exists());

        return $alias;
    }
}
