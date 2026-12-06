@php
    $chatViewer = $viewer ?? 'renter';
@endphp

@foreach($booking->messages as $message)
    @php
        $isMine = $message->sender_type === $chatViewer;
        $label = $message->isFromRenter()
            ? $message->sender_name . ' • #' . $booking->booking_reference
            : $message->sender_name . ' (Host)';
    @endphp
    <div class="pdc-msg {{ $isMine ? 'pdc-mine' : 'pdc-them' }}">
        <div class="pdc-bubble">
            <span class="pdc-text">{{ $message->body }}</span>
            <div class="pdc-meta">{{ $label }} &middot; {{ $message->created_at?->format('M d, h:i A') }}</div>
        </div>
    </div>
@endforeach

@if($booking->messages->isEmpty())
    <div class="pdc-empty">
        No messages yet. {{ $chatViewer === 'renter' ? 'Say hello to your host' : 'Send your guest a welcome note' }} to start the conversation.
    </div>
@endif
