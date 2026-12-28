<div class="w-100 d-flex flex-wrap  gap-21 gap-sm-31 gap-lg-41 mt-4 {{count($vendorRegistrationReasons) <4 ? 'justify-content-center' : ''}}">
    @foreach($vendorRegistrationReasons as $key=>$reason)
        <div class="d-flex flex-column gap-3 col-12 col-md-6">
            <h5>{{$reason->title}}</h5>
            <p>{{$reason->description}}</p>
        </div>
    @endforeach
</div>
