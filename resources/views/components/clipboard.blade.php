<div>
    <input type="hidden" id="{{ $elementId }}"
           value="{{ $value }}">

    <div role="button" onclick="copyToClipboard('{{ $elementId }}')">
        {{ $body }}
    </div>

</div>

@push('script')
    <script>
        function copyToClipboard(elementId) {
            // Get the value of the input field by its ID
            var copyText = $('#' + elementId);

            // Create a temporary text area element to select and copy the text
            var tempInput = document.createElement("input");
            document.body.appendChild(tempInput);
            tempInput.value = copyText.val(); // Set the value of the temp input to the copyText value
            tempInput.select(); // Select the text inside the temp input
            tempInput.setSelectionRange(0, 99999); // For mobile devices

            // Execute the "copy" command
            document.execCommand("copy");

            // Remove the temporary input element from the DOM
            document.body.removeChild(tempInput);

            // Optionally, alert the user that the link has been copied (or display a toast, etc.)
            alert("Link copied to clipboard!");

        }
    </script>
@endpush
