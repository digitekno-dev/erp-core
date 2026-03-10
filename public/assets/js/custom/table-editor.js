/**
 * TableEditor
 * Reusable table editor (select row -> edit)
 * Author: Digi Engine
 */
class TableEditor {

    constructor(table) {
        this.$table = $(table);
        this.name = this.$table.data('name');
        this.columns = this.$table.data('columns') || [];
        this.rows = [];
        this.editIndex = null;
        this.$editorRow = null;

        this.init();
    }

    /* ================= INIT ================= */

    init() {
        this.loadExistingRows();
        this.renderTable();
        this.renderHiddenInputs();
        this.bindEvents();
    }

    loadExistingRows() {
        const self = this;
        this.rows = [];

        this.$table.find('tbody tr').each(function () {
            const row = {};
            $(this).find('td').each(function (i) {
                const col = self.columns[i];
                if (!col) return;
                row[col.name] = $(this).text().trim();
            });
            self.rows.push(row);
        });
    }

    /* ================= EVENTS ================= */

    bindEvents() {
        // select row
        this.$table.on('click', 'tbody tr', function () {
            $(this).addClass('table-active')
                .siblings().removeClass('table-active');
        });

        // toolbar actions
        $('[data-table-add]').off('click').on('click', () => this.addRow());
        $('[data-table-edit]').off('click').on('click', () => this.editSelected());
        $('[data-table-delete]').off('click').on('click', () => this.deleteSelected());
    }

    /* ================= ACTIONS ================= */

    addRow() {
        this.openEditor(null);
    }

    editSelected() {
        const idx = this.getSelectedIndex();
        if (idx === null) {
            alert('Pilih satu row terlebih dahulu');
            return;
        }
        this.openEditor(idx);
    }

    deleteSelected() {
        const idx = this.getSelectedIndex();
        if (idx === null) {
            alert('Pilih satu row terlebih dahulu');
            return;
        }

        if (!confirm('Hapus data ini?')) return;

        this.rows.splice(idx, 1);
        this.renderTable();
        this.renderHiddenInputs();
    }

    getSelectedIndex() {
        const $row = this.$table.find('tbody tr.table-active');
        return $row.length ? $row.index() : null;
    }

    /* ================= EDITOR ================= */

    openEditor(index) {
        this.closeEditor();

        this.editIndex = index;
        const data = index !== null ? this.rows[index] : {};

        this.$editorRow = $('<tr class="table-editor-row bg-light"></tr>');

        this.columns.forEach(col => {
            this.$editorRow.append(
                $('<td></td>').append(this.renderInput(col, data[col.name]))
            );
        });

        this.$editorRow.append(`
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-success btn-editor-save">OK</button>
                <button type="button" class="btn btn-sm btn-secondary btn-editor-cancel">Cancel</button>
            </td>
        `);

        if (index !== null) {
            this.$table.find('tbody tr').eq(index).after(this.$editorRow);
        } else {
            this.$table.find('tbody').prepend(this.$editorRow);
        }

        this.bindEditorEvents();
    }

    closeEditor() {
        if (this.$editorRow) {
            this.$editorRow.remove();
            this.$editorRow = null;
            this.editIndex = null;
        }
    }

    bindEditorEvents() {
        this.$editorRow.find('.btn-editor-cancel').on('click', () => {
            this.closeEditor();
        });

        this.$editorRow.find('.btn-editor-save').on('click', () => {
            if (!this.validateEditor()) return;
            this.saveEditor();
        });
    }

    /* ================= INPUT RENDER ================= */

    renderInput(col, value = '') {
        const val = value ?? '';
        const required = col.required ? 'data-required="1"' : '';

        switch (col.type) {

            case 'number':
                return `<input type="number"
                    class="form-control form-control-sm"
                    name="${col.name}"
                    value="${val}"
                    ${required}>`;

            case 'select':
                return `<select class="form-control form-control-sm"
                    name="${col.name}" ${required}>
                    ${(col.options || []).map(o =>
                        `<option value="${o.value}" ${o.value == val ? 'selected' : ''}>${o.label}</option>`
                    ).join('')}
                </select>`;

            case 'checkbox':
                return `<input type="checkbox"
                    name="${col.name}"
                    value="1"
                    ${val ? 'checked' : ''}>`;

            case 'radio':
                return (col.options || []).map(o =>
                    `<label class="me-2">
                        <input type="radio"
                            name="${col.name}"
                            value="${o.value}"
                            ${o.value == val ? 'checked' : ''}>
                        ${o.label}
                    </label>`
                ).join('');

            default:
                return `<input type="text"
                    class="form-control form-control-sm"
                    name="${col.name}"
                    value="${val}"
                    ${required}>`;
        }
    }

    /* ================= VALIDATION ================= */

    validateEditor() {
        let valid = true;

        this.$editorRow.find('[data-required]').each(function () {
            const $el = $(this);
            if (!$el.val()) {
                $el.addClass('is-invalid');
                valid = false;
            } else {
                $el.removeClass('is-invalid');
            }
        });

        if (!valid) {
            alert('Data tidak boleh kosong');
        }

        return valid;
    }

    /* ================= SAVE ================= */

    saveEditor() {
        const data = {};

        this.$editorRow.find('input,select').each(function () {
            if (this.type === 'checkbox') {
                data[this.name] = this.checked ? 1 : 0;
            } else if (this.type === 'radio') {
                if (this.checked) data[this.name] = this.value;
            } else {
                data[this.name] = $(this).val();
            }
        });

        if (this.editIndex !== null) {
            this.rows[this.editIndex] = data;
        } else {
            this.rows.push(data);
        }

        this.closeEditor();
        this.renderTable();
        this.renderHiddenInputs();
    }

    /* ================= RENDER ================= */

    renderTable() {
        const $tbody = this.$table.find('tbody').empty();

        this.rows.forEach(row => {
            const $tr = $('<tr></tr>');
            this.columns.forEach(col => {
                let text = row[col.name] ?? '';
                if (col.type === 'checkbox') {
                    text = text ? '✔' : '';
                }
                $tr.append(`<td>${text}</td>`);
            });
            $tbody.append($tr);
        });
    }

    renderHiddenInputs() {
        this.$table.next('.table-hidden-inputs').remove();

        const $wrap = $('<div class="table-hidden-inputs"></div>');

        this.rows.forEach((row, i) => {
            Object.keys(row).forEach(k => {
                $wrap.append(`
                    <input type="hidden"
                        name="${this.name}[${i}][${k}]"
                        value="${row[k]}">
                `);
            });
        });

        this.$table.after($wrap);
    }
}

/* ================= AUTO INIT ================= */

$(document).on('form:loaded', (e, container) => {
    $(container).find('[data-table-editor]').each(function () {
        new TableEditor(this);
    });
});
