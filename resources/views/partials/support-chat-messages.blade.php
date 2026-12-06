@php $messages = $conversation->messages; @endphp
@forelse($messages as $message)
    @php $isMine = $message->sender_type === $viewer; @endphp
    <div class="spt-msg {{ $isMine ? 'spt-mine' : 'spt-them' }}">
        <div class="spt-bubble">
            @if($message->body)
                <span class="spt-text">{{ $message->body }}</span>
            @endif
            @if($message->attachment_name)
                <div class="spt-attach">
                    @if($viewer === 'admin' && $message->attachment_path)
                        <a href="{{ route('superadmin.support.attachment', $message) }}" target="_blank" rel="noopener">
                            <i class="fa-solid fa-paperclip"></i> {{ $message->attachment_name }}
                        </a>
                    @else
                        <span><i class="fa-solid fa-paperclip"></i> {{ $message->attachment_name }}</span>
                    @endif
                </div>
            @endif
            <div class="spt-meta">
                {{ $message->sender_name }} &middot; {{ $message->created_at?->format('M d, h:i A') }}
            </div>
        </div>
    </div>
@empty
    <div class="spt-empty">No messages yet. Start the conversation.</div>
@endforelse
