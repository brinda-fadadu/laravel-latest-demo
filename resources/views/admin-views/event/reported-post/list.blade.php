@extends('layouts.back-end.app')

@section('title', translate('reported_post_list'))

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img src="{{dynamicAsset(path: 'public/assets/back-end/img/employee.png')}}" width="20" alt="">
                {{translate('reported_post_list')}}
            </h2>
        </div>
        <div class="card">
            <div class="card-header flex-wrap gap-10">
                <div class="px-sm-3 py-4 flex-grow-1">
                    <div class="d-flex justify-content-between gap-3 flex-wrap align-items-center">
                        <div class="">
                            <h5 class="mb-0 text-capitalize gap-2">
                                {{translate('reported_post_table')}}
                                <span class="badge badge-soft-dark radius-50 fz-12">{{$reported_posts->total()}}</span>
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
                                                placeholder="{{translate('search_by_name_or_email_or_phone')}}"
                                                value="{{ request('searchValue') }}" required>
                                        <button type="submit" class="btn btn--primary">{{translate('search')}}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="datatable"
                            style="text-align: {{ Session::get('direction') === 'rtl' ? 'right' : 'left' }}"
                            class="table table-hover table-borderless table-thead-bordered table-align-middle card-table w-100">
                        <thead class="thead-light thead-50 text-capitalize table-nowrap">
                        <tr>
                            <th>{{translate('SL')}}</th>
                            <th>{{translate('report_reason')}}</th>
                            <th>{{translate('reported_by')}}</th>
                            <th>{{translate('Date')}}</th>
                            <th>{{translate('action')}}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($reported_posts as $key => $reported_post)
                            <tr>
                                <td>{{$key+1}}</td>
                                <td>{{$reported_post->report}}</td>
                                <td>{{get_name_user_type($reported_post)}}</td>
                                <td>{{$reported_post->created_at->format('M d Y')}}</td>
                                <td>
                                <div class="d-flex gap-2">
                                    <a title="{{translate('view_reported_post')}}"
                                       class="btn btn-outline-info btn-sm square-btn"
                                       href="{{route('customer.single.post',[$reported_post->post_id])}}">
                                        <i class="tio-invisible"></i>
                                    </a>
                                    @if($reported_post->id != '0')
                                        <a title="{{translate('ban_reported_post')}}"
                                           class="btn btn-outline-danger btn-sm delete square-btn reported-post-delete" href="javascript:"
                                           data-id="reported-post-{{$reported_post->post_id}}">
                                            <i class="tio-delete"></i>
                                        </a>
                                    @endif
                                </div>
                                <form action="{{route('admin.reported-post.delete.by.admin',[$reported_post->post_id])}}"
                                      method="post" id="reported-post-{{$reported_post->post_id}}">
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
                        {{$reported_posts->links()}}
                    </div>
                </div>
                @if(count($reported_posts)==0)
                    <div class="w-100">
                        @include('layouts.back-end._empty-state',['text'=>'no_report_post_found'],['image'=>'default'])
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
