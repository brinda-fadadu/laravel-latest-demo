<script type="text/javascript">
    "use strict";

    function createStoryForm(data) {
        var url = "<?php echo url('/load_modal_content'); ?>/" + data;
        $('#story-create-modal').modal('show');

        $.ajax({
            type: 'get',
            url: url,
            success: function(response) {
                $('#story-create-modal .modal-body').html(response);
            }
        });
    }

    function loadMaps(elementId) {
        var map = L.map(elementId, {
            center: [52.3727598, 4.8936041],
            zoom: 15,
        });
        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            autocomplete: true
        }).addTo(map);
        map.addControl(L.control.search()).on('keyup', function(e) {});

        //For reloading the maps in modal
        setTimeout(function() {
            map.invalidateSize();
        }, 100);
    }




    function showCustomModal(url, title, modal_type) {
        console.log(modal_type);
        $('#customModal .modal-dialog').removeClass('modal-sm modal-md modal-lg modal-xl modal-xxl');
        if (modal_type) {
            $('#customModal .modal-dialog').addClass(modal_type);
        } else {
            $('#customModal .modal-dialog').addClass('modal-md');
        }
        $('#customModalLabel').text(title);
        $('#customModal').modal('show');
        $.ajax({
            type: 'GET',
            url: url,
            success: function(response) {
                $('#customModalBody').html(response);
            },
            error: function() {
                $('#customModalBody').html(
                    '<p class="text-danger text-center">Failed to load content.</p>');
            }
        });
    }

    //Ajax action start
    function ajaxAction(url, method, formData) {
        console.log(url);
        if (!method) {
            method = 'get';
        }
        $.ajax({
            type: method,
            url: url,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content')
            },
            data: {
                formData
            },
            success: function(response) {
                distributeServerResponse(response);
            }
        });
    }
    function confirmAction(url, is_ajax) {
        $('#alertModal').modal('show');
        if (is_ajax) {
            $('#alertContinueLink')
                .off('click')
                .on('click', function() {
                    ajaxAction(url);
                    $('#alertModal').modal('hide');
                })
                .attr('href', 'javascript:void(0)');
        } else {
            $('#alertContinueLink')
                .off('click')
                .attr('href', url);
        }
    }
    function distributeServerResponse(response) {
        if (response) {
            response = JSON.parse(response);
            //For redirect to another url in a new tab
            if (typeof response.open_new_tab != "undefined" && response.open_new_tab != 0) {
                window.open(response.open_new_tab, '_blank');
            }

            //For redirect to another url
            if (typeof response.url != "undefined" && response.url != 0) {
                window.location.href = response.url;
            }

            //For reload after submission
            if (typeof response.reload != "undefined" && response.reload != 0) {
                location.reload();
            }

            //For show element in a specific element
            if (typeof response.elemSelector != "undefined" && response.elemSelector != 0) {
                $(response.elemSelector).html(response.content);
                $(response.elemSelector).show();
            }

            //for show a element
            if (typeof response.showElem != "undefined" && response.showElem != 0) {
                $(response.showElem).css('display', 'inline-block');
            }


            //for hide a element
            if (typeof response.hideElem != "undefined" && response.hideElem != 0) {
                $(response.hideElem).hide();
            }

            //for fade in a element
            if (typeof response.fadeInElem != "undefined" && response.fadeInElem != 0) {
                $(response.fadeInElem).show();
            }

            //for fade out a element
            if (typeof response.fadeOutElem != "undefined" && response.fadeOutElem != 0) {
                $(response.fadeOutElem).hide();
            }

            //for hide custom modal
            if (typeof response.hideCustomModal != "undefined" && response.hideCustomModal != 0) {
                $('#customModal').removeClass('custom-modal-show');
            }

            //For showing success message
            if (typeof response.errorMessage != "undefined" && response.errorMessage != 0) {
                console.log('Success message ' + response.errorMessage);
            }

            //For showing error message
            if (typeof response.successMessage != "undefined" && response.successMessage != 0) {
                console.log('Error message ' + response.successMessage);
            }

            //For showing alert message
            if (typeof response.alertMessage != "undefined" && response.alertMessage != 0) {
                alert_message(response.alertMessage);
            }

            //For appending elements
            if (typeof response.appendElement != "undefined" && response.appendElement != 0) {
                $(response.appendElement).append(response.content);
            }

            //Fo prepending elements
            if (typeof response.prependElement != "undefined" && response.prependElement != 0) {
                $(response.prependElement).prepend(response.content);
            }

            //For appending elements after a element
            if (typeof response.appendAfterElement != "undefined" && response.appendAfterElement != 0) {
                $(response.appendAfterElement).after(response.content);
            }

            if (typeof response.replaceUrl != "undefined" && response.replaceUrl != 0) {
                window.location.href(response.url);
            }



            //For form validation Error
            if (typeof response.validationError != "undefined" && response.validationError != 0) {

                $('.form-validation-error-label').remove();
                Object.keys(response.validationError).forEach(key => {
                    if ($("[name=" + key + "]").height() > 0) {
                        $("[name=" + key + "]").after('<small class="form-validation-error-label">' + response
                            .validationError[key][0] + '</small>');
                    } else {
                        $("input[name='" + key + "[]']").after('<small class="form-validation-error-label">' +
                            response.validationError[key][0] + '</small>');
                    }
                });
            }

        }
    }

    function loadContentByScrolling(elem, url) {
        var bottom_of_element = Math.floor($(elem).offset().top + $(elem).outerHeight());
        var bottom_of_screen = Math.floor($(window).scrollTop() + window.innerHeight +
            1200); //1200 this value load befor ending scroll of postes

        if (bottom_of_element < bottom_of_screen && !$(elem).hasClass('no-data-found') && !$(elem).hasClass(
                'loading')) {

            $(elem).addClass('loading');

            var total_loaded_postes = $(elem + ' .single-item-countable').length;

            var currentURL = $(location).attr('href');
            var id = currentURL.substring(currentURL.lastIndexOf('/') + 1);

            $.ajax({
                type: 'get',
                url: url,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content')
                },
                data: {
                    offset: total_loaded_postes,
                    id: id
                },
                success: function(response) {
                    $(elem).append(response);

                    if (!response) {
                        $(elem).addClass('no-data-found');
                    }

                    $(elem).removeClass('loading');
                }
            });
        }
    }
    //End scroll and load data


    //Only for shorts
    function videoPlaytoggle(e) {
        if ($(e).hasClass('playing')) {
            $(e).get(0).pause();
        } else {
            $(e).get(0).play();
        }
    }

    function onPause(e) {
        if ($(e).hasClass('playing')) {
            $(e).removeClass('playing');
        }
    }
    //Only for shorts end

    //for All videos (on play event)
    function pauseOtherVideos(e) {
        if ($(e).hasClass('playing')) {
            $(e).removeClass('playing');
        }
        setTimeout(function() {
            $('.plyr-js.playing').trigger('pause');
        }, 50);

        setTimeout(function() {
            $('.plyr-js.playing').removeClass('playing');
        }, 100);

        setTimeout(function() {
            $(e).addClass('playing');
        }, 200);
    }



    function myMessageReact(react, requestType, messageId) {
        $.ajax({
            type: 'post',
            url: '{{ url('/my_message_react') }}',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content')
            },
            data: {
                react: react,
                requestType: requestType,
                messageId: messageId
            },
            success: function(response) {
                distributeServerResponse(response);
            }
        });
    }




    //live search data from table
    function mySearchFunction() {
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById("myInputSearch");
        filter = input.value.toUpperCase();
        table = document.getElementById("myTable");
        tr = table.getElementsByTagName("tr");
        console.log(tr.length);
        for (i = 0; i < tr.length; i++) {
            td = tr[i].getElementsByTagName("td")[0];
            console.log(td);
            if (td) {
                txtValue = td.textContent || td.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }

    //pause all stories playing video, when closed modal
    if ($('#story-modal').height()) {
        const storyModal = document.getElementById('story-modal')
        storyModal.addEventListener('hidden.bs.modal', event => {
            $('#story-modal video').trigger('pause');
        });
    }

    function toggleRightSideBar() {
        $('#sidebarToggle').toggleClass('transform-0');
    }

    $(document).ready(function() {
        rightSideBarToggler($(window).width());
        $(window).resize(function() {
            rightSideBarToggler($(window).width());
        });
    });

    function rightSideBarToggler(windowWidth) {
        $('.sidebar.sidebarToggle.d-hidden').removeClass('d-hidden');
        if (windowWidth <= 985) {
            $(".rightSideBarToggler").removeClass('d-hidden');
            $('.sidebar.sidebarToggle:not(transform-0)').addClass('transform-0');
        } else {
            $(".rightSideBarToggler:not(d-hidden)").addClass('d-hidden');
            $('.sidebar.sidebarToggle:not(d-hidden)').removeClass('transform-0');
        }
    }

    function resizeIframe(obj) {
        obj.style.height = obj.contentWindow.document.documentElement.scrollHeight + 'px';
    }
</script>
