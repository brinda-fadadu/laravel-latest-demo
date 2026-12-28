<?php

namespace App\Enums\ViewPaths\Admin;

enum Blog
{
    const LIST = [
        URI => 'list',
        VIEW => 'admin-views.blog.list'
    ];

    const ADD = [
        URI => 'add',
        VIEW => 'admin-views.blog.add-new'
    ];

    const VIEW = [
        URI => 'view',
        VIEW => 'admin-views.blog.view'
    ];

    const EXPORT = [
        URI => 'export',
        VIEW => ''
    ];

    const UPDATE = [
        URI => 'update',
        VIEW => 'admin-views.blog.edit'
    ];

    const STATUS = [
        URI => 'status',
        VIEW => ''
    ];

    const DELETE = [
        URI => 'delete',
        VIEW => ''
    ];

}
