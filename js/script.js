document.addEventListener("DOMContentLoaded", function() {
    const sidebar = document.querySelector(".sidebar");
    const body = document.body;

    if (sidebar) {
        const hamburger = sidebar.querySelector(".hamburger");
        const mainContent = document.querySelector(".main-content");

        // Event listener to toggle the sidebar when the hamburger icon is clicked
        hamburger.addEventListener("click", function(e) {
            // This is a crucial step: it stops the click event from
            // bubbling up to the mainContent listener below.
            e.stopPropagation();

            sidebar.classList.toggle("shrunk");
            body.classList.toggle("shrunk");
        });

        // Event listener to shrink the sidebar when the main content area is clicked
        mainContent.addEventListener("click", function() {
            // Check if the sidebar is currently NOT shrunk (i.e., it's expanded)
            if (!sidebar.classList.contains("shrunk")) {
                sidebar.classList.add("shrunk");
                body.classList.add("shrunk");
            }
        });
        
        // This is important to allow links to work while still providing the shrink behavior
        sidebar.addEventListener("click", function(e) {
             e.stopPropagation();
        });
    }
});