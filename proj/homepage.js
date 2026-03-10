$(document).ready(function () {
    const options = [".option1", ".option2", ".option3"];
    const sections = ["#sitename", ".reco_content", ".reci_content"];
    const banner = $(".banner").outerHeight();
    // Banner Functions
    
    options.forEach((option, index) => {
        $(option).click(function (e) {
            e.preventDefault(); 

            const target = $(sections[index]);
            const targetOffset = target.offset().top - banner; 

            // Animate scroll
            $('html, body').animate({ scrollTop: targetOffset }, 500); 
        });
    });
});