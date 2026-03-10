/**
 * custom-function.js
 * -------------------------------------------------
 * Global custom utilities
 * - vanilla + jQuery
 * - auto initialized
 * - no dependency on form/tab/content system
 */

class CustomFunction {

    constructor() {
        this.init();
    }

    /**
     * Auto init on document ready
     */
    init() {
        $(document).ready(() => {
            this.boot();
        });
    }

    /**
     * Bootstrapping area
     * Semua setup global taruh di sini
     */
    boot() {
        // contoh awal
        this.helloWorld();

        // nanti kalau mau:
        // this.bindSomething();
    }

    /* =====================================================
     *  BASIC / DEMO
     * ===================================================== */

    helloWorld() {
        console.log('[CustomFunction] Hello World');
    }

    alertHello() {
        alert('Hello World from CustomFunction');
    }

    /* =====================================================
     *  GENERIC HELPERS (contoh)
     * ===================================================== */

    notify(message, type = 'info') {
        console.log(`[${type.toUpperCase()}]`, message);
    }

    confirm(message, yesCallback = null) {
        if (window.confirm(message)) {
            if (typeof yesCallback === 'function') {
                yesCallback();
            }
        }
    }

    /* =====================================================
     *  DOM SHORTCUTS
     * ===================================================== */

    show(id) {
        $('#' + id).show();
    }

    hide(id) {
        $('#' + id).hide();
    }

    toggle(id) {
        $('#' + id).toggle();
    }

    /* =====================================================
     *  AJAX SHORTCUT (opsional)
     * ===================================================== */

    post(url, data = {}, success = null, error = null) {
        $.ajax({
            url,
            method: 'POST',
            data,
            success: res => {
                if (typeof success === 'function') success(res);
            },
            error: err => {
                if (typeof error === 'function') error(err);
            }
        });
    }
}

/**
 * Global instance
 * Bisa dipakai di mana saja tanpa setup ulang
 */
window.customFn = new CustomFunction();

/**
 * Optional: shortcut function (kalau kamu suka inline)
 */
function cf() {
    return window.customFn;
}
