// clock.js - safe version for dynamic tab loader

let clockInterval = null;

// Dipanggil setelah tab yang memuat clock selesai load
function startClock() {
    const HOURHAND = document.querySelector("#hour");
    const MINUTEHAND = document.querySelector("#minute");
    const SECONDHAND = document.querySelector("#second");

    // Jika elemen clock belum ada → jangan jalan
    if (!HOURHAND || !MINUTEHAND || !SECONDHAND) {
        return false;
    }

    // Ambil waktu sekarang
    let date = new Date();
    let hr = date.getHours();
    let min = date.getMinutes();
    let sec = date.getSeconds();

    // Hitung posisi awal pointer
    let hrPosition = (hr * 360) / 12 + (min * (360 / 60)) / 12;
    let minPosition = (min * 360) / 60 + (sec * (360 / 60)) / 60;
    let secPosition = (sec * 360) / 60;

    // Hentikan interval lama jika ada
    if (clockInterval) clearInterval(clockInterval);

    // Jalankan interval baru
    clockInterval = setInterval(() => {
        hrPosition += 30 / 3600;
        minPosition += 6 / 60;
        secPosition += 6;

        HOURHAND.style.transform = "rotate(" + hrPosition + "deg)";
        MINUTEHAND.style.transform = "rotate(" + minPosition + "deg)";
        SECONDHAND.style.transform = "rotate(" + secPosition + "deg)";
    }, 1000);

    return true;
}

// Optional: stop clock ketika tab ditutup
function stopClock() {
    if (clockInterval) {
        clearInterval(clockInterval);
        clockInterval = null;
    }
}

// Alias untuk kompatibilitas dengan template lama yang masih manggil startTime()
function startTime() {
    startClock();
}
