<section class="pb-5 mt-10 mt-xs-10" >
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="text-capitalize mb-3">{{ translate('frequently_asked_questions') }}</h1>
            <p class="text-muted mb-4" style="max-width: 600px; margin: auto;">
                {{ translate('got_questions_about_becoming_a_producer') }} 
            </p>
        </div>

        <div class="row justify-content-center">
    
            <div class="col-lg-12 col-md-12">
                <div class="accordion" id="faqAccordion">
                    @foreach($helpTopics as $key=>$topic)
                        <div class="card border-0 mb-3" style="border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                            <div class="card-header bg-white border-0" id="faq{{ $key }}" style="border-radius: 10px;">
                                <h6 class="mb-0">
                                    <button class="btn1 btn-link text-decoration-none text-dark w-100 text-start d-flex justify-content-between align-items-center" 
                                            type="button" data-toggle="collapse" data-target="#collapse{{ $key }}" 
                                            aria-expanded="true" aria-controls="collapse{{ $key }}">
                                        <span class="text-capitalize">{{ $topic->question }}</span>
                                        <i class="tio-add" style="transition: transform 0.3s;"></i>
                                    </button>
                                </h6>
                            </div>
                            <div id="collapse{{ $key }}" class="collapse" aria-labelledby="faq{{ $key }}" data-parent="#faqAccordion">
                                <div class="card-body pt-0">
                                    <p>
                                    {!! $topic->answer !!}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</section>