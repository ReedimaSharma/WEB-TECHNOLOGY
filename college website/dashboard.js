
// PHP session is used for login.
// Student details are displayed directly by PHP.
// No JavaScript sessionStorage check is needed.

const logoutLink = document.getElementById("logoutLink");

if (logoutLink) {
    logoutLink.addEventListener("click", function(event) {
        if (!confirm("Are you sure you want to logout?")) {
            event.preventDefault();
        }
    });
}
