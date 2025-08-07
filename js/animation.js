document.addEventListener("DOMContentLoaded", () => {
    // Animate Images Without Misalignment
    gsap.from(".merlin-grids1 img, .merlin-grids2 img", { 
        opacity: 0, 
        y: 20, 
        duration: 1, 
        stagger: 0.3, 
        ease: "power3.out"
    });

    // Add Floating Effect to Quote Images
    gsap.to(".merlin-grids1 img:nth-child(2), .merlin-grids2 img:nth-child(2)", {
        y: 10,
        repeat: -1,
        yoyo: true,
        duration: 3,
        ease: "easeInOut"
    });

    // Fade-in Header Text
    gsap.from(".main-head-of-color-gold", {
        opacity: 0,
        y: -10,
        duration: 1,
        ease: "power2.out"
    });
});
