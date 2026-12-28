@foreach ($comments as $comment)
    @php
        $total_child_comments = DB::table('comments')
            ->where('comments.is_type', $type)
            ->where('comments.parent_id', $comment->id)
            ->get()
            ->count();

        $child_comments = DB::table('comments')
            ->leftJoin('users', function ($join) {
                $join->on('comments.user_id', '=', 'users.id')->where('comments.user_type', '=', 'user');
            })
            ->leftJoin('sellers', function ($join) {
                $join->on('comments.user_id', '=', 'sellers.id')->where('comments.user_type', '=', 'seller');
            })
            ->where('comments.parent_id', $comment->id)
            ->select(
                'comments.*',
                DB::raw("COALESCE(users.name, CONCAT(sellers.f_name, ' ', sellers.l_name)) as name"),
                DB::raw('COALESCE(users.image, sellers.image) as image'),
            )
            ->orderBy('id', 'DESC')
            ->take(1)
            ->get();
        $user_comment_reacts = json_decode($comment->user_reacts, true);
    @endphp
    <!-- Comment item START -->
    <li class="comment-item n_comment_item mb-0"
        id="{{ $preview ? 'preview_comment_' . $comment->id : 'comment_' . $comment->id }}">
        <div class="d-flex justify-content-between">
            <div class="d-flex">
                <!-- Avatar -->
                @if (isset($type) && $type == 'page')
                    <div class="">
                        <a href="#" class="h-39"><img class="rounded-circle height-40px h-39"
                                src="{{ get_page_logo($comment->image, 'logo') }}" alt="Profile photo"></a>
                    </div>
                @else
                    <div class="">
                        <a href="#" class="h-39">
                            <img class="rounded-circle height-40px h-39"
                                src="{{ $comment->image
                                    ? asset('storage/' . ($comment->user_type == 'user' ? 'profile' : 'seller') . '/' . $comment->image)
                                    : asset('userimage/default.png') }}"
                                alt="Profile photo">
                        </a>
                    </div>
                @endif
                <div class="avatar-info ms-2">
                    {{-- <h4 class="ava-nave">{{$comment->name}}</h4>
                    <div class="activity-time small-text text-muted">{{date_formatter($comment->updated_at, 2)}}</div> --}}
                    {{--  --}}
                    <div class="comment-details n_comment_details">
                        <div
                            class="comment-content bg-light ml-2">
                            <h4 class="ava-nave">{{ $comment->name }}</h4>
                            <p>{{ $comment->description }}</p>
                            <a href="javascript:void(0)"
                                id="{{ $preview ? 'preview_comment_reacts' . $comment->id : 'comment_reacts' . $comment->id }}">
                                @include('partials.comment_reacts', ['comment_react' => true])
                            </a>
                        </div>
                        <ul class="nav">
                            <li class="nav-item">
                                <p class="f-13">{{ \Carbon\Carbon::parse($comment->updated_at)->format('d M Y') }}</p>
                            </li>
                            <li class="nav-item post-react">
                                <a class="nav-link" href="javascript:void(0)"
                                    onclick="myCommentReact('like', 'toggle', {{ $comment->id }},{{ $preview }})"
                                    id="my_comment_reacts<?php echo $comment->id; ?>">
                                    @include('partials.comment_reacts', ['my_react' => true])
                                </a>
                                <ul class="react-list">
                                    <li><a href="javascript:void(0)"
                                            onclick="myCommentReact('like', 'update', {{ $comment->id }},{{ $preview }})"><img
                                                src="{{ asset('images/like.svg') }}" class="" alt="Like"
                                                style="margin-right: 1px;"></a>
                                    </li>
                                    <li><a href="javascript:void(0)"
                                            onclick="myCommentReact('love', 'update', {{ $comment->id }},{{ $preview }})"><img
                                                src="{{ asset('images/love.svg') }}" alt="Love"
                                                style="width: 30px; margin-top: 2px;"></a>
                                    </li>
                                    <li><a href="javascript:void(0)"
                                            onclick="myCommentReact('haha', 'update', {{ $comment->id }},{{ $preview }})"><img
                                                src="{{ asset('images/haha.svg') }}" alt="Angry"></a>
                                    </li>
                                    <li><a href="javascript:void(0)"
                                            onclick="myCommentReact('sad', 'update', {{ $comment->id }},{{ $preview }})"><img
                                                src="{{ asset('images/sad.svg') }}" class="mx-1" alt="Sad"></a>
                                    </li>
                                    <li><a href="javascript:void(0)"
                                            onclick="myCommentReact('angry', 'update', {{ $comment->id }},{{ $preview }})"><img
                                                src="{{ asset('images/angry.svg') }}" alt="Angry"></a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a onclick="myReply({{ $preview ? 'true' : 'false' }}, {{ $comment->id }})"
                                    class="nav-link reply-toggle" data-reply-id="{{ $comment->id }}"
                                    href="javascript:void(0)">Reply</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            @if (auth('customer')->id() == $comment->user_id)
                <div class="post-controls dropdown dotted" style="margin: 20px;">
                    <a href="javascript:void(0)" id="openDropdown_{{ $comment->id }}" class="dropdown-toggle"
                        role="button" data-toggle="dropdown" aria-expanded="false">
                    </a>
                    <ul class="dropdown-menu dropdown-menu-right" aria-labelledby="openDropdown_{{ $comment->id }}">
                        <li>
                            <!-- Call confirmDelete() with the URL -->
                            <a href="javascript:void(0)"
                                onclick="confirmDelete({{ $comment->id }}, 'comment',{{ $preview }})"
                                class="dropdown-item">
                                <i class="fa fa-trash me-1"></i> Delete Comment
                            </a>
                        </li>
                    </ul>
                </div>
            @endif
        </div>
        <!-- Comment item nested START -->
        <ul class="comment-item-nested list-unstyled"
            id="{{ $preview ? 'preview_child_comments' . $comment->id : 'child_comments' . $comment->id }}">
            @include('partials.child_comments', ['preview' => $preview])
        </ul>

        <div class="pl-45px comment-form  d-hidden parent_comment_reply_fields"
            id="{{ $preview ? 'preview_reply_field' . $comment->id : 'reply_field' . $comment->id }}">
            <form action="javascript:void(0)" class="w-100 ms-2" method="post">
                <input class="form-control"
                    onkeypress="postComment(this, {{ $comment->id }}, {{ $post_id }}, 0, 'post',{{ $preview ? 'true' : 'false' }});"
                    placeholder="Write your reply">
            </form>
        </div>

        @if ($child_comments->count() < $total_child_comments)
            <a class="btn view_btn_text p-3 pt-0"
                onclick="loadMoreComments(this, {{ $post_id }}, {{ $comment->id }}, {{ $total_child_comments }},'post',{{ $preview ? 'true' : 'false' }})">View
                more</a>
        @endif
    </li>
@endforeach
