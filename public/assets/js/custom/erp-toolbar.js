/* =========================================================
   ERP GLOBAL ACTION ENGINE
   SonnyF ERP Core
========================================================= */

const ERP_ACTIONS = {
    // LIST MODE
    new:       {icon:'plus',         need:'i',  mode:'list'},
    edit:      {icon:'pencil',       need:'u',  mode:'list'},
    delete:    {icon:'trash',        need:'d',  mode:'list'},
    duplicate: {icon:'copy',         need:'i',  mode:'list'},
    show:      {icon:'search',       need:'qr', mode:'list'},
    preview:       {icon:'file-pdf',     need:'f',  mode:'list'},
    excel:     {icon:'file-excel',   need:'x',  mode:'list'},

    // FORM MODE
    save:      {icon:'save',         need:'u',  mode:'form'},
    confirm:   {icon:'check',        need:'m',  mode:'form', from:['O']},
    approve:   {icon:'check2',       need:'a',  mode:'form', from:['C']},
    reopen:    {icon:'arrow-repeat', need:'o',  mode:'form', from:['C','A']},
    close:     {icon:'lock',         need:'e',  mode:'form', from:['A']},
    pdf:       {icon:'file-pdf',     need:'f',  mode:'form'},
};


/* =========================================================
   ERP TOOLBAR (CONFIG DRIVEN)
========================================================= */

class ERPToolbar {

    constructor(container){
        this.el     = container;
        this.mode   = container.dataset.mode || 'list';
        this.privs  = container.dataset.privs || '';
        this.status = container.dataset.status || 'O';
        this.actions= JSON.parse(container.dataset.actions || '{}');
        this.render();
    }

      render(){
            const extra = this.el.querySelector('[data-toolbar-extra]');
            this.el.innerHTML = '';
                  if(extra) this.el.appendChild(extra);

            Object.entries(this.actions).forEach(([act,url])=>{
                  const def = ERP_ACTIONS[act];
                  if(!def) return;
                  if(def.mode !== this.mode) return;
                  if(!this.privs.includes(def.need)) return;
                  if(def.from && !def.from.includes(this.status)) return;

                  this.el.insertAdjacentHTML('beforeend',`
                  <button class="btn btn-sm btn-outline-primary erp-action"
                              data-action="${act}"
                              data-url="${url}">
                        <i class="fa fa-${def.icon}"></i> ${act.toUpperCase()}
                  </button>
                  `);
            });
      }
}


/* =========================================================
   AUTO INIT (SAFE FOR AJAX / TABS)
========================================================= */
window.initERPToolbar = function(scope = document){
    $(scope).find('.erp-toolbar').each(function(){
        if(!this.__erpInit){
            this.__erpInit = true;
            new ERPToolbar(this);
        }
    });
};


/* =========================================================
   GLOBAL ACTION ROUTER (MODULE FREE)
========================================================= */

$(document).on("click",".erp-action",function(){

    const btn = $(this);
    const act = btn.data("action");
    let  url  = btn.data("url");

    const toolbar = $(".erp-toolbar:visible").first();
    if (!toolbar.length) return;
    const module = toolbar.attr("data-module") || '';

    const id = window.ERP_SELECTED_ID;

    if(url && url.includes('{id}') && id){
        url = url.replace('{id}', id);
    }

    if(url.includes('{id}') && !id){
        return $.alert("Please select a row first.");
    }

    // FORM OPENERS
    if(act === 'new'){
        return formDisplay.loadForm({
            title:ucwords("New " + module),
            url:url,
            urlTarget:url.replace('/add','/save')
        });
    }

    if(act === 'edit'){
        return formDisplay.loadForm({
            title:ucwords("Edit " + module),
            url:url,
            urlTarget:url.replace(/\/edit\/\d+$/, '/save')
        });
    }

    //specific for job access
    if(act === 'perm'){
        return formDisplay.loadForm({
            title:ucwords("Access " + module),
            url:url,
            id:'RoleAccess',
            urlTarget:url.replace(/\/edit\/\d+$/,'/save')
        });
    }

    // STATUS / DELETE / EXPORT
    $.confirm({
        title:'Confirmation',
        content:'Execute '+act.toUpperCase()+' ?',
        buttons:{
            yes:function(){
                $.post(url, {_token:$('input[name=_token]').val()}, function(res){
                    if(res.status){
                        DynamicTabManager.reloadActiveTab();
                    }
                },'json');
            },
            no:function(){}
        }
    });
});
