const wrapper = document.querySelector(".wrapper");
const leftBtn = document.querySelector(".scrol-btn a:first-child");
const rightBtn = document.querySelector(".scrol-btn a:last-child");

// Scroll one box (370px + margin ~ 390px)
const scrollAmount = 390;

rightBtn.addEventListener("click", function (e) {
    e.preventDefault(); // stop link refresh
    wrapper.scrollBy({
        left: scrollAmount,
        behavior: "smooth"
    });
});

leftBtn.addEventListener("click", function (e) {
    e.preventDefault();
    wrapper.scrollBy({
        left: -scrollAmount,
        behavior: "smooth"
    });
});

