@extends('layouts.back-end.app')

@section('title', translate('blog_list'))

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img src="{{dynamicAsset(path: 'public/assets/back-end/img/blog.png')}}" width="20" alt="">
                {{translate('blog_list')}}
            </h2>
        </div>
        <div class="card">
            <div class="card-header flex-wrap gap-10">
                <div class="px-sm-3 py-4 flex-grow-1">
                    <div class="d-flex justify-content-between gap-3 flex-wrap align-items-center">
                        <div class="">
                            <h5 class="mb-0 text-capitalize gap-2">
                                {{translate('blog_table')}}
                                <span class="badge badge-soft-dark radius-50 fz-12">{{ $blogs->total()}}</span>
                            </h5>
                        </div>
                        <div class="align-items-center d-flex gap-3 justify-content-lg-end flex-wrap flex-lg-nowrap flex-grow-1">
                            <div class="">
                                <form action="{{ url()->current() }}" method="GET">
                                    <div class="input-group input-group-merge input-group-custom">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="tio-search"></i>
                                            </div>
                                        </div>
                                        <input type="search" name="searchValue" class="form-control"
                                                placeholder="{{translate('search_by_title_or_description_or_author')}}"
                                                value="{{ request('searchValue') }}">
                                        <button type="submit" class="btn btn--primary">{{translate('search')}}</button>
                                    </div>
                                </form>
                            </div>
                            <!-- <div class="">
                                <form action="{{ url()->current() }}" method="GET">
                                    <div class="d-flex gap-2 align-items-center text-left">
                                        <div class="">
                                            <select class="form-control text-ellipsis min-w-200" name="admin_role_id">
                                                <option value="all" {{ request('blog_role') == 'all' ? 'selected' : '' }}>{{translate('all')}}</option>
                                            </select>
                                        </div>
                                        <div class="">
                                            <button type="submit" class="btn btn--primary px-4 w-100 text-nowrap">
                                                {{ translate('filter')}}
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div> -->
                            <!-- <div class="dropdown">
                                <a type="button" class="btn btn-outline--primary text-nowrap btn-block" href="#">
                                    <img width="14" src="{{dynamicAsset(path: 'public/assets/back-end/img/excel.png')}}" class="excel" alt="">
                                    <span class="ps-2">{{ translate('export') }}</span>
                                </a>
                            </div> -->
                            <div class="">
                                <a href="{{route('admin.blog.create')}}" class="btn btn--primary text-nowrap">
                                    <i class="tio-add"></i>
                                    <span class="text ">{{translate('add_new')}}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="datatable"
                            style="text-align: {{Session::get('direction') === "rtl" ? 'right' : 'left'}};"
                            class="table table-hover table-borderless table-thead-bordered table-align-middle card-table w-100">
                        <thead class="thead-light thead-50 text-capitalize table-nowrap">
                        <tr>
                            <th>{{translate('SL')}}</th>
                            <th>{{translate('title')}}</th>
                            <th>{{translate('description')}}</th>
                            <th>{{translate('author')}}</th>
                            <th>{{translate('status')}}</th>
                            <th>{{translate('owner')}}</th>
                            <th class="text-center">{{translate('action')}}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($blogs as $key => $blog)
                            <tr>
                                <td>{{$key+1}}</td>
                                <td class="text-capitalize">
                                    <div class="media align-items-center gap-10">
                                        <img class="rounded-circle avatar avatar-lg" alt=""
                                             src="{{ asset('storage/blog/'.$blog['image']) }}">
                                             <div class="media-body">
                                            <span data-toggle="tooltip" data-placement="right" title="{{$blog['title']}}">
                                            {{ Str::limit($blog['title'],20) }}
                                    </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="overflow-hidden max-width-100px">
                                    <span data-toggle="tooltip" data-placement="right" title="{{$blog['title']}}">
                                        {!! Str::limit(strip_tags($blog['description']),50) !!}
                                    </span>
                                </td>
                                <td>{{$blog['author']}}</td>
                                <td>{{($blog['status'] ? 'Active' : 'Inactive')}}</td>
                                <td>{{ $blog->owner?->name }}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a class="btn btn-outline-info btn-sm square-btn" title="{{ translate('edit') }}"
                                            href="{{ route('admin.blog.update', [$blog['id']]) }}">
                                            <i class="tio-edit"></i>
                                        </a>
                                        <a class="btn btn-outline-danger btn-sm delete-brand square-btn " title="{{ translate('delete') }}"
                                            href="{{ route('admin.blog.delete', [$blog['id']]) }}">
                                            <i class="tio-delete"></i>
                                        </a>
                                    </div>
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="table-responsive mt-4">
                    <div class="px-4 d-flex justify-content-lg-end">
                        {{$blogs->links()}}
                    </div>
                </div>
                @if(count($blogs)==0)
                    <div class="w-100">
                        @include('layouts.back-end._empty-state',['text'=>'no_blog_found'],['image'=>'default'])
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
