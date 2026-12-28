@foreach ($child_comments as $child_comment)
    @php $user_comment_reacts = json_decode($child_comment->user_reacts, true); @endphp
    <!-- Comment item START -->
    <li class="comment-item n_comment_item c_details mb-0" id="comment_{{ $child_comment->id }}">
        <div class="d-flex justify-content-between">
            <div class="d-flex">
                <!-- Avatar -->

                <div class="">
                    <a href="#!" class="h-39"><img class="rounded-circle h-39"
                            src="{{ $child_comment->image
                                ? asset('storage/' . ($child_comment->user_type == 'user' ? 'profile' : 'seller') . '/' . $child_comment->image)
                                : asset('userimage/default.png') }}"
                            alt="Profile photo"></a>
                </div>
                <div class="avatar-info ms-2">
                    {{-- <h4 class="ava-nave">{{$child_comment->name}}</h4>
                <div class="activity-time small-text text-muted">{{date_formatter($child_comment->updated_at, 2)}}
                </div> --}}
                    {{--  --}}
                    <div class="comment-details n_comment_details">
                        <div class="comment-content {{ $child_comment->user_type == 'user' ? 'bg-secondary' : 'bg-light ml-2' }}">
                            <h4 class="ava-nave">{{ $child_comment->name }}</h4>
                            <p>{{ $child_comment->description }}</p>
                            <a href="javascript:void(0)" id="comment_reacts<?php echo $child_comment->id; ?>">
                                {{-- @include('partials.comment_reacts', ['comment_react' => true]) --}}
                            </a>
                        </div>

                        <ul class="nav">
                            <li class="nav-item">
                                <p class="f-13">
                                    {{ \Carbon\Carbon::parse($child_comment->updated_at)->format('d M Y') }}
                                </p>
                            </li>
                            <li class="nav-item post-react">
                                <a class="nav-link" href="javascript:void(0)"
                                    onclick="myCommentReact('like', 'toggle', {{ $child_comment->id }})"
                                    id="my_comment_reacts<?php echo $child_comment->id; ?>">
                                    {{-- @include('partials.comment_reacts', ['my_react' => true]) --}}
                                </a>

                                <ul class="react-list">
                                    <li><a href="javascript:void(0)"
                                            onclick="myCommentReact('like', 'update', {{ $child_comment->id }})"><img
                                                src="{{ asset('images/like.svg') }}" class="" alt="Like"
                                                style="margin-right: 1px;"></a>
                                    </li>
                                    <li><a href="javascript:void(0)"
                                            onclick="myCommentReact('love', 'update', {{ $child_comment->id }})"><img
                                                src="{{ asset('images/love.svg') }}" alt="Love"
                                                style="width: 30px; margin-top: 2px;"></a>
                                    </li>
                                    <li><a href="javascript:void(0)"
                                            onclick="myCommentReact('haha', 'update', {{ $child_comment->id }})"><img
                                                src="{{ asset('images/haha.svg') }}" alt="Haha"></a>
                                    </li>
                                    <li><a href="javascript:void(0)"
                                            onclick="myCommentReact('sad', 'update', {{ $child_comment->id }})"><img
                                                src="{{ asset('images/sad.svg') }}" class="mx-1" alt="Sad"></a>
                                    </li>
                                    <li><a href="javascript:void(0)"
                                            onclick="myCommentReact('angry', 'update', {{ $child_comment->id }})"><img
                                                src="{{ asset('images/angry.svg') }}" alt="Angry"></a>
                                    </li>
                                </ul>
                            </li>

                        </ul>
                    </div>
                    {{--  --}}
                </div>
            </div>
            @if (auth('customer')->id() == $child_comment->user_id)
                <div class="post-controls dropdown dotted" style="margin: 20px;">
                    <a href="javascript:void(0)" id="openDropdown_{{ $child_comment->id }}" class="dropdown-toggle"
                        role="button" data-toggle="dropdown" aria-expanded="false">
                    </a>
                    <ul class="dropdown-menu dropdown-menu-right"
                        aria-labelledby="openDropdown_{{ $child_comment->id }}">
                        <li>
                            <!-- Call confirmDelete() with the URL -->
                            <a href="javascript:void(0)"
                                onclick="confirmDelete({{ $child_comment->id }},'comment',{{ $preview ? 'true' : 'false' }})"
                                class="dropdown-item">
                                <i class="fa fa-trash me-1"></i> Delete Comment
                            </a>
                        </li>
                    </ul>
                </div>
            @endif
        </div>

    </li>
    <!-- Comment item END -->
@endforeach
