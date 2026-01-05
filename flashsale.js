document.addEventListener("DOMContentLoaded", () => {
    const saleCountdown = document.querySelector(".sales-countdown");
    if (!saleCountdown) return;

    // Start from 4 days, 14 hours, 48 minutes, 18 seconds
    let totalSeconds = 4 * 24 * 60 * 60 + 14 * 60 * 60 + 48 * 60 + 18;

    const daysEl = saleCountdown.querySelector(".days");
    const hoursEl = saleCountdown.querySelector(".hours");
    const minsEl = saleCountdown.querySelector(".mins");
    const secsEl = saleCountdown.querySelector(".secs");

    function updateCountdown() {
        if (totalSeconds <= 0) {
            clearInterval(interval);
            daysEl.textContent = "00";
            hoursEl.textContent = "00";
            minsEl.textContent = "00";
            secsEl.textContent = "00";
            return;
        }

        totalSeconds--;

        const days = Math.floor(totalSeconds / 86400);
        const hours = Math.floor((totalSeconds % 86400) / 3600);
        const mins = Math.floor((totalSeconds % 3600) / 60);
        const secs = totalSeconds % 60;

        daysEl.textContent = String(days).padStart(2, "0");
        hoursEl.textContent = String(hours).padStart(2, "0");
        minsEl.textContent = String(mins).padStart(2, "0");
        secsEl.textContent = String(secs).padStart(2, "0");
    }

    updateCountdown();
    const interval = setInterval(updateCountdown, 1000);
});
