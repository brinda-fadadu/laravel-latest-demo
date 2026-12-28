@foreach ($posts as $post)
    @php($user_reacts = json_decode($post->user_reacts, true))
    @include('partials.posts', [
        'type' => 'user_post',
        'post' => $post,
        'preview' => false,
    ])
@endforeach