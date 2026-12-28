@extends('layouts.front-end.app')

@section('title', translate('Customer_Story'))

@section('content')

<div class="modal fade rtl text-align-direction" id="open-ticket" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-lg  " role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="modal-title font-nameA ">
                                {{translate('submit_new_story')}}
                            </h5>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <form class="mt-3" method="post" action="{{route('customer.customer-story.add')}}" id="open-ticket" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="author" value="{{ Auth::user()->id }}">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label class="font-semibold" for="firstName">{{translate('title')}}</label>
                                <input type="text" class="form-control" id="title" name="title"
                                       placeholder="{{translate('give your story a title')}}"required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label class="font-semibold" for="story">{{translate('story')}}</label>
                                <textarea class="form-control" rows="6" id="story"
                                          name="story" placeholder="{{translate('Tell us your story')}}"></textarea>
                            </div>
                        </div>

                        <label class="font-semibold" for="inlineFormCustomSelect">{{translate('Attachment')}}</label>
                        <div class="form-row">
                            <label class="py-0 d-flex align-items-center m-0 cursor-pointer">
                            <span class="position-relative">
                                <img class="border rounded border-primary-light h-70px w-70px"
                                        src="{{theme_asset(path: 'assets/front-end/img/image-place-holder.png')}}" alt="">
                            </span>
                            <input type="file" name="story_image" id="attachmentfiles" class="attachmentfiles" accept="image/*">
                        </label>

                        </div>

                        <div class="modal-footer p-0 border-0">
                            <button type="button" class="btn btn-sm font-semibold btn-secondary" data-dismiss="modal">
                                {{translate('close')}}
                            </button>
                            <button type="submit" class="btn btn-sm font-semibold btn--primary">
                                {{translate('submit_new_story')}}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>





    <div class="container py-2 py-md-4 p-0 p-md-2 user-profile-container px-5px">
        <div class="row">
        @include('web-views.partials._profile-aside')
            <section class="col-lg-9 __customer-profile px-0">
                <div class="card">
                    <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                <h5 class="mb-0 fs-16 font-bold">{{ translate('Customer_Story') }}</h5>
                                <button type="submit" class="btn btn--primary btn-sm font-semibold float-end text-capitalize" data-toggle="modal" data-target="#open-ticket">
                                    {{ translate('add_new_story') }}
                                </button>
                            </div>
                        <div class="table-responsive">

                    @if($customer_stories->count() > 0)
                    <table id="datatable"
                            style="text-align: {{Session::get('direction') === "rtl" ? 'right' : 'left'}};"
                            class="table table-hover table-borderless table-thead-bordered table-align-middle card-table w-100">
                        <thead class="thead-light thead-50 text-capitalize table-nowrap">
                        <tr>
                            <th style="width: 20%">{{translate('image')}}</th>
                            <th style="width: 60%">{{translate('story_detail')}}</th>
                            <th style="width: 15%">{{translate('add_date')}}</th>
                            <th style="width: 5%"> </th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach ($customer_stories as $item)
                            <tr>
                                <td class="text-capitalize">
                                    <div class="media align-items-center gap-10">
                                             <div class="media-body">
                                                <img class="rounded-lg avatar avatar-lg" src="{{ asset('storage/customer-story/'.$item->image) }}" height="100" width="100">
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
                                </td>
                                <td class="text-sm text-gray">{{ $item->created_at->format('d-m-Y') }}</td>
                                <td>
                                @if(!$item->featured)
                                    <a href="{{ route('customer.customer-story.delete', $item->id) }}" class="btn btn-sm text-danger hover:text-secondary bg-transparent" data-toggle="tooltip" data-placement="right" title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                        <div class="text-center"> {{ translate('You have not added any story yet.') }}</div>
                    @endif
                </div>
                <div class="table-responsive mt-4">
                    <div class="px-4 d-flex justify-content-lg-end">
                        {{ $customer_stories->links() }}
                    </div>
                </div>
            </div>
        </div>
            </section>
        </div>
    </div>
@endsection
