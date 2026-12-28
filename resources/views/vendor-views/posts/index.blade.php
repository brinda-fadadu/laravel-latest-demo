@extends('layouts.back-end.app-seller')
@section('title', translate('posts'))
@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
    <div class="content container-fluid">

        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex gap-2">
                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/inhouse-product-list.png') }}" alt="">
                {{ translate('posts') }}
                <span class="badge badge-soft-dark radius-50 fz-14 ml-1">
                    {{ $postList->total() }}
                </span>
            </h2>
        </div>


        <div class="row mt-20">
            <div class="col-md-12">
                <div class="card">
                    <div class="px-3 py-4">
                        <div class="row align-items-center">
                            <div class="col-lg-4">
                                <form action="{{ url()->current() }}" method="GET">
                                    <div class="input-group input-group-custom input-group-merge">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="tio-search"></i>
                                            </div>
                                        </div>
                                        <input id="datatableSearch_" type="search" name="searchValue" class="form-control"
                                               placeholder="{{ translate('search_by_post_name') }}"
                                               aria-label="Search posts"
                                               value="{{ request('searchValue') }}">

                                        <button type="submit" class="btn btn--primary">{{ translate('search') }}</button>
                                    </div>
                                </form>
                            </div>

                            <div class="col-lg-8 mt-3 mt-lg-0 d-flex flex-wrap gap-3 justify-content-lg-end">
                                <a href="{{ route('vendor.posts.create') }}" class="btn btn--primary">
                                    <i class="tio-add"></i>
                                    <span class="text">{{ translate('add_new_post') }}</span>
                                </a>
                            </div>

                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="datatable"
                               class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100 text-start">
                            <thead class="thead-light thead-50 text-capitalize">
                                <tr>
                                    <th>{{ translate('SL') }}</th>
                                    <th class="text-left text-capitalize">{{ translate('mobile_thumbnail') }}</th>
                                    <th class="text-left text-capitalize">{{ translate('posted_on') }}</th>
                                    <th class="text-left text-capitalize">{{ translate('description') }}</th>
                                    <th class="text-left text-capitalize">{{ translate('tag_users') }}</th>
                                    <th class="text-left text-capitalize">{{ translate('privacy') }}</th>
                                    <th class="text-right">{{ translate('action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($postList as $key => $post)
                                    <tr>
                                        <th scope="row">{{ $loop->iteration }}</th>
                                        <td class="text-left">
                                            <a href="{{ route('vendor.posts.show', [$post['id']]) }}"
                                               class="media align-items-center gap-2">
                                                <img src="{{ isset($post->mobile_app_image) ? asset('storage/mobile_images/' . $post->mobile_app_image) : asset('images/default.png') }}"
                                                     class="avatar border object-fit-cover" alt="">

                                            </a>
                                        </td>
                                        <td>{{ $post->posted_on_formatted }}</td>
                                        <td>{{ $post->excerpt }}</td>
                                        <td class="text-left">
                                            {{ $post->taggedUsers() }}
                                        </td>
                                        <td class="text-left">
                                            {{ ucfirst($post->privacy) }}
                                        </td>
                                        <td class="text-right" style="float: right">
                                            <div class="d-flex justify-content-center gap-2">

                                                <a class="btn btn-outline-info btn-sm square-btn"
                                                   title="{{ translate('view') }}"
                                                   href="{{ route('vendor.posts.show', [$post['id']]) }}">
                                                    <i class="tio-invisible"></i>
                                                </a>
                                                @if (isset($post->seller_id) && $post->seller_id === auth('seller')->id())
                                                    <button type="button"
                                                            class="btn btn-outline-success btn-sm square-btn post-to-social-btn"
                                                            title="{{ translate('post_to_social_media') }}"
                                                            data-post-id="{{ $post['id'] }}">
                                                        <i class="tio-share"></i>
                                                    </button>
                                                    <a class="btn btn-outline--primary btn-sm square-btn"
                                                       title="{{ translate('edit') }}"
                                                       href="{{ route('vendor.posts.edit', $post['id']) }}">

                                                        <i class="tio-edit"></i>
                                                    </a>
                                                    <span class="btn btn-outline-danger btn-sm square-btn delete-data"
                                                          title="{{ translate('delete') }}"
                                                          data-id="post-{{ $post['id'] }}">
                                                        <i class="tio-delete"></i>
                                                    </span>
                                                @endif
                                            </div>
                                            <form action="{{ route('vendor.posts.destroy', [$post['id']]) }}"
                                                  method="post" id="post-{{ $post['id'] }}">
                                                @csrf @method('delete')
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="table-responsive mt-4">
                        <div class="px-4 d-flex justify-content-lg-end">
                            {{ $postList->links() }}
                        </div>
                    </div>

                    @if (count($postList) == 0)
                        @include(
                            'layouts.back-end._empty-state',
                            ['text' => 'no_posts_found'],
                            ['image' => 'default']
                        )
                    @endif
                </div>
            </div>
        </div>

    </div>

    <!-- Social Media Post Modal -->
    <div class="modal fade" id="socialMediaPostModal" tabindex="-1" aria-labelledby="socialMediaPostModalLabel" aria-hidden="true"
         data-connected-accounts-url="{{ route('vendor.posts.connected-social-media') }}"
         data-post-url-template="{{ route('vendor.posts.post-to-social-media', ':post') }}"
         data-success-message="{{ translate('posted_successfully') }}"
         data-error-message="{{ translate('failed_to_post') }}"
         data-error-load-failed="{{ translate('failed_to_load_social_media_accounts') }}"
         data-select-all="{{ translate('select_all') }}"
         data-deselect-all="{{ translate('deselect_all') }}">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="socialMediaPostModalLabel">{{ translate('post_to_social_media') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="socialMediaLoading" class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">{{ translate('loading') }}...</span>
                        </div>
                    </div>
                    <div id="socialMediaContent" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <p class="mb-0">{{ translate('select_platforms_to_post') }}:</p>
                            <button type="button" class="btn btn-sm btn-link p-0" id="selectAllPlatforms" style="display: none;">
                                {{ translate('select_all') }}
                            </button>
                        </div>
                        <div id="socialMediaPlatforms" class="mb-3">
                            <!-- Platforms will be loaded here -->
                        </div>
                        <div id="socialMediaError" class="alert alert-danger" style="display: none;"></div>
                        <div id="socialMediaNoAccounts" class="alert alert-warning" style="display: none;">
                            {{ translate('no_connected_social_media_accounts') }}.
                            <a href="{{ route('vendor.shop-settings.social-media') }}">{{ translate('connect_accounts') }}</a>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ translate('cancel') }}</button>
                    <button type="button" class="btn btn-primary" id="confirmPostToSocial" disabled>
                        <span id="postButtonText">{{ translate('post') }}</span>
                        <span id="postButtonSpinner" class="spinner-border spinner-border-sm" style="display: none;" role="status"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
