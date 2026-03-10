class DashboardManager {
    constructor() {
        this.tabManager = new DynamicTabManager();
        this.initializeEventListeners();
        this.loadInitialDashboard();
    }

    loadInitialDashboard() {
        // Load first dashboard tab that cannot be closed
        this.tabManager.createTab('Dashboard Kunjungan', '/dashboard/summary-visited', {
            permanent: true
        });
    }

    initializeEventListeners() {
        document.querySelectorAll('.dashboard-stats > div').forEach(card => {
            card.addEventListener('click', () => {
                const type = card.dataset.dashboard;
                switch(type) {
                    case 'kunjungan':
                        this.tabManager.createTab('Dashboard Kunjungan', '/dashboard/summary-visited');
                        break;
                    case 'prosedur':
                        this.tabManager.createTab('Dashboard Prosedur', '/dashboard/summary-icd9');
                        break;
                    case 'penyakit':
                        this.tabManager.createTab('Dashboard Penyakit', '/dashboard/summary-icd10');
                        break;
                    // Add other dashboard types
                }
            });
        });
    }
}

// Initialize dashboard
document.addEventListener('DOMContentLoaded', () => {
    new DashboardManager();
});