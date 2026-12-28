@php
    $user = auth('customer')->user();
    $save_posts = collect([]);
    if ($user) {
        $savedPostsJson = $user->save_post;
        $save_posts = collect(json_decode($savedPostsJson, true));
    }
@endphp
<div class="single-item-countable single-entry" id="postIdentification{{ $post->id }}">
    <div class="entry-inner">
        <div class="entry-header d-flex justify-content-between">
            <div class="ava-info d-flex align-items-center">
                <div class="eUserFeature">
                    <div class="flex-shrink-0">

                        @if ($post->publisher_id == null)
                            <a class="text-black ms-0 badge" href="{{ route('shopView', ['id' => $post->seller?->shop->slug]) }}">
                                <img src="{{ getStorageImages(path: $post->seller->shop->image_full_url, type: 'avatar') }}"
                                                            class="rounded-circle user_image_show_on_modal" alt="...">
                            </a>
                        @else
                            <img src="{{ getStorageImages(path: $post->getUser->image_full_url, type: 'avatar') }}"
                                                        class="rounded-circle user_image_show_on_modal" alt="...">
                        @endif
                    </div>
                </div>
                <div class="ava-desc ms-2">
                    <h3 class="mb-0">
                        <div class="eUserFeature">
                            @if ($post->publisher_id == null)
                                <a class="text-black ms-0 badge" href="{{ route('shopView', ['id' => $post->seller?->shop->slug]) }}">
                                    {{ $post->seller->shop->name }}
                                </a>
                            @else
                                <a class="text-black ms-0 badge" href="javascript:void(0)">
                                    {{ $post->getUser->f_name }} {{ $post->getUser->l_name }}
                                </a>
                            @endif
                            <span class="font-weight-light">
                                {{ $post->publisher_id !== null && $post->post_type !== 'share'
                                    ? 'commented'
                                    : ($post->publisher_id !== null && $post->post_type == 'share'
                                        ? 'Shared'
                                        : '') }}
                            </span>
                        </div>
                    </h3>

                    <small class="meta-time text-muted">
                        @php
                            $postedDate = \Carbon\Carbon::parse($post->posted_on);
                            if($postedDate->diffInDays(now()) <= 1)
                                $postedDate = $postedDate->format('M d Y \a\t h:i A');
                            else
                                $postedDate = $postedDate->diffForHumans();

                            echo $postedDate;
                        @endphp


                    </small>
                    @if ($post->privacy == 'public')
                        <span class="meta-privacy text-muted" title="{{ ucfirst($post->privacy) }}"><i
                               class="fa-solid fa-earth-americas"></i></span>
                    @elseif($post->privacy == 'private')
                        <span class="meta-privacy text-muted" title="{{ ucfirst($post->privacy) }}"><i
                               class="fa-solid fa-user"></i></span>
                    @else
                        <span class="meta-privacy text-muted" title="{{ ucfirst($post->privacy) }}"><i
                               class="fa-solid fa-users"></i></span>
                    @endif
                </div>
            </div>
            <div class="post-controls dropdown dotted" style="margin: 20px;">
                <a href="javascript:void(0)" id="openDropdown_{{ $post->id }}" class="dropdown-toggle"
                   role="button" data-toggle="dropdown" aria-expanded="false">
                </a>
                <ul class="dropdown-menu dropdown-menu-right post_dots"
                    aria-labelledby="openDropdown_{{ $post->id }}">
                    <input type="hidden" id="copy_post_{{ $post->id }}"
                           value="{{ route('customer.single.post', $post->id) }}">
                    <li>
                        @if ($save_posts->contains($post->id))
                            <a class="dropdown-item" href="{{ route('customer.unsave.post', ['id' => $post->id]) }}">
                                <i class="fa-regular fa-bookmark"></i>Unsave Post
                            </a>
                        @else
                            <a class="dropdown-item" href="{{ route('customer.save.post', ['id' => $post->id]) }}">
                                <i class="fa-regular fa-bookmark"></i>Save Post
                        @endif
                        </a>
                    </li>
                    <li>
                        <x-clipboard value="{{ route('customer.single.post', $post->id) }}"
                                     elementId="post-{{ $post->id }}">
                            <x-slot name="body">
                                <a class="dropdown-item" href="javascript:void(0)">
                                    <img src="{{ asset('images/link.png') }}" alt=""> Copy
                                    Link
                                </a>
                            </x-slot>
                        </x-clipboard>
                    </li>

                    @if ($post->user_id == auth('customer')->id())
                        @if ($post->post_type != 'live_streaming' && $post->location == '')
                            <li>
                                <a class="dropdown-item" href="javascript:void(0)"
                                   onclick="showCustomModal('{{ route('customer.edit_post_form', $post->id) }}', 'Edit post', 'lg')">
                                    <i class="fa-solid fa-pencil"></i> Edit
                                </a>
                            </li>
                        @endif
                        <li>
                            <a class="dropdown-item" href="javascript:void(0)"
                               onclick="confirmDelete({{ $post->id }}, 'post',{{ $preview }})">
                                <i class="fa-solid fa-trash-can"></i> Delete
                            </a>
                        </li>
                    @endif
                    <li>
                        <a class="dropdown-item event-discussion-report-view" data-post-id="{{ $post->id }}"
                           href="javascript:void(0)">
                            <img src="{{ asset('images/report.png') }}" alt=""> Report
                        </a>
                    </li>
                </ul>
            </div>

        </div>
        <!-- START POST VIEW -->
        @if ($preview == false)
            <div class="entry-content pt-2">

                <!-- Post description -->
                @if (!empty($post->description))
                    <div>
                        {!! $post->description !!}
                    </div>
                @endif
                <!-- Post Media (Images/Videos) -->
                <x-media-library :post="$post" />

                {{-- @TODO:dirty hack on old value of tagged_users_id using [] --}}
                @if (!empty($post->tagged_user_ids) && $post->tagged_user_ids !== [])

                    @if (count(json_decode($post->tagged_user_ids, true)) > 0)
                        <small class="text-muted">with</small>
                    @endif
                    @foreach (json_decode($post->tagged_user_ids, true) as $key => $tagged_user)
                        @php
                            $name = null;
                            if ($tagged_user['type'] == 'user') {
                                $name = DB::table('users')->where('id', $tagged_user['id'])->value('name');
                            } elseif ($tagged_user['type'] == 'seller') {
                                $name = DB::table('sellers')
                                    ->where('id', $tagged_user['id'])
                                    ->value(DB::raw("CONCAT(f_name, ' ', l_name)"));
                            }
                        @endphp

                        @if (!empty($name))
                            <small class="text-muted">
                                @if ($key > 0)
                                    ,
                                @endif
                            </small>
                            <a class="text-black" href="#">{{ $name }}</a>
                        @endif
                    @endforeach
                @endif

                @if ($post->publisher_id !== null && $post->post_type !== 'share')
                    <div class="row post-event-card">
                        <a
                           href="{{ auth('customer')->check() && $post->publisher_id ? route('events.show', ['event' => $post->publisher_id]) : route('customer.auth.login') }}">
                            <p>{{ $post?->events?->title }}</p>
                            <div class="event-image ">
                                <img src="{{ $post->publisher_id !== null ? asset('storage/events/banner/' . $post?->events?->banner) : '' }}"
                                     alt="Event Image" class="event-img">

                            </div>
                        </a>
                    </div>
                @endif

                @if ($post->publisher_id !== null && $post->post_type == 'share')
                    @include('partials.posts', ['post' => $post->original_post])
                @endif


                @if ($post->activity_id > 0)
                    <small class="text-muted">-</small>
                    @php
                        $feeling_and_activities = DB::table('feeling_and_activities')
                            ->where('feeling_and_activity_id', $post->activity_id)
                            ->first();
                    @endphp
                    @if ($feeling_and_activities)
                        @if ($feeling_and_activities->type == 'activity')
                            {{ $feeling_and_activities->title }}
                        @else
                            <span class="text-muted">{{ translate('feeling') }}</span>
                            <b>{{ $feeling_and_activities->title }}</b>
                        @endif
                    @endif
                @endif
            </div>
        @endif
        <!-- END POST VIEW -->
        <div class="e_comment">
            <div class="entry-footer flex-column-reverse flex-md-row">
                <div class="footer-share d-flex justify-content-between w-sm-100">
                    <span class="entry-react post-react">
                        <a href="javascript:void(0)"
                           onclick="handleReaction('post', 'like', 'toggle',{{ $post->id }},{{ $preview }})"
                           id="{{ $preview ? 'preview_my_post_reacts' . $post->id : 'my_post_reacts' . $post->id }}">
                            @include('partials.post_reacts', [
                                'my_react' => true,
                            ])
                        </a>
                        <ul class="react-list">
                            <li><a href="javascript:void(0)"
                                   onclick="handleReaction('post', 'like', 'update', {{ $post->id }},{{ $preview }})">
                                    <img src="{{ asset('images/like.svg') }}" alt="Like"></a></li>
                            <li><a href="javascript:void(0)"
                                   onclick="handleReaction('post', 'love', 'update', {{ $post->id }},{{ $preview }})">
                                    <img src="{{ asset('images/love.svg') }}" alt="Love"></a></li>
                            <li><a href="javascript:void(0)"
                                   onclick="handleReaction('post', 'haha', 'update', {{ $post->id }},{{ $preview }})">
                                    <img src="{{ asset('images/haha.svg') }}" alt="Haha"></a></li>
                            <li><a href="javascript:void(0)"
                                   onclick="handleReaction('post', 'sad', 'update', {{ $post->id }},{{ $preview }})">
                                    <img src="{{ asset('images/sad.svg') }}" alt="Sad"></a></li>
                            <li><a href="javascript:void(0)"
                                   onclick="handleReaction('post', 'angry', 'update', {{ $post->id }},{{ $preview }})">
                                    <img src="{{ asset('images/angry.svg') }}" alt="Angry"></a></li>
                        </ul>
                    </span>
                    <span class="entry-react">
                        <a href="javascript:void(0)"
                           onclick="toggleComments({{ $post->id }},{{ $preview }})">
                            <img width="19px" src="{{ asset('images/comment2.svg') }}">
                            Comments
                        </a>
                    </span>
                    <span class="entry-react" data-bs-toggle="modal" data-bs-target="">
                        <a href="javascript:void(0)"
                           onclick="showCustomModal('{{ route('load_modal_content', ['view_path' => 'partials.share_post_modal', 'post_id' => $post->id]) }}', 'Share post','custom-modal-md');">
                            <img width="19px" src="{{ asset('images/share2.svg') }}">
                            Share
                        </a>

                    </span>
                </div>
                <div class="entry-meta d-flex justify-content-between align-items-center w-sm-100 mb-3 mb-md-0">
                    <a href="javascript:void(0)"
                       id="{{ $preview ? 'preview_post_reacts' . $post->id : 'post_reacts' . $post->id }}">
                        @include('partials.post_reacts', [
                            'post_react' => true,
                        ])
                    </a>
                    <div class="post-comment align-items-center font-weight-normal text-12 ml-4">
                        <a class="mr-3 text-decoration-none text-reset" href="javascript:void(0)"
                           onclick="toggleComments({{ $post->id }},{{ $preview }})"
                           data-post-id="{{ $post->id }}"><span
                                  id="post_comment_count{{ $post->id }}">{{ $post->comments->count() }}</span>
                            {{ $post->comments->count() === 0 ? 'Comment' : Illuminate\Support\Str::of('Comment')->plural($post->comments->count()) }}</a>

                        @php
                            $sharecount = \App\Models\PostShare::where('post_id', $post->id)->get()->count();
                        @endphp
                        <a class="mr-2 text-decoration-none text-reset" href="javascript:void(0)"><span>
                                {{ $sharecount }}
                            </span>{{ $sharecount === 0 ? 'Share' : Illuminate\Support\Str::of('Share')->plural($sharecount) }}</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- Comment Start -->
    <div class="user-comments s_comment d-hidden bg-white"
         id="{{ $preview ? 'preview-user-comments-' . $post->id : 'user-comments-' . $post->id }}">
        @php
            $comments = DB::table('comments')
                ->leftJoin('users', function ($join) {
                    $join->on('comments.user_id', '=', 'users.id')->where('comments.user_type', '=', 'user');
                })
                ->leftJoin('sellers', function ($join) {
                    $join->on('comments.user_id', '=', 'sellers.id')->where('comments.user_type', '=', 'seller');
                })
                ->where('comments.is_type', 'post')
                ->where('comments.id_of_type', $post->id)
                ->where('comments.parent_id', 0)
                ->select(
                    'comments.*',
                    DB::raw("COALESCE(users.name, CONCAT(sellers.f_name, ' ', sellers.l_name)) as name"),
                    DB::raw('COALESCE(users.image, sellers.image) as image'),
                )
                ->orderBy('comments.id', 'DESC')
                ->take(1)
                ->get();
            $total_comments = DB::table('comments')
                ->where('comments.is_type', 'post')
                ->where('comments.id_of_type', $post->id)
                ->where('comments.parent_id', 0)
                ->get()
                ->count();
        @endphp
        <ul class="comment-wrap p-3 pt-0 pb-0 list-unstyled"
            id="{{ $preview ? 'preview-comments' . $post->id : 'comments' . $post->id }}">
            @include('partials.comments', [
                'comments' => $comments,
                'post_id' => $post->id,
                'type' => 'post',
                'preview' => $preview,
            ])
        </ul>

        @if ($comments->count() < $total_comments)
            <a class="btn view_btn_text p-3 pt-0"
               onclick="loadMoreComments(this, {{ $post->id }}, 0, {{ $total_comments }},'post',{{ $preview }})">View
                more</a>
        @endif
        <div class="comment-form d-flex pb-3">
            @php
                $user = auth('customer')->user() ?? auth('seller')->user();
                $userImage =
                    $user && $user->image_full_url
                        ? getStorageImages(path: $user->image_full_url, type: 'avatar')
                        : asset('images/userimage.jpg');
            @endphp

            <img src="{{ $userImage }}" alt="" class="rounded-circle img-fluid h-39" width="40px">

            <form action="javascript:void(0)" class="w-100 ms-2" method="post">
                <input class="form-control py-3"
                       onkeypress="postComment(this, 0, {{ $post->id }}, 0,'post',{{ $preview ? 'true' : 'false' }});"
                       rows="1" placeholder="Write Comments">
            </form>
        </div>
    </div>
    @include('web-views.modal')
</div>

<style>
    @media only screen and (max-width: 480px) {
        .w-sm-100 {
            width: 100%;
        }
    }

    .text-12 {
        font-size: 12px;
    }

    .entry-content a {
        color: #518a01;
    }

    .entry-content a:hover {
        color: #67ae29;
    }
</style>

@push('script')
    @include('partials.scripts')
@endpush
