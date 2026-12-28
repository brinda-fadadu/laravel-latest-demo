<div class="social-share">
    <div class="site-share py-3 flex-row">
        @foreach ($links as $key => $link)
            <span>
                <a class="only_for_share_page" href="{{ $link }}" target="_blank">
                    <i class="fa-brands fa-{{ $key }}"></i>
                </a>
            </span>
        @endforeach
    </div>
</div>
