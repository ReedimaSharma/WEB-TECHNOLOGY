javascript
// Dashboard JavaScript

document.addEventListener("DOMContentLoaded", function () {

    // PHP session handles student authentication.
    // JavaScript is only used for page interactions.

    const logoutLink = document.getElementById("logoutLink");

    if (logoutLink) {
        logoutLink.addEventListener("click", function (event) {
            if (!confirm("Are you sure you want to logout?")) {
                event.preventDefault();
            }
        });
    }

});
