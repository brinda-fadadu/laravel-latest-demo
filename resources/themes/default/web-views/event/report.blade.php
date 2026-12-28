<input type="hidden" value="{{ $post_id }}" name="post_id" />

<div class="entry-header">
    <a href="javascript:void(0)" class="author-thumb d-flex">
        @php
            $authUser = auth('customer')->user() ?? auth('seller')->user();
            $isSeller = auth('seller')->check();
            $profilePath = $isSeller ? 'seller' : 'profile';
            $imagePath = $authUser->image ? asset("storage/{$profilePath}/" . $authUser->image) : asset('userimage/default.png');
            $userName = $isSeller ? ($authUser->f_name . ' ' . $authUser->l_name) : $authUser->name;
        @endphp

        <img src="{{ $imagePath }}" width="40px" height="40px" class="rounded-circle" alt="">
        <h6 class="ms-2 mt-2">{{ $userName }}</h6>
    </a>
</div>

<div class="mt-4">
    <textarea name="report" class="n_textarea w-100" id="post_article" placeholder="Reason of Report"></textarea>
</div>
