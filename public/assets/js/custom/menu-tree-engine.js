class MenuTreeEngine {

    constructor(){
        this.baseURL = $('#web-base-url').val();
        this.bind(document);
    }

    bind(scope){
        $(scope).find('[data-module="menu"]').each((i,root)=>{
            if(root.__menuTreeInit) return;
            root.__menuTreeInit = true;

            this.lockSystemFields(root);
            this.bindParentPicker(root);
        });
    }

    lockSystemFields(root){
        ['digi_menu_id','order_no','level','parent_code','child_code']
        .forEach(n=>{
            const el = root.querySelector(`[name="${n}"]`);
            if(el){
                el.readOnly = true;
                el.classList.add('bg-light');
            }
        });
    }

    bindParentPicker(root){
        const parent = root.querySelector('[name=parent_code]');
        if(!parent) return;

        parent.addEventListener('focus',()=>{
            openReference({
                title:'Select Parent Menu',
                url:'utility/menu/reference',
                mode:'tree'
            });
        });
    }

    /* ========== Auto Generator ========== */

    onPick(row){
        fetch(`${this.baseURL}/utility/menu/generate/${row.child_code}`)
        .then(r=>r.json())
        .then(gen=>{
            this.previewAuto(document.querySelector('[data-form-header]'), gen);
        });
    }

    previewAuto(root, gen){
        root.querySelector('[name=parent_code]').value = gen.parent_code;
        root.querySelector('[name=child_code]').value  = gen.child_code;
        root.querySelector('[name=order_no]').value    = gen.order_no;
        root.querySelector('[name=level]').value       = gen.level;
        root.querySelector('[name=module_group]').value= gen.module_group;
    }
}

/* GLOBAL INIT */
$(document).ready(()=> window.menuTree = new MenuTreeEngine());

window.openReference = function(config){
    if(window.referenceManager){
        referenceManager.open(config);
    } else {
        console.warn('ReferenceManager not ready');
    }
};
