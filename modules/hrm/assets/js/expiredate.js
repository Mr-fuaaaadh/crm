$(document).ready(function() {
    // Set the default value to 0
    $('#hrm_edit_post').prop('checked', false);
    
    $('#hrm_edit_post').change(function() {
        var value = this.checked ? 1 : 0;
        
        // Update the value of the associated hidden input field
        $('[name="permissions[hrm][]"]').val(value);
        
        // Add or remove the 'checked' attribute based on the value
        if (value === 1) {
            $(this).prop('checked', true);
        } else {
            $(this).prop('checked', false);
        }
    });
});
// function openNewUrl() {
//     var inputFieldValue = $('#hrm_edit_post').val().trim();
//     console.log('Input Field Value:', inputFieldValue);
    
//     var currentUrl = window.location.href;
    
//     // Split the URL by '/'
//     var urlSegments = currentUrl.split('/');
    
//     // Access the desired segment by index
//     // For example, to get the fourth segment:
//     var fourthSegment = urlSegments[5];
//     console.log('Fourth Segment:', fourthSegment);
//     if (inputFieldValue !== '') {
//         var newUrl = 'https://crm.corusinfo.com/Auth/updatepost/' + encodeURIComponent(inputFieldValue) + '/' + encodeURIComponent(fourthSegment);
//         console.log('New URL:', newUrl);
//         // Perform any other action with the URL if needed
//         //  window.open(newUrl, "_blank");
//     }
// }
function openNewUrl() {
    // Get the value of the input field and trim any leading/trailing spaces
    var inputFieldValue = $('#hrm_edit_post').val().trim();
    console.log('Input Field Value:', inputFieldValue);
    
    // Get the current URL of the page
    var currentUrl = window.location.href;
    
    // Split the current URL by '/' to extract segments
    var urlSegments = currentUrl.split('/');
    
    // Access the fifth segment (index 4), assuming this is the desired segment
    var fifthSegment = urlSegments[6];
    console.log('Fifth Segment:', fifthSegment);
    
    // Check if the input field value is not empty
    if (inputFieldValue !== '') {
        // Construct a new URL using the input field value and the fifth segment
        var newUrl = 'https://crm.corusinfo.com/Auth/updatepost/' + encodeURIComponent(inputFieldValue) + '/' + encodeURIComponent(fifthSegment);
        console.log('New URL:', newUrl);
        
        // Perform any action with the new URL if needed
        // For example, open the new URL in a new tab/window
        window.open(newUrl, "_blank");
    }
}
