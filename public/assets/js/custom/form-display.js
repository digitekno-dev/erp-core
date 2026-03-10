class FormDisplayManager {
      constructor() {
            this.baseURL = $("#web-base-url").val();
            this.tabManager = window.tabManager;
            this.onSuccess = null;

            this.initializeRightForm();
      }

      /* ============================================================
      * INIT RIGHT FORM
      * ============================================================
      */
      initializeRightForm() {
            if ($("#rightFormContainer").length) return;

            $("body").append(`
                  <div class="right-form-overlay"></div>
                  <div class="right-form" id="rightFormContainer">
                  <div class="right-form-header">
                        <h5 class="mb-0"></h5>
                        <button type="button" class="close">&times;</button>
                  </div>
                  <form class="smart-form" novalidate>
                        <div class="right-form-body"></div>
                        <div class="right-form-footer text-end">
                              <button type="button" class="btn btn-secondary" data-action="close">Cancel</button>
                              <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                  </form>
                  </div>
            `);

            this.bindRightFormEvents();
      }

      bindRightFormEvents() {
            $(".right-form-overlay, #rightFormContainer .close, [data-action='close']")
                  .on("click", () => this.closeRightForm());
      }

      /* ============================================================
      * ENTRY POINT
      * ============================================================
      */
      loadForm(options) {
            this.onSuccess = options.onSuccess || null;

            switch (options.mode) {
                  case "modal":
                  this.loadModalForm(options);
                  break;
                  case "right":
                  this.loadRightForm(options);
                  break;
                  default:
                  this.loadTabForm(options);
            }
      }

      /* ============================================================
      * TAB FORM (HEADER + CHILD SEPARATION)
      * ============================================================
      */
      loadTabForm(options) {
            if (!this.tabManager) return;

            this.tabManager.createTab(
                  options.title,
                  options.url,
                  options.data || {},
                  (tabContent) => {
                        this.buildTabForm(tabContent, options)
                  }
            );

            // 🔥 SET CONTEXT FORM DI TAB AKTIF
            const activeTabId = this.tabManager.activeTab;
            if (activeTabId && this.tabManager.tabs.has(activeTabId)) {
                  this.tabManager.tabs.get(activeTabId).formOptions = options;
            }
            
      }

      buildTabForm(tabContent, options) {
            const _token    = getCsrfToken();
            const actionUrl = this.baseURL + options.urlTarget;

            if(options.id){
                  console.log(options.id);
            }

            // ===== ambil elemen view =====
            const header = tabContent.find("[data-form-header]");
            const child  = tabContent.find("[data-form-child]");
            let toolbar  = tabContent.find('.erp-toolbar').detach();  

            if (!header.length) {
                  console.error("data-form-header is required in tab form");
                  return;
            }

            // ===== FORM (HEADER ONLY) =====
            
            const form = $("<form>", {
                  method: "POST",
                  class: "smart-form",
                  action: actionUrl,
                  novalidate: true,
                  id: options?.id || null
            });

            form.append(`<input type="hidden" name="_token" value="${_token}">`);

            form.append(`
                  <div class="sticky-top bg-white border-bottom p-2 d-flex justify-content-end align-items-center gap-2">
                        <button type="submit" class="btn btn-primary">
                        <i class="simple-icon-folder-alt"></i> Save
                        </button>
                  </div>
            `);

            const headerWrapper = $("<div class='p-3'></div>").append(header);
            form.append(headerWrapper);

            // ===== WRAPPER =====
            const wrapper = $("<div class='container-fluid'></div>");
            wrapper.append(form);

            // 🔥 baru masuk toolbar
            if(toolbar.length){
                  form.find(".sticky-top").prepend(toolbar);
                  initERPToolbar(form.find(".sticky-top"));
            }

            // ===== CHILD (DI LUAR FORM) =====
            if (child.length) {
                  const childWrapper = $("<div class='p-3'></div>").append(child);
                  wrapper.append(childWrapper);
            }

            // ===== replace tab content =====
            tabContent.empty().append(wrapper);

            // ===== init =====
            this.initializeFormAjax(form);
            this.initializePlugins(wrapper);

            // contoh event global
            $(document).trigger('form:loaded', [wrapper]);

            // ===== load child view =====
            this.loadChildViewIfAny(wrapper);
      }

      loadChildViewIfAny(container) {
            const el = container.find("[data-child-module-config]");
            if (!el.length) return;

            let config;
            try {
                  config = JSON.parse(el.attr("data-child-module-config"));
            } catch (e) {
                  console.error("Invalid child config", e);
                  return;
            }

            const target = container.find(config.childContainer);
            if (!target.length) {
                  console.warn("Child container not found:", config.childContainer);
                  return;
            }

            this.loadFormChildView(
                  target,
                  config.childUrl,
                  config
            );
      }



      /* ============================================================
      * MODAL FORM (UNCHANGED LOGIC)
      * ============================================================
      */
      loadModalForm(options) {
            // modal logic kamu tetap
            console.log("Modal form OK");
      }

      /* ============================================================
      * RIGHT FORM (UNCHANGED LOGIC)
      * ============================================================
      */
      loadRightForm(options) {
            const rightForm = $("#rightFormContainer");
            rightForm.find("h5").text(options.title);

            $.get(options.url, options.data || {}, (html) => {
                  const form = rightForm.find("form");
                  form.attr("action", this.baseURL + options.urlTarget);
                  form.find(".right-form-body").html(html);

                  this.initializeFormAjax(form);
                  this.initializePlugins(rightForm);
                  this.loadChildViewIfAny(rightForm);

                  $(".right-form-overlay").fadeIn();
                  rightForm.addClass("show");
            });
      }

      closeRightForm() {
            $("#rightFormContainer").removeClass("show");
            $(".right-form-overlay").fadeOut();
      }

      /* ============================================================
      * CHILD VIEW
      * ============================================================
      */
      loadChildViewIfAny(container) {
            const cfgEl = container.find("[data-child-module-config]");
            if (!cfgEl.length) return;

            const cfg = JSON.parse(cfgEl.attr("data-child-module-config"));
            const target = $(cfg.childContainer);

            if (target.length) {

                  if(cfg.requireParent && !cfg.childUrl.match(/\/\d+$/)){
                  $(cfg.childContainer).html(`
                        <div class="alert alert-info">
                              Save parent data first to manage child data.
                        </div>
                  `);
                  return;
                  }
                  this.loadFormChildView(target, cfg.childUrl, cfg);
            }
      }

      loadFormChildView(container, url, options = {}) {

            const preloader = $(`
                  <div class="tab-preloader d-flex align-items-center justify-content-center"
                        style="position:absolute;inset:0;background:rgba(255,255,255,.7);z-index:10">
                        <div class="spinner-border text-primary"></div>
                  </div>
            `);

            container.css("position", "relative").append(preloader);

            $.ajax({
                  url: url,
                  method: "GET",
                  success: (response) => {
                        preloader.remove();

                        if (!response || response.trim() === "") {
                        container.html(`
                              <div class="alert alert-warning">
                                    Child view loaded but empty.
                              </div>
                        `);
                        return;
                        }

                        container.html(response);

                        if (options.useDataTable) {
                              this.initializeChildDataTable(container, options);
                        }

                        this.initializePlugins(container);

                        if (options.reloadOnSuccess) {
                              this.onSuccess = () => table.DataTable().ajax.reload(null,false);
                        }
                       
                  },
                  error: (xhr) => {
                        preloader.remove();

                        let message = "Unknown error";

                        if (xhr.status === 404) {
                        message = "Child URL not found (404)";
                        } else if (xhr.status === 500) {
                        message = "Server error (500)";
                        } else if (xhr.responseText) {
                        message = xhr.responseText;
                        }

                        container.html(`
                        <div class="alert alert-danger">
                              <strong>Error loading child view</strong><br>
                              ${message}<br>
                              <small>${url}</small>
                        </div>
                        `);
                  }
            });
      }

      initializeChildDataTable(container, options) {
            const tableId = options.childTableId;
            if (!tableId) {
                  console.warn("childTableId not defined");
                  return;
            }

            const table = container.find(`#${tableId}`);
            if (!table.length) {
                  console.warn("Child table not found:", tableId);
                  return;
            }

            const baseURL = $('#web-base-url').val();

            console.log("Initializing child data table:", tableId);

            table.DataTable({
                  processing: true,
                  serverSide: true,
                  searching: false,
                  ordering: false,
                  pageLength: 5,
                  responsive: true,
                  destroy: true, // penting saat reload
                  dom: 'lrtip',

                  ajax: (data, callback) => {
                        $.ajax({
                        url: baseURL + '/' + options.childUrlGetData,
                        type: "GET",
                        dataType: "json",
                        data: {
                              start: data.start,
                              length: data.length,
                              draw: data.draw,
                              _token: getCsrfToken()
                        },
                        success: function (res) {
                              callback({
                                    draw: res.draw,
                                    recordsTotal: res.recordsTotal,
                                    recordsFiltered: res.recordsFiltered,
                                    data: res.data,
                              });
                        },
                        error: function () {
                              console.error("Error fetching child data table");
                              callback({
                                    draw: data.draw,
                                    recordsTotal: 0,
                                    recordsFiltered: 0,
                                    data: [],
                              });
                        }
                        });
                  },

                  language: {
                        paginate: {
                        previous: "<i class='simple-icon-arrow-left'></i>",
                        next: "<i class='simple-icon-arrow-right'></i>",
                        },
                        emptyTable: "No location data found",
                        lengthMenu: "Items Per Page _MENU_",
                  }
            });

            setTimeout(() => {
                  const wrap = table.closest('.' + tableId + '_wrapper');
                  wrap.find('.dt-info').wrap('<div class="col-md-6"></div>');
                  wrap.find('.dt-paging').wrap('<div class="col-md-6 text-end"></div>');
                  wrap.children().wrapAll('<div class="row"></div>');
            }, 50);

            const behavior = options.behavior || 'crud';

            table.on('click','tbody tr',function(){
                  table.find('tr').removeClass('row-selected');
                  $(this).addClass('row-selected');
                  window.ERP_SELECTED_ID = $(this).data('id');
            });

            // DOUBLE CLICK (hanya kalau bukan mapping)
            if(behavior !== 'mapping'){
                  table.on('dblclick','tbody tr',function(){
                        window.ERP_SELECTED_ID = $(this).data('id');
                        container.closest('.erp-tab-content')
                              .find('.erp-action[data-action=edit]')
                              .trigger('click');
                  });
            }

      }

      /* ============================================================
      * FORM SUBMIT (AJAX)
      * ============================================================
      */
      initializeFormAjax(form) {
            const self = this;

            // cegah double binding
            form.off("submit.smart-form");

            form.on("submit.smart-form", function (e) {
                  e.preventDefault();

                  /* ===============================
                  * 1️⃣ GLOBAL HOOK (OPTIONAL)
                  * =============================== */
                  if (window.beforeFormSubmit) {
                        if (beforeFormSubmit(form) === false) return;
                  }

                  /* ===============================
                  * 2️⃣ SINGLE FIELD VALIDATION
                  * =============================== */
                  if (window.validateSingleFields) {
                        if (!validateSingleFields(form)) return;
                  }

                  /* ===============================
                  * 3️⃣ PASSWORD VALIDATION (OPTIONAL)
                  * =============================== */
                  if (window.validatePassword) {
                        const hasPassword = form.find("[data-password]").length > 0;

                        if (hasPassword) {
                        if (!validatePassword("#password", "#password_confirm")) return;
                        }
                  }

                  /* ===============================
                  * 4️⃣ CONFIRMATION
                  * =============================== */
                  $.confirm({
                        title: '<font color="#5bc0de">Confirmation</font>',
                        content: 'Are you sure this data is correct?',
                        buttons: {
                        confirm: {
                              btnClass: 'btn-blue',
                              action: function () {

                                    const formData = new FormData(form[0]);
                                    showLoader?.();

                                    $.ajax({
                                    url: form.attr("action"),
                                    type: "POST",
                                    data: formData,
                                    processData: false,
                                    contentType: false,
                                    success: function (res) {
                                          hideLoader?.();
                                          console.log(res);
                                          if (res.status) {
                                                $.notify(
                                                      { icon: 'glyphicon glyphicon-star', message: res.message },
                                                      { type: "success" }
                                                );

                                                const modeInput = form.find('[name=mode]');
                                                const currentMode = modeInput.val();

                                                // ===============================
                                                // NEW → SWITCH TO EDIT (TAB MODE)
                                                // ===============================
                                                if (currentMode === 'new' && res.id && window.tabManager) {

                                                     const currentUrl = tabManager.getActiveTabUrl();
                                                      // contoh currentUrl: /master/user/add

                                                     const editUrl = currentUrl.replace(/\/add$/, '/edit/' + res.id);

                                                      // reload tab ke edit mode
                                                      tabManager.reloadActiveTab(editUrl);

                                                      return;
                                                }

                                                if (self.onSuccess) {
                                                      self.onSuccess(res);
                                                }

                                                if (self.onSuccess) {
                                                      self.onSuccess(res);
                                                }
                                          } else {
                                                $.notify(
                                                { message: res.error || "Submit failed" },
                                                { type: "danger" }
                                                );
                                          }
                                    },
                                    error: function () {
                                          hideLoader?.();
                                          $.alert("Server Error");
                                    }
                                    });
                              }
                        },
                        cancel: {
                              btnClass: 'btn-red'
                        }
                        }
                  });
            });
      }



      /* ============================================================
      * PLUGINS
      * ============================================================
      */
      initializePlugins(container) {
            container.find(".select2").select2({ width: "100%" });
            container.find(".datepicker").datepicker({ autoclose: true });
      }

      initializeFormDataTable(table, options) {
            table.DataTable({
                  processing: true,
                  serverSide: true,
                  ajax: this.baseURL + options.childUrlGetData,
                  columnDefs: options.columnDefs || []
            });
      }
}

/* ============================================================
 * INIT
 * ============================================================
 */
$(document).ready(() => {
    window.formDisplay = new FormDisplayManager();
});
