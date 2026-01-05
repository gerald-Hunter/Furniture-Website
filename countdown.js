document.addEventListener("DOMContentLoaded", () => {
    const countdowns = document.querySelectorAll(".countdown");

    countdowns.forEach((timer) => {
        // Starting time (5 days, 1 hour, 30 mins, 25 secs)
        let totalSeconds = 5 * 24 * 60 * 60 + 1 * 60 * 60 + 30 * 60 + 25;

        const daysEl = timer.querySelector(".days");
        const hoursEl = timer.querySelector(".hours");
        const minsEl = timer.querySelector(".mins");
        const secsEl = timer.querySelector(".secs");

        function updateTimer() {
            if (totalSeconds <= 0) return;

            const days = Math.floor(totalSeconds / (24 * 3600));
            const hours = Math.floor((totalSeconds % (24 * 3600)) / 3600);
            const mins = Math.floor((totalSeconds % 3600) / 60);
            const secs = totalSeconds % 60;

            daysEl.textContent = String(days).padStart(2, "0");
            hoursEl.textContent = String(hours).padStart(2, "0");
            minsEl.textContent = String(mins).padStart(2, "0");
            secsEl.textContent = String(secs).padStart(2, "0");

            totalSeconds--;
        }

        updateTimer();
        setInterval(updateTimer, 1000);
    });
});
