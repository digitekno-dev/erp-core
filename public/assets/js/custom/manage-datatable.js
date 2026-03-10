class ModuleTableManager {
    constructor(config) {
        this.config = {
            tableId: "data-table",
            orderingList: [], // Empty array by default
            formId: "dataForm",
            modalId: "dataFormModal",
            searchId: "dataSearch",
            addButtonId: "addData",
            approveButtonId: "approveData",
            cancelButtonId: "cancelData",
            closeButtonId: "closeData",
            reOpenButtonId: "reOpenData",
            confirmButtonId: "confirmData",
            editButtonClass: "edit-data",
            deleteButtonClass: "delete-data",
            accessButtonClass: "access-data",
            getDataUrl: "/get-data",
            addUrl: "/add",
            editUrl: "/edit",
            deleteUrl: "/delete",
            accessUrl: "/access",
            saveUrl: "/save",
            saveAccessUrl: "/save-access",
            formDisplayMode: "right",
            modalSize: "md",
            tableContainer: null,
            columnDefs: [], // Empty array for column definitions
            ...config,
        };

        this.direction = "ltr";

        this.responsiveHelper = undefined;
        this.breakpointDefinition = {
            tablet: 1024,
            phone: 480,
        };
        this.baseURL = $("#web-base-url").val();
        this.formDisplayManager = new FormDisplayManager();
        this.initializeDataTable();
        this.bindEvents();
        this.initializePlugins();
    }

      initializeDataTable() {
            if (!jQuery.fn.DataTable) return;

            const tableElement = this.config.tableContainer
                  ? this.config.tableContainer.find(`#${this.config.tableId}`)
                  : $(`#${this.config.tableId}`);

                  console.log(tableElement);

            if ($.fn.DataTable.isDataTable(tableElement)) {
                  tableElement.DataTable().destroy();
            }

            // ColumnDefs combine default and config
            const defaultColumnDefs = [
                  { className: "dt-center", targets: [0] },
                  { className: "dt-head-center", targets: [0] },
            ];

            const columnDefs = [...defaultColumnDefs, ...this.config.columnDefs];

            this.dataTable = tableElement.DataTable({
                  processing: true,
                  serverSide: true,
                  searching: false,
                  ordering: false,
                  pageLength: 10,
                  stateSave: true,
                  stateDuration: 7200,
                  responsive: true,
                  scrollX: true,
                  autoWidth:false,
                  ajax: (data, callback) => {
                        let search = [];
                        const searchId = this.config.tableId + "Search";

                        $(`form#${searchId} input, form#${searchId} select`).each(function () {
                        if ($(this).val() !== "") {
                              search.push({
                                    field: $(this).attr("name"),
                                    value: $(this).val(),
                              });
                        }
                        });

                        // kirim ke controller CI4
                        $.ajax({
                        url: this.baseURL + this.config.getDataUrl,
                        type: "POST",
                        dataType: "json",
                        data: {
                              start: data.start,
                              length: data.length,
                              draw: data.draw,
                              search: JSON.stringify(search),
                              _token: getCsrfToken()
                        },
                        success: function (response) {
                              callback({
                                    draw: data.draw,
                                    recordsTotal: response.recordsTotal,
                                    recordsFiltered: response.recordsFiltered,
                                    data: response.data
                              });
                        }
                        });
                  },

                  columnDefs: columnDefs,

                  language: {
                        paginate: {
                        previous: "<i class='simple-icon-arrow-left'></i>",
                        next: "<i class='simple-icon-arrow-right'></i>",
                        },
                        searchPlaceholder: "Search...",
                        lengthMenu: "Items Per Page _MENU_",
                  }
            });

            tableElement.data("dataTableInstance", this.dataTable);
            return this.dataTable;
            }


    // Add new method to initialize all plugins
    initializePlugins() {
        this.initializeSelect2();
        this.initializeDatePicker();
        this.initializeTimePicker();
        this.initializeInputMask();
        this.initializeTooltips();
    }

    // Initialize Select2
    initializeSelect2() {
        const container = this.config.tableContainer || document;
        $(container)
            .find(".select2-single, .select2-multiple")
            .each(function () {
                if (!$(this).data("select2")) {
                    $(this).select2({
                        theme: "bootstrap",
                        dir: this.direction,
                        placeholder: "",
                        maximumSelectionSize: 6,
                        containerCssClass: ":all:",
                        dropdownParent: $(this).closest(".modal").length
                            ? $(this).closest(".modal")
                            : $(document.body),
                    });
                }
            });
    }

    // Initialize DatePicker
    initializeDatePicker() {
        const container = this.config.tableContainer || document;
        $(container)
            .find(".datepicker")
            .each(function () {
                if (!$(this).data("datepicker")) {
                    $(this).datepicker({
                        autoclose: true,
                        todayHighlight: true,
                        format: "yyyy-mm-dd",
                    });
                }
            });
    }

    // Initialize TimePicker
    initializeTimePicker() {
        const container = this.config.tableContainer || document;
        $(container)
            .find(".timepicker")
            .each(function () {
                if (!$(this).data("timepicker")) {
                    $(this).timepicker({
                        showSeconds: true,
                        showMeridian: false,
                        defaultTime: false,
                    });
                }
            });
    }

    // Initialize Input Masks
    initializeInputMask() {
        const container = this.config.tableContainer || document;
        $(container)
            .find("[data-inputmask]")
            .each(function () {
                if (!$(this).data("inputmaskInstance")) {
                    $(this).inputmask();
                }
            });
    }

    // Initialize Tooltips
    initializeTooltips() {
        const container = this.config.tableContainer || document;
        $(container).find('[data-bs-toggle="tooltip"]').tooltip();
    }

    // Modify the existing loadTabContent method to reinitialize plugins after content load
    bindEvents() {
        const container = this.config.tableContainer || $(document);

        // Bind search event using the stored instance
        container.find(`#${this.config.searchId}`).on("click", (e) => {
            e.preventDefault();
            const tableElement = this.config.tableContainer
                ? this.config.tableContainer.find(`#${this.config.tableId}`)
                : $(`#${this.config.tableId}`);
            if ($.fn.DataTable.isDataTable(tableElement)) {
                tableElement.DataTable().draw();
            } else {
                $.alert({
                    title: '<font color="#ff0000">Warning...!!</font>',
                    content: '<font color="#ff0000">If searching not proccessing, Please close this tab and again</font>',
                    cancelButton: 'OK',
                    cancelButtonClass: 'btn-danger',
                });
            }
        });

        container.find(`#${this.config.addButtonId}`).on("click", (e) => {
            e.preventDefault();

            const tableElement = this.config.tableContainer
                ? this.config.tableContainer.find(`#${this.config.tableId}`)
                : $(`#${this.config.tableId}`);

            this.formDisplayManager.loadForm({
                url: this.baseURL + `${this.config.addUrl}`,
                title: `Add ${this.config.moduleTextName}`,
                mode: this.config.formDisplayMode,
                modalSize: this.config.modalSize,
                urlTarget: this.config.saveUrl,
                onSuccess: () => {
                    if ($.fn.DataTable.isDataTable(tableElement)) {
                        tableElement.DataTable().draw();
                    }
                    this.initializePlugins(); // Reinitialize plugins after form load
                },
            });
        });

        container.on("click", `.${this.config.editButtonClass}`, (e) => {
            e.preventDefault();
            const id = $(e.currentTarget).data("id");
            const tableElement = this.config.tableContainer
                ? this.config.tableContainer.find(`#${this.config.tableId}`)
                : $(`#${this.config.tableId}`);

            this.formDisplayManager.loadForm({
                url: this.baseURL + this.config.editUrl + "/" + id,
                title: `Edit ${this.config.moduleTextName}`,
                mode: this.config.formDisplayMode,
                modalSize: this.config.modalSize,
                urlTarget: this.config.saveUrl,
                onSuccess: () => {
                    if ($.fn.DataTable.isDataTable(tableElement)) {
                        tableElement.DataTable().draw();
                    }
                    this.initializePlugins(); // Reinitialize plugins after form load
                },
            });
        });

        container.on("click", `.${this.config.accessButtonClass}`, (e) => {
            e.preventDefault();
            const id = $(e.currentTarget).data("id");
            const tableElement = this.config.tableContainer
                ? this.config.tableContainer.find(`#${this.config.tableId}`)
                : $(`#${this.config.tableId}`);

            this.formDisplayManager.loadForm({
                url: this.baseURL + this.config.accessUrl + "/" + id,
                title: `Access ${this.config.moduleTextName}`,
                mode: this.config.formDisplayMode,
                modalSize: this.config.modalSize,
                urlTarget: this.config.saveAccessUrl,
                onSuccess: () => {
                    if ($.fn.DataTable.isDataTable(tableElement)) {
                        tableElement.DataTable().draw();
                    }
                    this.initializePlugins(); // Reinitialize plugins after form load
                },
            });
        });

        // Existing delete event binding
        container.on("click", `.${this.config.deleteButtonClass}`, (e) => {
            e.preventDefault();
            const id = $(e.currentTarget).data("id");
            this.confirmDelete(id);
        });
    }
}

window.ERP_SELECTED_ID = null;

$(document).on("dblclick", "table.dataTable tbody tr", function () {

    const table = $(this).closest("table").DataTable();
    const row   = table.row(this).data();
    if (!row) return;

    const id = row.id || this.id?.replace('row_','');
    if (!id) return;

    const toolbar = $(".erp-toolbar:visible").first();
    if (!toolbar.length) return;

    const cfg = JSON.parse(toolbar.attr("data-actions") || '{}');
    const privs = toolbar.attr("data-privs") || '';
    const module = toolbar.attr("data-module") || '';

    // EDIT
      if (cfg.edit && privs.includes('u')) {
            const url = cfg.edit.replace('{id}', id);
            const urlTarget = url.replace(/\/edit\/\d+$/, '/save');
            return formDisplay.loadForm({
                  title: ucwords("Edit " + module),
                  url: url,
                  urlTarget: urlTarget
            });
      }

    // VIEW (fallback)
    if (cfg.view && privs.includes('w')) {
        return formDisplay.loadForm({
            title: ucwords("View " + module),
            url: cfg.view.replace('{id}', id),
            urlTarget: null
        });
    }

    $.alert("You don't have access to open this form.");
});

$(document).on("click", "table.dataTable tbody tr", function () {
      const table = $(this).closest("table").DataTable();
      const row   = table.row(this).data();
      if (!row) return;

      // clear old selection
      table.$('tr.erp-selected').removeClass('erp-selected');

      // set new
      $(this).addClass('erp-selected');

      window.ERP_SELECTED_ID = row.id || this.id?.replace('row_','');
});

