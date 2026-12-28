@foreach ($chattingMessages as $key => $message)
    @if (
        ($message->sent_by_customer && !$message->sent_by_seller) ||
            ($message->sent_by_delivery_man && !$message->sent_by_seller))
        <x-incoming-message :message="$message" :messenger="$lastChatUser" currentUserType="vendor" />
    @else
        <x-outgoing-message :message="$message" currentUserType="vendor" />
    @endif
@endForeach
