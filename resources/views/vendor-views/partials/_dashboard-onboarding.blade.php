<!-- Accordion Steps -->
<div class="col-lg-6">
    <div class="accordion" id="onboardingAccordion">
        @foreach ($steps as $step)
            <div class="card">
                <div class="card-header step-toggle" id="heading{{ $step['id'] }}" style="cursor: pointer;"
                    data-toggle="collapse" data-target="#collapse{{ $step['id'] }}"
                    aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="collapse{{ $step['id'] }}"
                    data-video="{{ $step['video'] }}" data-route="{{ $step['route'] }}">

                    <div class="d-flex align-items-center">
                        <span class="step-number mr-1">{{ $loop->iteration }}.) - </span>
                        <i class="tio-checkmark-circle step-check text-success mr-1 d-none"></i>
                        <span>{{ $step['title'] }}</span>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        @if ($step['route'])
                            <a href="{{ $step['route'] }}" target="_blank" class="step-eye text-decoration-none">
                                <i class="tio-visible-outlined"></i>
                            </a>
                        @endif
                        <i class="tio-chevron-down accordion-arrow"></i>
                    </div>
                </div>

                <div id="collapse{{ $step['id'] }}" class="collapse {{ $loop->first ? 'show' : '' }}"
                    aria-labelledby="heading{{ $step['id'] }}" data-parent="#onboardingAccordion">
                    <div class="card-body">
                        <p>{{ $step['description'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Video Player -->
<div class="col-lg-6 text-center">
    <video id="onboardingVideo" width="100%" height="300" controls>
        <source id="onboardingVideoSource" src="{{ $steps[0]['video'] }}" type="video/mp4">
        {{ translate('your_browser_does_not_support_the_video_tag') }}
    </video>
</div>
