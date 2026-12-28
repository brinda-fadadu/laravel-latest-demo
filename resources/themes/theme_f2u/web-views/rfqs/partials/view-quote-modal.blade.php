<div class="modal fade" id="view-quote-modal" tabindex="-1" aria-labelledby="toggle-modal" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content shadow-lg" id="open-to-public-modal-content">
            <div class="modal-header border-0 pb-0 d-flex justify-content-end">
                <button type="button" class="btn-close border-0" data-dismiss="modal" aria-label="Close">
                    <i class="tio-clear"></i>
                </button>
            </div>
            <div class="modal-body px-4 px-sm-5">
                <table class="table __table __table-2 text-center">
                    <tbody>
                        <tr id="rfq-row">
                            <td>
                                <div class="left-content-card text-start">
                                    <span class="d-block fs-13 font-semibold">
                                        <span class="mr-3" id="rfq-date"></span>
                                        <span id="rfq-code"></span>
                                    </span>
                
                                    <div class="d-flex align-items-start mt-2">
                                        <div class="mr-3">
                                            <img src="" 
                                                alt="cart"
                                                id="rfq-image"
                                                class="mr-3 rounded-circle" 
                                                style="width: 50px; height: 50px; object-fit: cover;">
                                        </div>
                
                                        <div class="info">
                                            <span class="d-block fs-13 font-semibold" id="rfq-name"></span>
                
                                            <div class="full-text" style="display: none;" id="rfq-details">
                                                <span class="d-block fs-13 font-semibold"></span>
                                            </div>
                
                                            <a href="#" 
                                                id="rfq-view"
                                                class="view-quote-btn mr-2 fs-13 font-semibold text-primary edit-inline" 
                                                >
                                                View more...
                                            </a>
                                            <a 
                                                id="rfq-edit"
                                                href="#" class="fs-13 font-semibold text-primary edit-inline btn-edit">Edit</a>
                                            <p>
                                                <button 
                                                    class="btn btn--primary mt-1 btn-close-quote" 
                                                    data-rfq_update=""
                                                    style="min-width: 140px;"
                                                    type="button">
                                                    <span class="btn-text">Close Request</span>
                                                    <span class="btn-loader d-none">
                                                        <i class="fas fa-spinner fa-spin"></i>
                                                    </span>
                                                </button>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="info text-start" id="rfq-qty">
                                    <span class="d-block fs-13 font-semibold">
                                        
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="info text-start">
                                    <span class="d-block fs-13 font-semibold" id="rfq-quotes">
                                    </span>
                                    <span class="d-block fs-13 font-semibold text-success" id="rfq-new-quotes">
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="info text-start">
                                    <span class="d-block fs-13 font-semibold " id="rfq-status">
                                    </span>
                                    
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <hr>

                <table class="table table-bordered" id="comparison-quote-table">
                    <thead>
                        <tr>
                            <td width="15%"></td>
                            <td>Company 1</td>
                            <td>Company 2</td>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Ratings</td>
                            <td>Company 1</td>
                            <td>Company 2</td>
                        </tr>
                    </tbody>
                </table>
                <div class="text-center text-muted no-rfqs" style="display: none">
                    <h5>No RFQ data found.</h5>
                </div>
            </div>
        </div>
    </div>
</div>
@push('script')
    <script>
        $(document).ready(function() {
            $(".view-quote-btn").on("click", function() {                
                let rfq_url = $(this).data('rfq_url')
                let rfq_show = $(this).data('rfq_show')
                let rfq_edit = $(this).data('rfq_edit')
                let quote_url = $(this).data('quote_url')
                let rfq_id = $(this).data('rfq_id')

                $.ajax({
                    url: rfq_url,
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(rfq) {
                        console.log("rfq", rfq)

                        let img_path = rfq.full_path ? rfq.dynamic_full_path :
                            `{{ dynamicAsset(path: 'public/assets/back-end/img/cart.svg') }}`

                        $('#rfq-date').text(formatDate(rfq.created_at));
                        $('#rfq-code').text(String(rfq.id).padStart(6, '0'));
                        $('#rfq-view').attr('href', rfq_show)
                        $('#rfq-edit').attr('href', rfq_edit)
                        $('#rfq-name').text(rfq.product_name);
                        $('#rfq-details span').text(rfq.detailed_requirements);
                        $('#rfq-image').attr('src', img_path);

                        $('#rfq-qty span').text(
                            `${rfq.qty} unit/ ${rfq.qty > 1 ? pluralize(rfq.qty_type) : rfq.qty_type}`
                        );
                        $('#rfq-quotes').text(
                            `${rfq.total_quotes} ${rfq.total_quotes === 1 ? 'Quote' : 'Quotes'}`
                        );
                        $('#rfq-new-quotes').text(`${rfq.new_quotes} New/ ${rfq.approved_quotes} Approved/ ${rfq.rejected_quotes} Rejected`);
                        $('#rfq-status').text(capitalize(rfq.status));

                        if (rfq.status === 'closed') {
                            $('.btn-close').hide()
                            $('.btn-edit').hide()
                        } else {
                            $('.btn-close').show()
                            $('.btn-edit').show()

                            $('.btn-close').attr('data-rfq', rfq.id)
                        }
                    },
                    error: function(xhr) {
                        console.error("Error fetching RFQ:", xhr.responseText);
                    }
                });

                populateComparisonTable(quote_url);

                $('#view-quote-modal').modal('show')
            })

            function formatDate(dateStr) {
                const date = new Date(dateStr);
                return date.toLocaleDateString('en-GB'); // dd/mm/yyyy
            }

            function pluralize(word) {
                return word.endsWith('s') ? word : word + 's';
            }

            function capitalize(word) {
                return word.charAt(0).toUpperCase() + word.slice(1);
            }

            function populateComparisonTable(rfqLink) {
                $.ajax({
                    url: rfqLink,
                    type: 'GET',
                    success: function(producers) {

                        console.log('response', producers)

                        const headers = [{
                                label: 'Product',
                                key: 'product'
                            },
                            {
                                label: 'Unit Price',
                                key: 'unit_price'
                            },
                            {
                                label: 'Shipping Price',
                                key: 'shipping_price'
                            },
                            {
                                label: 'Brief',
                                key: 'brief'
                            },
                            {
                                label: 'Why us?',
                                key: 'why_us'
                            },
                            {
                                label: 'Amount',
                                key: 'amount'
                            },
                            // { label: 'Size', key: 'size' },
                            {
                                label: 'Business Type',
                                key: 'business_category_name'
                            },
                            {
                                label: 'Primary Metric',
                                key: 'primary_metric'
                            },
                            {
                                label: 'Secondary Metric',
                                key: 'secondary_metric'
                            },
                            // { label: 'What I can produce', key: 'what_i_can_produce' },
                            {
                                label: 'Categories',
                                key: 'categories'
                            },
                            // { label: 'Certifications/Awards', key: 'certifications' },
                        ];


                        const rows = headers.map(({
                            label,
                            key
                        }) => {
                            return `<tr>
                            <td>${label}</td>
                            ${producers.map(p => `<td>${p[key] ?? ''}</td>`).join('')}
                        </tr>`;
                        });

                        console.log('test', producers);
                        
                        // Header Row
                        let headerRow = `<tr>
                            <td width="15%"></td>
                            ${producers.map(c => `
                                <td>
                                    <div class="flex flex-column items-center">
                                        ${c.shop}<br>
                                        <button
                                            class="btn btn--primary mt-1 btn-sm open-chat"
                                            data-toggle="modal"
                                            data-target="#dynamic_chatting_modal"
                                            data-seller='${btoa(encodeURIComponent(JSON.stringify(c)))}'
                                            data-quotes='${btoa(encodeURIComponent(JSON.stringify(c)))}'
                                            data-user-type="customer"
                                            data-chat-type="quote"
                                        >Chat</button>
                                    </div>
                                </td>
                            `).join('')}
                        </tr>`;


                        // Section Titles
                        const sections = {
                            1: 'Product Information',
                            6: 'Vendor Information',
                        };

                        let finalRows = rows.map((r, i) => {
                            return sections[i] ?
                                `<tr><td colspan="${producers.length + 1}"><strong>${sections[i]}</strong></td></tr>${r}` :
                                r;
                        });

                        // Button Row
                        let buttonRow = $('<tr><td></td></tr>');

                        producers.forEach((producer, index) => {
                            let button = "";
                            let rejectBtn = "";
                            if (producer.status.toLowerCase() == 'pending') {
                                let approveUrl = `{{ route('sourcing.quotes.approve', ':id') }}`.replace(':id', producer.quote_id);

                                button = $(`
                                    <form 
                                        id="approval-of-quotation-form"
                                        class="mb-2"
                                        action="${approveUrl}"
                                        method="POST"
                                    >
                                        @csrf
                                        <button 
                                            id="btn-approve-${producer.quote_id}"
                                            class="btn btn-sm btn-primary" 
                                            onclick="approveQuotation(${producer.quote_id})"
                                            type="button"
                                        >
                                            Approve
                                        </button>
                                    </form>
                                `);
                                rejectBtn = $(
                                    `<button class="btn btn-sm btn-danger btn-reject ml-2" data-quote_id="${producer.quote_id}">Reject</button>`
                                );
                            } else {
                                button = $(`<strong>${producer.formatted_status}</strong>`)
                            }

                            let td = $('<td></td>').append(button).append(rejectBtn);
                            buttonRow.append(td);
                        });

                        $('#comparison-quote-table thead').html(headerRow);
                        $('#comparison-quote-table tbody').html(finalRows.join('')).append(buttonRow);
                    }
                });
            }
        });
    </script>
@endpush
