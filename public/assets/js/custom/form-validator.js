/*
|--------------------------------------------------------------------------
|  SUPER GLOBAL FORM VALIDATOR (FINAL VERSION)
|  Digunakan untuk seluruh module SIPASBUN
|  - Text field validation
|  - Select2 validation
|  - Table row validation (Harga PIP, dll)
|  - Password validation + toggle
|  - Auto-format (rupiah, hp, uppercase, dll)
|--------------------------------------------------------------------------
*/

(function(){

/* ================================================================
   HELPER: Show & Remove Error
================================================================ */
function showError(el, message) {

    let isSelect2 = el.hasClass("select2-hidden-accessible");

    if (isSelect2) {
        // ===========================
        // HANDLE SELECT2
        // ===========================

        const container = el.data("select2").$container.find(".select2-selection");

        // Tambahkan class error
        container.addClass("is-invalid-select");

        // Hapus feedback lama
        container.parent().find(".invalid-feedback").remove();

        // Tambahkan pesan error
        container.parent().append(`
            <div class="invalid-feedback" style="display:block;">
                ${message}
            </div>
        `);

    } else {
        // ===========================
        // HANDLE INPUT BIASA
        // ===========================
        // SET ERROR PADA INPUT
        el.addClass("is-invalid");

        // ===== FIX VUEXY =====
        // Cari wrapper Vuexy
        let wrapper = el.closest(".form-group, .position-relative, .has-icon-left");

        // Tambahkan border merah ke wrapper
        wrapper.addClass("has-danger");

        // Hapus feedback lama
        el.siblings(".invalid-feedback").remove();

        // Tambahkan pesan error
        el.after(`
            <div class="invalid-feedback" style="display:block;">
                ${message}
            </div>
        `);
    }
}


function clearError(el) {
    let isSelect2 = el.hasClass("select2-hidden-accessible");

    if (isSelect2) {

        const container = el.data("select2").$container.find(".select2-selection");

        container.removeClass("is-invalid-select");
        container.parent().find(".invalid-feedback").remove();

    } else {
        el.removeClass("is-invalid");
        el.siblings(".invalid-feedback").remove();

        // hapus has-danger wrapper Vuexy
        el.closest(".form-group, .position-relative, .has-icon-left")
        .removeClass("has-danger");
    }
}

/* ================================================================
   FORMATTER: Trim, uppercase, lowercase, titlecase
================================================================ */
function applyAutoFormat(el) {
    let val = el.val();
    val = val.replace(/\s+/g, " ").trim();

    if (el.data("uppercase"))  val = val.toUpperCase();
    if (el.data("lowercase"))  val = val.toLowerCase();
    if (el.data("titlecase"))  val = val.replace(/\w\S*/g, w => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase());

    el.val(val);
}

/* ================================================================
   REAL-TIME RUPIAH AUTO FORMAT
================================================================ */
$(document).on("input", "[data-type='idr'], .idr-field", function(){
    let v = $(this).val().replace(/\D/g, "");
    v = v.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    $(this).val(v);
});

/* ================================================================
   HP Indonesia auto-format
================================================================ */
$(document).on("blur", "[data-type='hp']", function(){
    let v = $(this).val().replace(/[^0-9]/g, "");
    if (v.startsWith("62")) v = "0" + v.substring(2);
    if (!v.startsWith("0") && v !== "") v = "0" + v;
    $(this).val(v);
});

/* ================================================================
   VALIDATOR UTAMA - untuk submit
================================================================ */
window.validateSingleFields = function () {

    let valid = true;

    //console.log("VALIDATING…");
    //console.log("FIELDS FOUND:", $(".validate-field").length);

    $(".validate-field").each(function () {

        //console.log("Checking:", this.name, $(this).val());
        const el = $(this);
        let val  = el.val().trim();

        const required = el.is("[data-required]") || el.data("required") === true || el.data("required") === "true";
        const type     = (el.data("type") || "").toLowerCase();
        const min      = parseInt(el.data("min")) || null;
        const max      = parseInt(el.data("max")) || null;
        const regex    = el.data("regex") ? new RegExp(el.data("regex")) : null;
        const maxSize  = parseInt(el.data("maxsize")) || null;

        clearError(el);

        applyAutoFormat(el);
        val = el.val();

        // REQUIRED
        if (required && val === "") {
            showError(el, "Field ini wajib diisi.");
            valid = false;
            return;
        }

        // MIN / MAX length
        if (min !== null && val.length < min) {
            showError(el, `Minimal ${min} karakter.`);
            valid = false;
            return;
        }

        if (max !== null && val.length > max) {
            showError(el, `Maksimal ${max} karakter.`);
            valid = false;
            return;
        }

        // TYPE CHECKING
        if (type === "numeric" && val !== "" && !/^[0-9]+$/.test(val)) {
            showError(el, "Masukkan angka saja.");
            valid = false;
            return;
        }

        if (type === "decimal" && val !== "" && !/^[0-9]+(\.[0-9]+)?$/.test(val)) {
            showError(el, "Format desimal tidak valid.");
            valid = false;
            return;
        }

        if (type === "email" && val !== "" && !/^\S+@\S+\.\S+$/.test(val)) {
            showError(el, "Format email tidak valid.");
            valid = false;
            return;
        }

        if (type === "hp" && val !== "" && !/^08[0-9]{7,11}$/.test(val)) {
            showError(el, "Nomor HP tidak valid.");
            valid = false;
            return;
        }

        if (type === "idr" && val !== "") {
            let clean = val.replace(/\./g, "");
            if (!/^[0-9]+$/.test(clean)) {
                showError(el, "Format rupiah tidak valid.");
                valid = false;
                return;
            }
            el.val(clean);
        }

        if (type === "date" && val !== "" && !/^\d{4}-\d{2}-\d{2}$/.test(val)) {
            showError(el, "Format tanggal salah (YYYY-MM-DD).");
            valid = false;
            return;
        }

        if (regex && !regex.test(val)) {
            showError(el, "Format input salah.");
            valid = false;
            return;
        }

        // FILE VALIDATION
        if (type.startsWith("file") && el[0].files.length > 0) {
            const file = el[0].files[0];

            if (maxSize !== null && (file.size / 1024) > maxSize) {
                showError(el, `Ukuran file maksimal ${maxSize} KB.`);
                valid = false;
                return;
            }

            if (type === "file-image" && !file.type.match(/^image\//)) {
                showError(el, "File harus berupa gambar.");
                valid = false;
                return;
            }

            if (type === "file-pdf" && file.type !== "application/pdf") {
                showError(el, "File harus PDF.");
                valid = false;
                return;
            }
        }
    });

    return valid;
};

/* ================================================================
   SELECT2 VALIDATOR
================================================================ */
window.validateSelect2Fields = function(selectArray) {

    let valid = true;

    selectArray.forEach(item => {

        const el = $(item);
        const val = el.val();
        const container = el.data("select2").$container.find(".select2-selection");

        container.removeClass("is-invalid-select");

        if (val == null || val === "" || val === "0") {
            showError(el, "Harus dipilih.");
            valid = false;
        } else {
            clearError(el);
        }
    });

    return valid;
};

/* CSS error style untuk Select2 */
$(`<style>
.is-invalid-select {
    border: 2px solid #dc3545 !important;
    border-radius: 4px !important;
}
</style>`).appendTo("head");

/* ================================================================
   TABLE ROW VALIDATOR (contoh Harga PIP)
================================================================ */
window.validatePriceTable = function(options = {}) {

    const selector = options.selector || "#productTable tbody tr";
    const allowZero = options.allowZero ?? false;

    let valid = true;

    $(selector).each(function(){

        const row = $(this);
        const eceran = row.find(".harga-eceran");
        const besar  = row.find(".harga-besar");

        row.removeClass("table-danger");

        const values = [eceran.val().trim(), besar.val().trim()];

        values.forEach(val => {
            let clean = val.replace(/\./g, "");

            if (clean === "" || (!allowZero && clean === "0")) {
                row.addClass("table-danger");
                valid = false;
            }
        });
    });

    if (!valid) {
        $("html, body").animate({
            scrollTop: $(".table-danger:first").offset().top - 150
        }, 400);

        $.alert("Masih ada harga yang kosong atau tidak valid.");
    }

    return valid;
};

/* ================================================================
   PASSWORD VALIDATOR + TOGGLE
================================================================ */
window.setupPasswordToggle = function(field, toggleBtn) {

    $(toggleBtn).on("click", function(){
        const input = $(field);
        const type = input.attr("type");

        input.attr("type", type === "password" ? "text" : "password");
        $(this).toggleClass("icon-eye icon-eye-off");
    });
};

window.validatePassword = function(passSelector, confirmSelector, min = 6) {

    const pass = $(passSelector);
    const conf = $(confirmSelector);

    console.log(pass);

    clearError(pass);
    clearError(conf);

    if (pass.val().length < min) {
        showError(pass, `Minimal ${min} karakter.`);
        return false;
    }

    if (pass.val() !== conf.val()) {
        showError(conf, "Password tidak sama.");
        return false;
    }

    return true;
};

/* ================================================================
   REAL-TIME VALIDATION MODE
================================================================ */
window.initFieldValidator = function(options = {}) {

    const mode = options.mode || "onSubmit";

    $(document).off("keyup.validator blur.validator change.validator");

    if (mode !== "realTime") return;

    $(document).on("keyup.validator blur.validator change.validator", ".validate-field", function(){
        validateSingleFields();
    });
};

})();
