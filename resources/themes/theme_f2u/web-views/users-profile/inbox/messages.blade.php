@if (isset($chattingMessages))
    @foreach ($chattingMessages as $key => $message)
        @if ($message->sent_by_seller || $message->sent_by_admin || $message->sent_by_delivery_man)
            {{-- @TODO: not sure of the usertype this was from the old code
            usertype does not follow the user type of logged in user
            currentUserType is the type of logged in user --}}
            <x-incoming-message :message="$message" :messenger="$lastChatUser" currentUserType="customer" :userType="$userType" />
        @else
            <x-outgoing-message :message="$message" currentUserType="customer" />
        @endif
    @endForeach
    <div id="down"></div>
@endif
