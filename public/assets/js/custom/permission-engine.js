class PermissionEngineManager {

      constructor(){
            this.baseURL = $('#web-base-url').val();
            this.buffer = { 
                  master:'', trans:'', report:'', other:'', general: null // special buffer
            };
            this.bind(document);

             // observe injection by FormDisplay
            const obs = new MutationObserver(()=>{
                  const root = document.querySelector('[data-permission-root]');
                  if(root){
                        this.bind(root);
                        this.bindGeneral(root);
                        obs.disconnect();
                  }
            });

            obs.observe(document.body, { childList:true, subtree:true });

            // still rebind when tab switched
            $(document).on('shown.bs.tab', e=>{
                  const pane = document.querySelector(e.target.getAttribute('href'));
                  if(pane) {
                        this.bind(pane);
                        this.bindGeneral(document);
                  }
            });
      }

      /* ================= GENERAL TAB ================= */

      bindGeneral(scope){

            const box = scope.querySelector('[data-general-form]');
            if(!box || box.__genInit) return;
            box.__genInit = true;

           this.job = box.dataset.role || $('#role_code').val();
            this.loadGeneral(box);
      }


      loadGeneral(root){
            // preload
            fetch(this.baseURL+'/master/role/perm-general/'+this.role)
            .then(r=>r.json())
            .then(row=>{
                  this._generalBaseline = {};
                  Object.keys(row).forEach(k=>{
                        this._generalBaseline[k] = row[k];
                        const el = root.querySelector(`[name="${k}"]`);
                        if(el) el.checked = row[k]==='Y';
                  });
            });
      }

      stageGeneral(){
            const root = document.querySelector('[data-general-form]');
            if(!root || !this._generalBaseline) return;

            let data = {};
            let changed = false;
            root.querySelectorAll('input[type=checkbox]').forEach(cb=>{
                  const v = cb.checked ? 'Y':'N';
                  const base = this._generalBaseline[cb.name] || 'N';

                  if(v !== base){
                        data[cb.name] = v;
                        changed = true;
                  }
            });

            this.buffer.general = changed ? data : null;
      }

      /* ================= ACCESS TAB ================= */

      bind(scope){
            $(scope).find('[data-permission-form]').each((i,root)=>{
                  if(root.__permInit) return;
                  root.__permInit = true;

                  this.role = root.dataset.role || $('#role_code').val(); 

                  const grp = root.dataset.group;

                  this.loadGroup(root, grp, `#tblPerm${grp.charAt(0).toUpperCase()+grp.slice(1)}`);

                  this.hookForm();
            });
      }

      loadGroup(root, grp, tableId){
            const table = root.querySelector(tableId);
            if(!table) return;

            fetch(`${this.baseURL}/master/role/perm/${grp}/${this.role}`)
            .then(r=>r.json())
            .then(rows=>{
                  this.renderGroupTable(table, rows);
            });
      }

      renderGroupTable(table, rows){
            let html = `
            <thead class="table-light">
            <tr>
                  <th>Menu</th>
                  <th>Add</th><th>Edit</th><th>Delete</th>
                  <th>View</th><th>Query</th><th>Print</th>
                  <th>Confirm</th><th>Cancel</th><th>GL</th><th>Close</th>
            </tr>
            </thead><tbody>`;

            rows.forEach(r=>{
                  if(r.type==='group'){
                  html += `<tr class="table-secondary"><td colspan="11"><b>${r.text}</b></td></tr>`;
                  }
                  else if(r.type==='sub'){
                  html += `<tr class="table-light"><td colspan="11"><i>${r.text}</i></td></tr>`;
                  }
                  else {
                  html += `<tr>
                        <td>${r.label}</td>
                        ${this.chk(r,'is')}
                        ${this.chk(r,'us')}
                        ${this.chk(r,'d')}
                        ${this.chk(r,'w')}
                        ${this.chk(r,'qr')}
                        ${this.chk(r,'pvxf')}
                        ${this.chk(r,'m')}
                        ${this.chk(r,'c')}
                        ${this.chk(r,'g')}
                        ${this.chk(r,'e')}
                  </tr>`;
                  }
            });

            html += '</tbody>';
            table.innerHTML = html;
      }

      chk(r,code){
            const on = (r.privillages||'').includes(code) ? 'checked':'';
            return `<td class="text-center">
                  <input type="checkbox" class="perm"
                  data-mid="${r.id}" data-code="${code}" ${on}>
            </td>`;
      }

      /* ================= STAGING ================= */

      stage(tab){
            let out = [];
            document.querySelectorAll(tab+' tbody tr').forEach(tr=>{
                  const first = tr.querySelector('.perm');
                  if(!first) return;

                  const mid = first.dataset.mid;
                  let privs = '';
                  tr.querySelectorAll('.perm:checked').forEach(cb=>{
                        privs += cb.dataset.code;
                  });
                  out.push(mid+'-1-'+privs);
            });
            return out.join('.');
      }

      saveMaster(){
            this.buffer.master = this.stage('#tblPermMaster');
            $.notify('Master staged', 'success');
      }

      saveTrans(){
            this.buffer.trans = this.stage('#tblPermTrans');
            $.notify('Transaction staged', 'success');
      }
      saveReport(){
            this.buffer.report = this.stage('#tblPermReport');
            $.notify('Reporting staged', 'success');
      }
      saveUtility(){
            this.buffer.other = this.stage('#tblPermUtility');
            $.notify('Other staged', 'success');
      }

      /* ================= COMMIT ALL ================= */

      commitAll(){
            showLoader?.();

            let didSomething = false;

            // MENU PERMISSION
            const payload = Object.values(this.buffer)
                              .filter(v=> typeof v === 'string' && v.length)
                              .join('.');

            if(payload){
                  didSomething = true;
                  $.post(this.baseURL+'/master/role/perm/apply',{
                        role_code:this.role,
                        payload:payload,
                        _token:getCsrfToken()
                  });
            }

            // GENERAL
            if(this.buffer.general){
                  didSomething = true;
                  
                  $.post(this.baseURL+'/master/role/perm-general/save',{
                        job_code:this.job,
                        ...this.buffer.general,
                        _token:getCsrfToken()
                  });
            }

            hideLoader?.();

            if(!didSomething){
                  return $.notify({
                        message: "Nothing to save"
                  },{
                        type: "warning"
                  });
            }

            $.notify({
                  message: "Permission updated"
            },{
                  type: "success"
            });

      }

      /* ================= FORM INTERCEPT ================= */

      hookForm(){
            const tryHook = () => {
                  const form = document.getElementById('RoleAccess');
                  if(!form) return false;

                  // STOP default submit
                  form.addEventListener('submit', e=>{
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        this.commitAll();
                        return false;
                  });

                  // Replace save click
                  $(form).find('button[type=submit]').off('click').on('click', e=>{
                        e.preventDefault();
                        this.commitAll();
                  });

                  return true;
            };

            // try immediately
            if(tryHook()) return;

            // else observe until FormDisplay renders
            const obs = new MutationObserver(() => {
                  if(tryHook()) obs.disconnect();
            });

            obs.observe(document.body, { childList:true, subtree:true });
      }

}

/* GLOBAL INIT */
$(document).ready(()=>{
    window.permissionEngine = new PermissionEngineManager();
});

$(document).on('change','[data-general-form] input',()=>{
    permissionEngine.stageGeneral();
});
