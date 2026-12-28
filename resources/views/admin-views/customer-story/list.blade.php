@extends('layouts.back-end.app')

@section('title', translate('customer_story_list'))

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img src="{{dynamicAsset(path: 'public/assets/back-end/img/customer_story.png')}}" width="20" alt="">
                {{translate('customer_story_list')}}
            </h2>
        </div>
        <div class="card">
            <div class="card-header flex-wrap gap-10">
                <div class="px-sm-3 py-4 flex-grow-1">
                    <div class="d-flex justify-content-between gap-3 flex-wrap align-items-center">
                        <div class="">
                            <h5 class="mb-0 text-capitalize gap-2">
                                {{translate('customer_story_table')}}
                                <span class="badge badge-soft-dark radius-50 fz-12"> {{ $customer_stories->count() }} </span>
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
                                                placeholder="{{translate('search_by_title_or_story_or_author')}}"
                                                value="{{ request('searchValue') }}">
                                        <button type="submit" class="btn btn--primary">{{translate('search')}}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @if($customer_stories->count() > 0)
                <div class="table-responsive">
                    <table id="datatable"
                            style="text-align: {{Session::get('direction') === "rtl" ? 'right' : 'left'}};"
                            class="table table-hover table-borderless table-thead-bordered table-align-middle card-table w-100">
                        <thead class="thead-light thead-50 text-capitalize table-nowrap">
                        <tr>
                            <th style="width: 20%">{{translate('Image')}}</th>
                            <th style="width: 55%">{{translate('story')}}</th>
                            <th style="width: 10%">{{translate('author')}}</th>
                            <th style="width: 10%">{{translate('add_date')}}</th>
                            <th style="width: 5%">{{translate('action')}}</th>
                        </tr>
                        </thead>
                        <tbody>
                        
                        @foreach ($customer_stories as $item)
                            <tr>
                                <td class="text-capitalize">
                                    <div class="media align-items-center gap-10">
                                        <div class="media-body">
                                            <img class="border rounded" src="{{ asset('storage/customer-story/'.$item->image) }}" alt="{{ $item->title }}">
                                        </div>
                                    </div>
                                </td>
                                <td class="overflow-hidden max-width-100px">

                                <span class="d-block text-sm text-gray mb-2" data-toggle="tooltip" data-placement="right" title="{{ $item->title }}">
                                    Title: {{ Str::limit($item->title, 25) }}
                                </span>
                                <span class="d-block text-sm text-gray mb-4" data-toggle="tooltip" data-placement="right" title="{{ Str::limit($item->story, 200) }}">
                                    Story: {{ Str::limit($item->story, 100) }}
                                </span>

                                @if($item->featured)
                                    <span class="bg-success text-white rounded-3 px-2 py-1 w-30 d-block text-sm text-gray mb-4" data-toggle="tooltip" data-placement="right" title="Featured">
                                        Featured
                                    </span>
                                @endif

                                    <!-- <span data-toggle="tooltip" data-placement="right" title="{{ Str::limit($item->story, 50) }}">
                                        {{ Str::limit($item->story, 50) }}
                                    </span> -->
                                </td>
                                <td>{{ $item->user->f_name }}</td>
                                <td>{{ $item->created_at->format('M d Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.customer-story.feature', $item->id) }}" class="btn btn-sm text-{{ $item->featured ? 'secondary' : 'danger' }}">
                                        {{ $item->featured ? 'Featured' : 'Feature it' }}
                                    </a>
                                    <a href="{{ route('admin.customer-story.unfeature', $item->id) }}" class="btn btn-sm text-{{ $item->featured ? 'danger' : '' }}">
                                        {{ $item->featured ? 'Unfeature' : '' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="table-responsive mt-4">
                    <div class="px-4 d-flex justify-content-lg-end">
                        {{ $customer_stories->links() }}
                    </div>
                </div>
                @else
                    <div class="text-center">{{ translate('No customer stories were found') }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
