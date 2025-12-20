jQuery(document).ready(function($) {
    $(".gallerykitch-tab-button").on("click", function(e) {
        e.preventDefault();
        
        // Remove active class from all buttons and panes
        $(".gallerykitch-tab-button").removeClass("active");
        $(".gallerykitch-tab-pane").removeClass("active");
        
        // Add active class to clicked button
        $(this).addClass("active");
        
        // Show corresponding tab pane
        var tabId = $(this).data("tab");
        $("#" + tabId).addClass("active");
    });
});