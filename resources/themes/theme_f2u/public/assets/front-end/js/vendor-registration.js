'use strict';
$(document).ready(function() {

$('#terms-checkbox').change(function() {
    if(this.checked){//$(this).is(':checked')){
        $('#vendor-apply-submit').removeClass('disabled')
    }else{
        $('#vendor-apply-submit').addClass('disabled')
    }
})
    $('.proceed-to-next-btn').click(function() {
        let email = $('#email').val();
        let phone = $('.phone-input-with-country-picker').val();
        let password = $('#password').val();
        let confirmPassword = $('#confirm_password').val();
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        let getErrorMessages = $('#proceed-to-next-validation-message');
        let shouldProceed = true;
        if (email === '') {
            shouldProceed= false;
            $('.mail-error').html(getErrorMessages.data('mail-error'));
            return;
        } else {
            $('.mail-error').html('');
        }
        if (!emailPattern.test(email)) {
            shouldProceed= false;
            $('.mail-error').html(getErrorMessages.data('valid-mail'));
            return;
        } else {
            $('.mail-error').html('');
        }
        if (phone === '') {
            shouldProceed= false;g
            $('.phone-error').html(getErrorMessages.data('phone-error'));
            return;
        } else {
            $('.phone-error').html('');
        }
        if (password === '') {
            shouldProceed= false;
            $('.password-error').html(getErrorMessages.data('enter-password'));
            return;
        } else {
            $('.password-error').html('');
        }
        if (confirmPassword === '') {
            shouldProceed= false;
            $('.confirm-password-error').html(getErrorMessages.data('enter-confirm-password'));
            return;
        } else {
            $('.confirm-password-error').html('');
        }
        if (password.trim() !== confirmPassword.trim()) {
            shouldProceed= false;
            $('.confirm-password-error').html(getErrorMessages.data('password-not-match'));
            return;
        } else {
            $('.confirm-password-error').html('');
        }
        if(shouldProceed){

            $('.first-el').fadeOut(300);
            $('.second-el').fadeIn(300);
        }
    });

});

$('.back-to-main-page').on('click',function (){
    $('.first-el').fadeIn(300);
    $('.second-el').fadeOut(300);
    $('html, body').animate({ scrollTop: 0 }, 'slow');
});

function submitRegistration(){
    let getText = $('#get-confirm-and-cancel-button-text');
    const getFormId =  'seller-registration';
    Swal.fire({
        title: getText.data('sure'),
        text:  getText.data('message'),
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: getText.data('cancel'),
        confirmButtonText: getText.data('confirm'),
        reverseButtons: true
    }).then((result) => {
        if (result.value) {

            let formData = new FormData(document.getElementById(getFormId));
            $.ajaxSetup({
                headers: {
                    'X-XSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.post({
                url: $('#'+getFormId).attr('action'),
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function () {
                    $("#loading").addClass("d-grid");
                },
                success: function (data) {
                    if (data.errors) {
                        for (let index = 0; index < data.errors.length; index++) {
                            toastr.error(data.errors[index].message, {
                                CloseButton: true,
                                ProgressBar: true
                            });
                        }
                        let genUrl = $('.get-vendor-regi-recaptcha-verify').data("link");
                        genUrl = genUrl.replace(":dummy-id", Math.random());
                        vendorRegiRecaptcha(genUrl);
                    } else if(data.error){
                        toastr.error(data.error, {
                            CloseButton: true,
                            ProgressBar: true
                        });
                        let genUrl = $('.get-vendor-regi-recaptcha-verify').data("link");
                        genUrl = genUrl.replace(":dummy-id", Math.random());
                        vendorRegiRecaptcha(genUrl);
                    }else {
                        $('.registration-success-modal').modal('show');
                        setTimeout(function () {
                            location.href = data.redirectRoute;
                        }, 4000);
                    }
                },complete: function () {
                    $("#loading").removeClass("d-grid");
                },
            })
        }
    })
}

async function initMap(){
    const CONFIGURATION = {
    "ctaTitle": "Checkout",
    "mapOptions": {"center":{"lat":37.4221,"lng":-122.0841},"fullscreenControl":true,"mapTypeControl":false,"streetViewControl":true,"zoom":11,"zoomControl":true,"maxZoom":22,"mapId":""},
    "mapsApiKey": "AIzaSyCi13kIXghPduvQuzRIneh9WVBZ61W3-T8",
    "capabilities": {"addressAutocompleteControl":true,"mapDisplayControl":false,"ctaControl":false}
    };
    const input = document.getElementById("shop_address");

    const options = {
    componentRestrictions: { country:[ "us","ca"] },
    strictBounds: false,
    };

    const autocomplete = new google.maps.places.Autocomplete(input, options);
    autocomplete.addListener("place_changed", function (event) {

        let place = autocomplete.getPlace();
    
        if (!place.geometry) {
            Swal.fire({
                icon: "error",
                title: "Invalid Address",
                text: "No details available for this address. Please select a valid location.",
            });
            return;
        }
    
        // Show confirmation before sending
        Swal.fire({
            title: "Is this your place?",
            html: `<strong>${place.name}</strong><br><br>Do you want to proceed?`,
            showCancelButton: true,
            confirmButtonText: "Yes, save it",
            cancelButtonText: "No, select again",
            returnFocus: false,  // Prevent focus issues
        }).then((result) => {
            if (result.value) {
        
                let placeIdField = document.getElementById("google_place_id");
                let shopNameField = document.getElementById("shop_name");
        
                if (!placeIdField || !shopNameField) {
                    console.error("Input fields not found!");
                    return;
                }
        
                // Directly set values
                placeIdField.value = place.place_id || "";
                //shopNameField.value = place.name || "";
        
                console.log("Values Set:", {
                    placeId: placeIdField.value,
                    shopName: shopNameField.value
                });
            }
        });
        
    });
  
}

