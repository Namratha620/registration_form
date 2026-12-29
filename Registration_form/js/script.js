
// JavaScript form validation

document.addEventListener("DOMContentLoaded", function() {

    const form = document.getElementById("registrationForm");

    if (form) {

        form.addEventListener("submit", function(event) {

            const mobile = document.querySelector(
                'input[name="mobile"]'
            ).value;

            // Check mobile number

            if (!/^[0-9]{10}$/.test(mobile)) {

                event.preventDefault();

                alert("Please enter a valid 10 digit mobile number.");

            }

        });

    }

});
// jQuery functionality

$(document).ready(function() {

    $("#tipsBtn").click(function() {

        $("#tips").slideToggle();

    });

});