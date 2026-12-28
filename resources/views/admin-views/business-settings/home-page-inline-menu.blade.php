@php use App\Enums\ViewPaths\Admin\HomePage; @endphp
<div class="inline-page-menu my-4">
    <ul class="list-unstyled">
         <li class="{{ Request::is('admin/business-settings/home-page/'.HomePage::VIEW_HOME[URI]) ?'active':'' }}">
            <a href="{{route('admin.business-settings.home-page.home')}}">{{translate('Home')}}</a>
        </li>
        <li class="{{ Request::is('admin/business-settings/home-page/'.HomePage::VIEW_BLOG[URI]) ?'active':'' }}">
            <a href="{{route('admin.business-settings.home-page.blog')}}">{{translate('Blog')}}</a>
        </li>
        <li class="{{ Request::is('admin/business-settings/home-page/'.HomePage::VIEW_PRODUCT[URI]) ?'active':'' }}">
            <a href="{{route('admin.business-settings.home-page.product')}}">{{translate('Product')}}</a>
        </li>
        <li class="{{ Request::is('admin/business-settings/home-page/'.HomePage::VIEW_SOCIAL_POST[URI]) ?'active':'' }}">
            <a href="{{route('admin.business-settings.home-page.social-post')}}">{{translate('Social Post')}}</a>
        </li>
    </ul>
</div>
