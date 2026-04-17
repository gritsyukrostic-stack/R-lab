document.addEventListener("DOMContentLoaded", function() {
    
    // 1. Анімація при скролі (Reveal effect)
    const reveal = () => {
        const reveals = document.querySelectorAll(".reveal");
        reveals.forEach(el => {
            const windowHeight = window.innerHeight;
            const elementTop = el.getBoundingClientRect().top;
            const elementVisible = 100;
            
            if (elementTop < windowHeight - elementVisible) {
                el.classList.add("active");
            }
        });
    };

    // 2. Зміна стилю шапки при скролі
    const headerScroll = () => {
        const header = document.getElementById("header");
        if (window.scrollY > 50) {
            header.classList.add("scrolled");
        } else {
            header.classList.remove("scrolled");
        }
    };

    // Слухачі подій
    window.addEventListener("scroll", reveal);
    window.addEventListener("scroll", headerScroll);

    // Викликаємо один раз для елементів на першому екрані
    reveal();
});