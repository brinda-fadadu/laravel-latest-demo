<?php

namespace App\Enums\ViewPaths\Admin;

enum HomePage
{
    const VIEW_HOME = [
        URI => 'home',
        VIEW => 'admin-views.business-settings.home-page.home'
    ];
    const UPDATE_HOME = [
        URI => 'home-page/update',
    ];
    const DELETE_HOME_SECTION = [
        URI => 'home-page/section/delete',
    ];
    const SAVE_HOME_SECTION = [
        URI => 'home-page/section/save',
    ];
    const UPDATE_HOME_SECTION = [
        URI => 'home-page/section/update',
    ];
    const GET_HOME_BLOCKS = [
        URI => 'home-page/blocks/get',
        VIEW => 'admin-views.business-settings.home-page.get.home-blocks'
    ];

    const UPDATE_SECTION_ORDER = [
        URI => 'section/order/update',
    ];

    const VIEW_BLOG = [
        URI => 'blog',
        VIEW => 'admin-views.business-settings.home-page.blog'
    ];
    const UPDATE_BLOG = [
        URI => 'blog/update',
    ];
    const VIEW_FEATURED_STORIES = [
        URI => 'featured-stories',
        VIEW => 'admin-views.business-settings.home-page.featured-stories'
    ];
    const UPDATE_FEATURED_STORIES = [
        URI => 'featured-stories/update',
    ];
    const VIEW_PRODUCT = [
        URI => 'product',
        VIEW => 'admin-views.business-settings.home-page.product'
    ];

    const GET_PRODUCTS = [
        URI => 'products/get',
        VIEW => 'admin-views.business-settings.home-page.get.products'
    ];
    const UPDATE_PRODUCT = [
        URI => 'product/update',
        VIEW => 'admin-views.business-settings.home-page.product'
    ];


    const VIEW_SOCIAL_POST = [
        URI => 'social-post',
        VIEW => 'admin-views.business-settings.home-page.social-post'
    ];
    const UPDATE_SOCIAL_POST = [
        URI => 'social-post/update',
        VIEW => 'admin-views.business-settings.home-page.social-post'
    ];
    const GET_SOCIAL_POSTS = [
        URI => 'social-posts/get',
        VIEW => 'admin-views.business-settings.home-page.get.social-posts'
    ];

    const VIEW_EXPLORE_CATEGORIES = [
        URI => 'explore-categories',
        VIEW => 'admin-views.business-settings.home-page.explore-categories'
    ];

    const UPDATE_EXPLORE_CATEGORIES = [
        URI => 'explore-categories/update',
        VIEW => 'admin-views.business-settings.home-page.explore_categories'
    ];

    const VIEW_SPOTLIGHT_DEALS = [
        URI => 'spotlight-deals',
        VIEW => 'admin-views.business-settings.home-page.spotlight-deals'
    ];
    const UPDATE_SPOTLIGHT_DEALS = [
        URI => 'spotlight-deals/update',
        VIEW => 'admin-views.business-settings.home-page.spotlight-deals'
    ];

    const VIEW_TOP_PRODUCERS = [
        URI => 'top-producers-of-the-month',
        VIEW => 'admin-views.business-settings.home-page.top-producers'
    ];
    const UPDATE_TOP_PRODUCERS = [
        URI => 'top-producers-of-the-month/update',
        VIEW => 'admin-views.business-settings.home-page.update.top-producers'
    ];

    const VIEW_REVIEWS = [
        URI => 'reviews',
        VIEW => 'admin-views.business-settings.home-page.reviews'
    ];
    const UPDATE_REVIEWS = [
        URI => 'reviews/update',
        VIEW => 'admin-views.business-settings.home-page.reviews'
    ];

    const VIEW_BEST_HIGHLIGHTS = [
        URI => 'best-highlights',
        VIEW => 'admin-views.business-settings.home-page.best-highlights'
    ];
    const UPDATE_BEST_HIGHLIGHTS = [
        URI => 'best-highlights/update',
        VIEW => 'admin-views.business-settings.home-page.best-highlights'
    ];

    const VIEW_STAY_CONNECTED = [
        URI => 'stay-connected',
        VIEW => 'admin-views.business-settings.home-page.stay-connected'
    ];
    const UPDATE_STAY_CONNECTED = [
        URI => 'stay-connected/update',
        VIEW => 'admin-views.business-settings.home-page.stay-connected'
    ];

    const TEMPLATES = [
        "slider" => ["name" => "Slider", "template" => 'web-views.partials.home._hero-banner', "route" => 'admin.banner.list'],
        "explore_categories" => ["name" => "Explore Categories", "template" => 'web-views.partials.home._explore-categories', "route" => 'admin.business-settings.home-page.explore-categories'],
        "best_selling_products" => ["name" => "Best Selling Products", "template" => 'web-views.partials.home._best-selling', "route" => 'admin.business-settings.home-page.blog'],
        "top_sellers" => ["name" => "Top Sellers", "template" => 'web-views.partials.home._latest-products', "route" => 'admin.business-settings.home-page.product'],
        "latest_products" => ["name" => "Latest Products", "template" => 'web-views.partials.home._latest-products', "route" => 'admin.business-settings.home-page.product'],
        "spotlight_deals" => ["name" => "Producer Spotlight", "template" => 'web-views.partials.home._spotlight-deals', "route" => 'admin.business-settings.home-page.spotlight-deals'],
        "top_producer_of_the_month" => ["name" => "Top Producer of the Month", "template" => 'web-views.partials.home._top-sellers', "route" => 'admin.business-settings.home-page.top-producers'],
        "our_best_highlights" => ["name" => "Our Best Highlights", "template" => 'web-views.partials.home._highlights_section', "route" => 'admin.business-settings.home-page.best-highlights'],
        "stay_connected_and_engage_with_us" => ["name" => "Stay Connected and Engage with Us", "template" => 'web-views.partials.home._stay-connected', "route" => 'admin.business-settings.home-page.stay-connected'],
        "our_featured_stories" => ["name" => "Our Featured Stories", "template" => 'web-views.partials.home._featured-stories', "route" => 'admin.business-settings.home-page.featured-stories'],
        "our_reviews_spotlight" => ["name" => "Our Reviews Spotlight", "template" => 'web-views.partials.home._reviews', "route" => 'admin.business-settings.home-page.reviews'],
        "our_blog" => ["name" => "Our Blog", "template" => 'web-views.partials.home._blog-homepage', "route" => 'admin.business-settings.home-page.blog'],
    ];

}