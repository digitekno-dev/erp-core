class ChildViewLoader {
    constructor() {
        this.childViewContainer = null;
        this.currentUrl = null;
        this.isDataTable = false;
        this.dataTable = null;
        this.bindEvents();
    }

    initialize(containerId) {
        this.childViewContainer = document.getElementById(containerId);
        
        if (!this.childViewContainer) {
            console.error(`Container with ID ${containerId} not found`);
            return;
        }
    }

    loadChildView() {
        if (!this.currentUrl || !this.childViewContainer) return;

        // Show loading indicator
        this.childViewContainer.innerHTML = '<div class="text-center p-3"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>';

        $.ajax({
            url: this.currentUrl,
            method: 'GET',
            success: (response) => {
                this.childViewContainer.innerHTML = response;
                this.initializeChildView();
            },
            error: (xhr, status, error) => {
                this.childViewContainer.innerHTML = `<div class="alert alert-danger">Error loading content: ${error}</div>`;
            }
        });
    }

    initializeChildView() {
        if (this.isDataTable) {
            this.initializeDataTable();
        }

        // Initialize any form plugins if present
        if (typeof FormDisplayManager !== 'undefined') {
            const formManager = new FormDisplayManager();
            formManager.initializePlugins();
        }

        // Bind any additional events for the child view
        this.bindChildViewEvents();
    }

    initializeDataTable() {
        const table = this.childViewContainer.querySelector('table');
        if (!table) return;

        // Destroy existing DataTable if any
        if (this.dataTable) {
            this.dataTable.destroy();
        }

        // Initialize DataTable with default configuration
        this.dataTable = $(table).DataTable({
            responsive: true,
            processing: true,
            pageLength: 10,
            language: {
                processing: '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>'
            }
        });
    }

    bindChildViewEvents() {
        // Add event listeners for child view elements
        $(this.childViewContainer).on('click', '[data-action]', (e) => {
            const action = e.currentTarget.dataset.action;
            const url = e.currentTarget.dataset.url;

            switch(action) {
                case 'reload':
                    this.loadChildView();
                    break;
                case 'load-url':
                    if (url) {
                        this.loadView(url, e.currentTarget.dataset.useDataTable === 'true');
                    }
                    break;
            }
        });
    }

    bindEvents() {
        // Listen for child view load triggers
        $(document).on('click', '[data-child-view="load"]', (e) => {
            const trigger = e.currentTarget;
            const url = trigger.dataset.url;
            const useDataTable = trigger.dataset.useDatatable === 'true';
            
            if (url) {
                this.loadView(url, useDataTable);
            }
        });

        // Global event listeners
        $(document).on('child-view:reload', () => {
            this.loadChildView();
        });
    }

    loadView(url, useDataTable = false) {
        this.currentUrl = url;
        this.isDataTable = useDataTable;
        this.loadChildView();
    }

    refresh() {
        this.loadChildView();
    }
}

// Initialize as a global object
window.childViewLoader = new ChildViewLoader();