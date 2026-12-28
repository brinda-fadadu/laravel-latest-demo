<div class="timeline-carousel owl-carousel owl-theme mb-3" id="storiesSection">
    <!-- Create Story -->
    {{-- <div class="story-entry">
        <a href="javascript:void(0)" onclick="createStoryForm('web-views.story.create_story')">
            <div class="story-create-item"
                style="background-image: url('{{ getStorageImages(path: auth('customer')->user()->image_full_url, type: 'avatar') }}');">
                <div class="plus-icon">
                    <i class="fa fa-plus"></i>
                </div>
            </div>
            <div class="d-flex text-center ct-story">
                <p>Create Story</p>
            </div>
        </a>
    </div> --}}
    <!-- Loop Through Stories -->

    @if(isset($stories))
        @foreach ($stories as $story)
            <div class="story-entry">
                <a href="javascript:void(0)" onclick="loadStoryDetailsOnModal('{{ $story->id }}')">
                    <div class="story-small-img">
                        <img src="{{ $story->user->image ? asset('storage/profile/' . $story->user->image) : asset('userimage/default.png') }}"
                            alt="User">
                    </div>

                    @if ($story->content_type == 'text')
                        @php $text_info = json_decode($story->description, true); @endphp
                        <div class="stories-view"
                            style="color: #{{ $text_info['color'] }}; background-color: #{{ $text_info['bg-color'] }};">
                            {{ $text_info['text'] }}
                        </div>
                    @else
                        @php $media_files = DB::table('media_files')->where('story_id', $story->id)->get(); @endphp
                        @foreach ($media_files as $media_file)
                            @if ($media_file->file_type == 'video')
                                <video muted controlsList="nodownload" class="plyr-js initialized">
                                    <source src="{{ asset('storage/' . $media_file->file_name) }}"
                                        type="video/mp4">
                                </video>
                            @else
                                <figure class="avatar-img rounded"
                                    style="background-image: url('{{ asset('storage/' . $media_file->file_name) }}')">
                                </figure>
                            @endif
                        @endforeach
                    @endif

                    <div class="story-shadow">
                        <div class="story-text">
                            <h4 class="text-nav">{{ $story->name }}</h4>
                            <p class="text-des">{{ date_formatter($story->created_at, 2) }}</p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    @endif
</div>