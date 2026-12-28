@if (isset($post_react) && $post_react == true)
    <div class="post-react d-flex align-items-center">
        @php
            $user_reacts = is_array($user_reacts) ? $user_reacts : [];
            $unique_values = array_unique($user_reacts);
        @endphp

        @foreach ($unique_values as $user_react)
            @if ($user_react == 'like')
                <img class="w-17 ml-1" src="{{ asset('images/like.png') }}" alt="">
            @endif
            @if ($user_react == 'love')
                <img class="w-17 ml-1" src="{{ asset('images/love.png') }}" alt="">
            @endif
            @if ($user_react == 'sad')
                <img class="w-17 ml-1" src="{{ asset('images/sad.png') }}" alt="">
            @endif
            @if ($user_react == 'angry')
                <img class="w-17 ml-1" src="{{ asset('images/angry.png') }}" alt="">
            @endif
            @if ($user_react == 'haha')
                <img class="w-17 ml-1" src="{{ asset('images/haha.png') }}" alt="">
            @endif
        @endforeach

        <span class="react-count">{{ count($user_reacts) > 0 ? count($user_reacts) : '0 Like' }}</span>
    </div>
@endif
@if (isset($ajax_call) && $ajax_call)
    <!--hr tag will be split by js to show different sections-->
    <hr>
@endif
@if (isset($my_react) && $my_react == true)
    @php
        $user_reacts = is_array($user_reacts) ? $user_reacts : [];
        $user_key = auth('customer')->check()
            ? 'user_' . auth('customer')->id()
            : (auth('seller')->check()
                ? 'seller_' . auth('seller')->id()
                : null);
    @endphp
    @if ($user_key && array_key_exists($user_key, $user_reacts))
        @if ($user_reacts[$user_key] == 'like')
            <div class="like-color">
                {{-- <img class="w-17px mt--6px" src="{{asset('storage/images/liked.svg')}}" alt=""> --}}
                <svg width="20" height="22" viewBox="0 0 22 22" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <path
                          d="M6.30176 16.8208L9.52422 19.0208C9.94003 19.3874 10.8756 19.5708 11.4993 19.5708H15.4494C16.6968 19.5708 18.0482 18.7458 18.36 17.6458L20.8548 10.9541C21.3746 9.67076 20.439 8.57076 18.8798 8.57076H14.7217C14.098 8.57076 13.5783 8.11243 13.6822 7.47076L14.202 4.53743C14.4099 3.71243 13.7862 2.79576 12.8506 2.52076C12.019 2.24576 10.9795 2.61243 10.5637 3.16243L6.30176 8.7541"
                          fill="#5431EF" />
                    <path
                          d="M1 17.1838V7.81618C1 6.47794 1.48 6 2.6 6H3.4C4.52 6 5 6.47794 5 7.81618V17.1838C5 18.5221 4.52 19 3.4 19H2.6C1.48 19 1 18.5221 1 17.1838Z"
                          fill="#5431EF" />
                </svg>Liked
            </div>
        @endif
        @if ($user_reacts[$user_key] == 'love')
            <div class="love-color">
                <img class="w-22px mt--4px" src="{{ asset('images/love.svg') }}" alt="">
                Loved
            </div>
        @endif
        @if ($user_reacts[$user_key] == 'haha')
            <div class="sad-color">
                <img class="w-17px mt--4px" src="{{ asset('images/haha.svg') }}" alt="">
                Haha
            </div>
        @endif
        @if ($user_reacts[$user_key] == 'angry')
            <div class="angry-color">
                <img class="w-17px mt--4px" src="{{ asset('images/angry.svg') }}" alt="">
                Angry
            </div>
        @endif
        @if ($user_reacts[$user_key] == 'sad')
            <div class="sad-color">
                <img class="w-17px mt--4px" src="{{ asset('images/sad.svg') }}" alt="">
                Sad
            </div>
        @endif
    @else
        @if (isset($type) && $type == 'shorts')
            <div><i class="fa fa-thumbs-up @if (isset($type) && $type == 'shorts') shorts-icon-size @endif"></i></div>
        @else
            <div>
                <img class="w-17px mt--6px" src="{{ asset('images/like2.svg') }}" alt="">
                @if (isset($type) && $type == 'shorts')
                @else
                    Like
                @endif
            </div>
        @endif
    @endif
@endif

<style>
    .w-17 {
        width: 17px;
    }
</style>
