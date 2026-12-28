{{-- Standard Meta Tags --}}
@if(isset($title))
<meta name="title" content="{{ $title }}" />
@endif

@if(isset($description))
<meta name="description" content="{{ html_entity_decode($description) }}" />
@endif

@if(isset($keywords))
<meta name="keywords" content="{{ $keywords }}" />
@endif

@if(isset($author))
<meta name="author" content="{{ $author }}" />
@endif

@if(isset($robots))
<meta name="robots" content="{{ $robots }}" />
@else
<meta name="robots" content="index, follow" />
@endif

{{-- Open Graph Meta Tags --}}
@if(isset($title))
<meta property="og:title" content="{{ $title }}" />
@endif

@if(isset($description))
<meta property="og:description" content="{{ html_entity_decode($description) }}" />
@endif

@if(isset($image))
<meta property="og:image" content="{{ $image }}" />
@endif

@if(isset($url))
<meta property="og:url" content="{{ $url }}" />
@endif

@if(isset($type))
<meta property="og:type" content="{{ $type }}" />
@else
<meta property="og:type" content="website" />
@endif

@if(isset($site_name))
<meta property="og:site_name" content="{{ $site_name }}" />
@endif

@if(isset($locale))
<meta property="og:locale" content="{{ $locale }}" />
@else
<meta property="og:locale" content="en_US" />
@endif

{{-- Twitter Card Meta Tags --}}
<meta name="twitter:card" content="summary_large_image" />

@if(isset($title))
<meta name="twitter:title" content="{{ $title }}" />
@endif

@if(isset($description))
<meta name="twitter:description" content="{{ html_entity_decode($description) }}" />
@endif

@if(isset($image))
<meta name="twitter:image" content="{{ $image }}" />
@endif

@if(isset($url))
<meta name="twitter:url" content="{{ $url }}" />
@endif

@if(isset($twitter_site))
<meta name="twitter:site" content="{{ $twitter_site }}" />
@endif

@if(isset($twitter_creator))
<meta name="twitter:creator" content="{{ $twitter_creator }}" />
@endif

{{-- Additional SEO Meta Tags --}}
@if(isset($canonical))
<link rel="canonical" href="{{ $canonical }}" />
@endif

@if(isset($alternate_lang))
@foreach($alternate_lang as $lang => $url)
<link rel="alternate" hreflang="{{ $lang }}" href="{{ $url }}" />
@endforeach
@endif

@if(isset($viewport))
<meta name="viewport" content="{{ $viewport }}" />
@else
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
@endif