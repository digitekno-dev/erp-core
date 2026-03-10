// reference-manager.js

class ReferenceManager {
    constructor() {
        this.baseURL = $("#web-base-url").val();
        this.bind();
    }

    bind() {
        $(document).on("click", ".btn-ref", (e) => {
            const config = $(e.currentTarget).data("ref-config");
            this.open(config);
        });
    }

      open(config) {
            const modalId = "referenceModal";

            if (!$(`#${modalId}`).length) {
                  $("body").append(`
                  <div class="modal fade" id="${modalId}">
                        <div class="modal-dialog modal-xl">
                              <div class="modal-content">
                              <div class="modal-header">
                                    <h5 class="modal-title"></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>
                              <div class="modal-body"></div>
                              </div>
                        </div>
                  </div>
                  `);
            }

            const modal = $(`#${modalId}`);
            modal.find(".modal-title").text(config.title);
            modal.modal("show");

            window.__LAST_REF_BUTTON_CFG__ = config;
            $.get(this.baseURL + "/" + config.url, (html) => {
                  modal.find(".modal-body").html(html);

                  // INI PANGGIL ENGINE
                  if (window.initReferenceTable) {
                  window.initReferenceTable(modal);
                  }
            });
      }
}

/* =========================================================
   GLOBAL REFERENCE DATATABLE ENGINE (ERP CORE)
========================================================= */
window.ERP_MULTI_REF_BUFFER = window.ERP_MULTI_REF_BUFFER || [];
window.initReferenceTable = function(modal) {

      const cfgEl = modal.find("[data-reference-config]");
      if (!cfgEl.length) return;

      //const cfg = JSON.parse(cfgEl.attr("data-reference-config"));
      const viewCfg = JSON.parse(cfgEl.attr("data-reference-config"));
      const cfg = Object.assign({}, viewCfg, window.__LAST_REF_BUTTON_CFG__);
      const baseURL = $("#web-base-url").val();

      const table = $("#" + cfg.tableId).DataTable({
            serverSide:true,
            processing:true,
            pageLength:10,
            searching:false,
            ajax:(data,cb)=>{
                  $.post(baseURL + '/' + cfg.getDataUrl,{
                  draw:data.draw,
                  start:data.start,
                  length:data.length,
                  search: collectReferenceSearch(cfg.searchId),
                  columns: cfg.columns,
                  _token:getCsrfToken()
                  },cb,'json');
            },
            columns: buildRefColumns(cfg)
      });

      bindReferenceSelect(table,cfg,modal);
};

function buildRefColumns(cfg)
{
    let cols = [];

    // MULTI SELECT → tambah kolom checkbox di depan
    if (cfg.multiple === true) {
        cols.push({
            data: null,
            orderable:false,
            render:(d,t,row)=>`
                <input type="checkbox" class="ref-check" data-id="${row[cfg.valueField]}">
            `
        });
    }

    // Ambil column definition dari view
    cfg.columns.forEach(col => {
        cols.push({
            data: col.data,
            title: col.title || col.data
        });
    });

    return cols;
}

/* ======================================================
   COLLECT SEARCH FROM REFERENCE SEARCH FORM
====================================================== */
function collectReferenceSearch(searchId)
{
    let search = [];
    if (!searchId) return search;

    $("#" + searchId + " input, #" + searchId + " select").each(function () {
        if ($(this).val() !== "") {
            search.push({
                field: $(this).attr("name"),
                value: $(this).val()
            });
        }
    });

    return JSON.stringify(search);
}



/* =========================================================
   Selection Handler (Single / Multi)
========================================================= */

function bindReferenceSelect(table,cfg,modal){
      if (!cfg.multiple) {
            $('#' + cfg.tableId + ' tbody').on('click','tr',function(){
                  const row = table.row(this).data();
                  if(cfg.mode === 'tree'){
                        if(window.menuTree){
                              menuTree.onPick(row, cfg.targetInput);
                              modal.modal('hide');
                        }
                        return; // STOP default fill
                  }

                  if(cfg.mode === 'map'){
                        $(cfg.targetInput).val(row[cfg.valueField]);
                        const disp = document.querySelector('[data-map-display="'+cfg.targetInput.replace('#','')+'"]');

                        if(disp) disp.value = row[cfg.displayField];
                        modal.modal('hide');

                        return;

                  }
                  
                  $(cfg.targetInput).val(row[cfg.valueField]).trigger("change");
                  modal.modal('hide');
            });
      } else {
            // Multi-select with checkbox & save button (optional)
            // MULTI SELECT MODE
            window.ERP_MULTI_REF_BUFFER = [];

            $('#'+cfg.tableId+' tbody').off('change.refmulti')
                  .on('change.refmulti','.ref-check',function(){

                  const id = $(this).data('id');   // ← store_code sekarang, bukan undefined

                  if(this.checked){
                        if(!ERP_MULTI_REF_BUFFER.includes(id)) ERP_MULTI_REF_BUFFER.push(id);
                  }else{
                        ERP_MULTI_REF_BUFFER = ERP_MULTI_REF_BUFFER.filter(v=>v!==id);
                  }
            });

            // Save Mapping
            modal.find(".modal-footer").remove(); // reset
            modal.find(".modal-content").append(`
                  <div class="modal-footer text-end">
                        <button class="btn btn-primary btn-ref-save">Save</button>
                  </div>
            `);

            modal.find(".btn-ref-save").off().on('click',function(){

                  if(!window.ERP_MULTI_REF_BUFFER || !ERP_MULTI_REF_BUFFER.length){
                        return $.alert("Please select at least one item");
                  }

                   const baseURL = $("#web-base-url").val();

                  $.post(baseURL + '/' + cfg.saveUrl, {
                        parent_id: cfg.parentId,
                        values: ERP_MULTI_REF_BUFFER,
                        _token: getCsrfToken()
                  }, function(res){
                        if(res.status){
                              modal.modal('hide');
                              window.ERP_MULTI_REF_BUFFER = [];
                              cfg.onSuccess?.(res);
                        } else {
                              $.alert(res.error||"Save failed");
                        }
                  },'json');
            });
      }
}

$(document).ready(() => {
    window.referenceManager = new ReferenceManager();
});
