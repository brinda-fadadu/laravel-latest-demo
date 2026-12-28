@foreach ($events as $event)
    <div class="col-lg-3 col-md-6 col-sm-12 single-item-countable" id="event-5">
        <div class="card m_product m_event event-card">
            <a href="{{ auth('customer')->check() ? route('events.show', $event->id) : route('customer.auth.login') }}">
                <div class="event-image thumbnail-210-200">
                    <img src="{{ asset('storage/events/banner/' . $event->banner) }}" alt="Event Image" class="event-img">
                    <div class="event-date n_date">
                        <p class="eve_t_text">
                            {{ \Carbon\Carbon::parse($event->event_date)->format('M') }}
                        </p>
                        <span>
                            {{ \Carbon\Carbon::parse($event->event_date)->format('d') }}
                        </span>
                    </div>
                </div>
            </a>
            <div class="event-text og_event_text">
                <div class="badge-container">
                    <small
                        class="event-meta mt-2">{{ date('D, h:i A', strtotime($event->event_date . ' ' . $event->event_time)) }}</small>
                </div>
                <small class="mute e_location">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <mask id="mask0_16_74" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0"
                            width="20" height="20">
                            <rect width="20" height="20" fill="#D9D9D9">
                            </rect>
                        </mask>
                        <g mask="url(#mask0_16_74)">
                            <path
                                d="M10.0026 16.1248C11.697 14.5693 12.954 13.1561 13.7734 11.8853C14.5929 10.6144 15.0026 9.48595 15.0026 8.49984C15.0026 6.98595 14.52 5.74637 13.5547 4.78109C12.5894 3.81581 11.4054 3.33317 10.0026 3.33317C8.59983 3.33317 7.4158 3.81581 6.45052 4.78109C5.48524 5.74637 5.0026 6.98595 5.0026 8.49984C5.0026 9.48595 5.41233 10.6144 6.23177 11.8853C7.05121 13.1561 8.30816 14.5693 10.0026 16.1248ZM10.0026 17.7707C9.80816 17.7707 9.61371 17.736 9.41927 17.6665C9.22483 17.5971 9.05121 17.4929 8.89844 17.354C7.99566 16.5207 7.19705 15.7082 6.5026 14.9165C5.80816 14.1248 5.2283 13.3575 4.76302 12.6144C4.29774 11.8714 3.94358 11.1561 3.70052 10.4686C3.45747 9.78109 3.33594 9.12484 3.33594 8.49984C3.33594 6.4165 4.00608 4.75678 5.34635 3.52067C6.68663 2.28456 8.23871 1.6665 10.0026 1.6665C11.7665 1.6665 13.3186 2.28456 14.6589 3.52067C15.9991 4.75678 16.6693 6.4165 16.6693 8.49984C16.6693 9.12484 16.5477 9.78109 16.3047 10.4686C16.0616 11.1561 15.7075 11.8714 15.2422 12.6144C14.7769 13.3575 14.197 14.1248 13.5026 14.9165C12.8082 15.7082 12.0095 16.5207 11.1068 17.354C10.954 17.4929 10.7804 17.5971 10.5859 17.6665C10.3915 17.736 10.197 17.7707 10.0026 17.7707ZM10.0026 9.99984C10.4609 9.99984 10.8533 9.83664 11.1797 9.51025C11.5061 9.18387 11.6693 8.7915 11.6693 8.33317C11.6693 7.87484 11.5061 7.48248 11.1797 7.15609C10.8533 6.8297 10.4609 6.6665 10.0026 6.6665C9.54427 6.6665 9.15191 6.8297 8.82552 7.15609C8.49913 7.48248 8.33594 7.87484 8.33594 8.33317C8.33594 8.7915 8.49913 9.18387 8.82552 9.51025C9.15191 9.83664 9.54427 9.99984 10.0026 9.99984Z"
                                fill="#767676"></path>
                        </g>
                    </svg>
                    {{ $event->location }}
                </small>
                <h3 class="elips_con">
                    <a class="ellipsis-line-2" href="{{ route('events.show', $event->id) }}">{{ $event->title }}</a>
                </h3>
                <span class="elips_con">
                    {!! mb_strimwidth(
                        Purifier::clean($event->description, ['HTML.Allowed' => 'b,strong,i,em,u,p,br']),
                        0,
                        100,
                        '...',
                    ) !!}
                </span>
                <div class="organiser elips_con d-flex align-items-center">
                    <a href="javascript:void(0)">
                        <img src="{{ isset($event->seller) && file_exists(public_path('storage/seller/' . $event->seller->image))
                            ? asset('storage/seller/' . $event->seller->image)
                            : asset('images/default.jpg') }}"
                            width="28" class="user-round" alt="">
                    </a>
                    <div class="ognr-info ms-2">
                        <h6 class="m-0"><a
                                href="javascript:void(0)">{{ ($event->seller->f_name ?? '') . ' ' . ($event->seller->l_name ?? '') }}</a>
                        </h6>
                    </div>
                </div>
                @if (auth('customer')->check())
                    <div class="og_btn d-flex justify-content-between e_event mt-2">
                        <div class="interest_text">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown_event_label interestBtn"
                                    data-event-id="{{ $event->id }}" data-user-id="{{ auth('customer')->id() }}">
                                    <i class="fa-regular fa-star"></i> <span>Mark
                                        Interest</span>
                                </button>
                                <button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="visually-hidden">Toggle
                                        Dropdown</span>
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item interest-action" href="javascript:void(0)"
                                            data-status="interested">
                                            <i class="fa-solid fa-star me-1"></i>
                                            Interested
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item interest-action" href="javascript:void(0)"
                                            data-status="going">
                                            <i class="fa-solid fa-circle-check me-1"></i>
                                            Going
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item interest-action" href="javascript:void(0)"
                                            data-status="notinterested">
                                            <i class="fa-solid fa-circle-xmark me-1"></i>
                                            Not Interested
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="d-flex">
                        <a href="{{ route('customer.auth.login') }}"
                            class="btn btn--primary __inline-70 rounded-10 btn-sm text-capitalize chat-with-seller-button">
                            <i class="fa-regular fa-star me-1"></i>
                            Interested
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endforeach
