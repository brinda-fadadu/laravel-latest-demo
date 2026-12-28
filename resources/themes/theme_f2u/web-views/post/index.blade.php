@extends('layouts.front-end.app')
@section('title', 'Community Posts | ' . $web_config['company_name'])
@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <x-seo-meta
        title="Community Posts | {{ $web_config['company_name'] }}"
        description="{{ meta_description('posts') }}"
        image="{{ $web_config['web_logo']['path'] ?? '' }}"
        url="{{ url()->full() }}"
        keywords="community posts, social feed, local producers, community updates, {{ $web_config['company_name'] }}, online community, social networking, local news, community stories"
        author="{{ $web_config['company_name'] }}"
        site_name="{{ $web_config['company_name'] }}"
        type="website"
        locale="en_US"
    />
@endpush
@section('content')
    <div class="container mb-md-4 my-4">
        <div class="row">
            @include('partials.post_left_aside', ['posts' => $posts])
            <section class="col-lg-10">
                <div class="row mx-n2 __min-h-200px">
                    <div class="col-lg-12 col-sm-12 order-3 order-lg-2">
                        @include('web-views.story.index')
                        @include('partials.create_post')
                    </div>
                    <div class="col-lg-12 col-sm-12 order-3 order-lg-2">
                        <div class="row">
                            <div class="col-md-8 col-12">
                                <div id="timeline-posts">
                                    @foreach ($posts as $post)
                                        @php
                                            $user_reacts = json_decode($post->user_reacts, true);
                                        @endphp
                                        {{-- @TODO:posts here is post. will rename this later --}}
                                        @include('partials.posts', [
                                            'type' => 'user_post',
                                            'post' => $post,
                                            'preview' => false,
                                        ])
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <x-vendors title="Producer Highlight" :vendors="$vendors" />
                                <x-vendors title="Following" :vendors="$followingVendors" class="mt-3 mb-5 mb-md-0" />
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
@push('script')
    @include('web-views.story.scripts')
@endpush
