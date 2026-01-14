/**
 * Select All checkbox for data tables
 * using plain javascript
 */
function toggleSelectAll(checkbox) {
    var table = checkbox.closest('table')
    var checkboxes = table.getElementsByTagName('input')

    for (var i = 0; i < checkboxes.length; i++) {
        if (checkboxes[i].type == 'checkbox') {
            checkboxes[i].checked = checkbox.checked
        }
    }
}

// Check if there is a .select-all element on the page
const selectAllElement = document.querySelector('.select-all');

// Attach the event listener only if the element exists
if (selectAllElement) {
    selectAllElement.addEventListener('click', function (e) {
        toggleSelectAll(e.target);
    });
}


// function for recycler get requests issued directly from select box
function sendRecyclerGetRequest(selectedValue) {
    const url = new URL(window.location.href);
    url.searchParams.set('r', selectedValue);
    fetch(url.toString()).then(response => {
        if (response.ok) {
            return response.text();
        }
        throw new Error('Network response was not ok.');
    }).then(html => {
        document.body.innerHTML = html; // Replace the whole page content
        window.history.pushState(null, null, url.toString()); // Update the URL
    }).catch(error => {
        console.error('Error fetching data:', error);
    });
}


$(document).ready(function () {
    // Load `libphonenumber-js`
    const { parsePhoneNumberFromString, getCountryCallingCode } = libphonenumber;

    // Function to format and validate phone number
    function formatPhoneNumber(phone) {
        const phoneNumber = parsePhoneNumberFromString(phone, "ET"); // Default to "US" or your desired country code
        if (phoneNumber) {
            return phoneNumber.formatInternational();
        }
        return phone;
    }

    ['#phone', '#phone2', '#phone3'].forEach(function (selector) {
        const input = document.querySelector(selector);
        if (!input) {
            return;
        }

        // Event listener for input to format and validate phone number
        $(input).on('input', function () {
            let phone = $(this).val();
            
            // Format and limit maximum number of digits based on country code
            const phoneNumber = parsePhoneNumberFromString(phone, "ET"); // Adjust country as needed
            if (phoneNumber) {
                const countryCode = phoneNumber.country;
                const maxLength = getCountryCallingCode(countryCode).length + 13; // Adjust length accordingly
                
                // Limit length
                if (phone.length > maxLength) {
                    phone = phone.substring(0, maxLength);
                }
                
                // Format the number
                $(this).val(formatPhoneNumber(phone));
            }
        });
    });
});


// Initialize Tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
});