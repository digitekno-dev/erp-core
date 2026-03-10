class ReferenceFormManager {
    constructor(container) {
        this.container = $(container);
        this.table = this.container.find('#refDataTable');
        this.tbody = this.table.find('tbody');

        this.rows = window.__REF_DATA__ || [];
        this.selectedIndex = null;
        this.editIndex = null;

        this.bindEvents();
        this.render();
    }

    bindEvents() {
        this.container.on('click', '#btnAddRef', () => this.addNew());
        this.container.on('click', '#btnEditRef', () => this.editSelected());
        this.container.on('click', '#btnDeleteRef', () => this.deleteSelected());

        this.container.on('click', '#refDataTable tbody tr', e => {
            this.selectRow($(e.currentTarget));
        });

        this.container.on('click', '#btnSaveRefRow', () => this.saveEditor());
        this.container.on('click', '#btnCancelRefRow', () => this.hideEditor());
    }

    /* ---------- table ---------- */

    render() {
        this.tbody.empty();

        this.rows.forEach((row, index) => {
            const tr = $(`
                <tr data-index="${index}">
                    <td>${row.ref_code}</td>
                    <td>${row.ref_label}</td>
                    <td class="text-center">${row.ref_order}</td>
                </tr>
            `);

            if (index === this.selectedIndex) {
                tr.addClass('table-active');
            }

            this.tbody.append(tr);
        });
    }

    selectRow(tr) {
        this.selectedIndex = parseInt(tr.data('index'));
        this.render();
    }

    /* ---------- actions ---------- */

    addNew() {
        this.editIndex = null;
        this.showEditor();
    }

    editSelected() {
        if (this.selectedIndex === null) {
            $.alert('Please select a row first');
            return;
        }

        this.editIndex = this.selectedIndex;
        this.showEditor(this.rows[this.selectedIndex]);
    }

    deleteSelected() {
        if (this.selectedIndex === null) {
            $.alert('Please select a row to delete');
            return;
        }

        $.confirm({
            title: 'Confirmation',
            content: 'Delete selected reference?',
            buttons: {
                confirm: () => {
                    this.rows.splice(this.selectedIndex, 1);
                    this.selectedIndex = null;
                    this.render();
                },
                cancel: () => {}
            }
        });
    }

    /* ---------- editor ---------- */

    showEditor(data = {}) {
        const editor = this.container.find('#refEditor');
        editor.removeClass('d-none');

        editor.find('[name=ref_code]').val(data.ref_code || '');
        editor.find('[name=ref_label]').val(data.ref_label || '');
        editor.find('[name=ref_order]').val(data.ref_order || '');
    }

    hideEditor() {
        this.container.find('#refEditor').addClass('d-none');
        this.editIndex = null;
    }

    saveEditor() {
        const editor = this.container.find('#refEditor');

        const data = {
            ref_code: editor.find('[name=ref_code]').val(),
            ref_label: editor.find('[name=ref_label]').val(),
            ref_order: editor.find('[name=ref_order]').val()
        };

        if (!data.ref_code || !data.ref_label) {
            $.alert('Ref Code & Label are required');
            return;
        }

        if (this.editIndex !== null) {
            this.rows[this.editIndex] = data;
        } else {
            this.rows.push(data);
        }

        this.hideEditor();
        this.render();
    }
}

/* auto init (form-display friendly) */
$(document).on('form:loaded', (e, container) => {
    if ($(container).find('#refDataTable').length) {
        window.referenceForm = new ReferenceFormManager(container);
    }
});
