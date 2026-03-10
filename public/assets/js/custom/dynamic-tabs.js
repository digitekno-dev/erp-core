class DynamicTabManager {
    constructor() {
        this.maxTabs = 10;
        this.tabCounter = 0;
        this.tabs = new Map();
        this.moduleManagers = new Map();
        this.activeTab = null;
        this.otherTabsMenu = null;

        // Initialize tab container
        this.tabContainer = $("#dynamic-tab-container");
        this.contentContainer = $("#dynamic-tab-content");

        this.initOtherTabsMenu();
        this.bindEvents();

        // Create default home tab
        this.createHomeTab();
    }

    // Add new method for creating home tab
    createHomeTab() {
        const baseURL = $("#web-base-url").val();
        const tabId = "tab-home";
        this.tabCounter++; // Increment counter for subsequent tabs

        // Create home tab without close button
        const tabElement = $("<li>", {
            class: "nav-item",
            html: `
                <a class="nav-link" id="${tabId}-tab" data-bs-toggle="tab" href="#${tabId}-content">
                    Home
                </a>
            `,
        });

        const contentElement = $("<div>", {
            class: "tab-pane fade",
            id: `${tabId}-content`,
        });

        // Append elements to containers
        this.tabContainer.append(tabElement);
        this.contentContainer.append(contentElement);

        // Store tab info
        this.tabs.set(tabId, {
            id: tabId,
            title: "Home/Dashboard",
            url: baseURL + "/dashboard", // Your Laravel dashboard route
            element: tabElement,
            content: contentElement,
            isHome: true, // Flag to identify home tab
        });

        // Load the content from Laravel view
        this.loadTabContent(tabId, baseURL + "/dashboard", {}, null);

        // Activate home tab
        this.activateTab(tabId);
    }

      // Modify closeTab method to prevent closing home tab
      
      closeTab(tabId) {
            const tab = this.tabs.get(tabId);
            if (!tab || tab.isHome) return;

            let nextTabId = null;

            // Ambil urutan tab dari Map
            const tabIds = Array.from(this.tabs.keys());
            const currentIndex = tabIds.indexOf(tabId);

            // Jika tab yang ditutup adalah tab aktif
            if (this.activeTab === tabId) {

                  if (currentIndex > 0) {
                        nextTabId = tabIds[currentIndex - 1];
                  } else if (currentIndex < tabIds.length - 1) {
                        nextTabId = tabIds[currentIndex + 1];
                  }

                  // 🔑 NORMALISASI STATE
                  this.activeTab = null;
            }

            // Hapus tab DOM & state
            tab.element.remove();
            tab.content.remove();
            this.tabs.delete(tabId);

            // Aktifkan tab berikutnya
            if (nextTabId && this.tabs.has(nextTabId)) {
                  this.activateTab(nextTabId);
            } else {
                  this.activateTab("tab-home");
            }

            this.manageTabVisibility();
      }



    initOtherTabsMenu() {
        // Create dropdown for overflow tabs
        this.otherTabsMenu = $("<div>", {
            class: "dropdown d-none ms-2",
            html: `
                    <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    More Tabs
                    </button>
                    <ul class="dropdown-menu"></ul>
            `,
        }).insertAfter(this.tabContainer);
    }

    createTab(title, url, data = {}, callback = null) {
        const tabId = "tab-" + ++this.tabCounter;
        
        // Check if tab with same URL already exists
        const existingTab = this.findTabByUrl(url);
        if (existingTab) {
            this.activateTab(existingTab);
            return;
      }

        // Create new tab
        const tabElement = $("<li>", {
            class: "nav-item",
            html: `
                        <a class="nav-link" id="${tabId}-tab" data-bs-toggle="tab" href="#${tabId}-content">
                              <span class="tab-title">${title}</span>
                              <span class="ms-2 close-tab">&times;</span>
                        </a>
                `,
        });

        const contentElement = $("<div>", {
            class: "tab-pane fade",
            id: `${tabId}-content`,
        });

        // Append elements to containers
        this.tabContainer.append(tabElement);
        this.contentContainer.append(contentElement);

        // Store tab info
        this.tabs.set(tabId, {
            id: tabId,
            title: title,
            url: url,
            element: tabElement,
            content: contentElement,
            formOptions: null
        });

        // Activate new tab
        this.activateTab(tabId);
        // Pass the callback to loadTabContent
        this.loadTabContent(tabId, url, data, callback);

        // Manage tab visibility
        this.manageTabVisibility();
    }

    loadTabContent(tabId, url, data, callback = null) {
        const tab = this.tabs.get(tabId);
        if (!tab) return;

        // Create and show preloader
        const preloader = $("<div>", {
            class: "tab-preloader",
            html: '<div class="spinner"></div>',
        });

        // Add preloader only to the content area
        tab.content.css("position", "relative").append(preloader);

        // First ensure tab is visible
        tab.content.addClass("show active");
        tab.element.find(".nav-link").addClass("active");

        $.ajax({
            url: url,
            data: data,
            method: "GET",
            success: (response) => {
                const tabContent = tab.content;
                // Set the HTML response directly into the tab content
                tab.content.html(response);

                startClock();

                //console.log('loadTabContent start...');
                // Initialize plugins for the new content
                this.initializePlugins(tabContent);

                // 🔥 INIT ERP TOOLBAR AFTER TAB LOAD
                  if (window.initERPToolbar) {
                        initERPToolbar(tabContent);
                  }

                  // 🔐 INIT PERMISSION ENGINE
                  if(window.permissionEngine){
                        window.permissionEngine.bind(tabContent);
                  }

                  // ✅ FORM LIFECYCLE HERE (INI KUNCI UTAMA)
                  if (window.formDisplay  && tab.formOptions) {
                        console.log('=== check data formoptions ====');
                        console.log(tab.formOptions);
                        window.formDisplay.buildTabForm(
                              tab.content,
                              tab.formOptions
                        );
                  }

                  // 🌳 INIT MENU TREE ENGINE
                  if (window.menuTree) {
                        window.menuTree.bind(tabContent);
                  }

                // Force a reflow to ensure content is rendered
                tab.content[0].offsetHeight;

                // Remove fade class to ensure content is visible
                tab.content.find(".tab-pane").removeClass("fade");

                // Execute the callback if provided
                if (callback) {
                    callback(tab.content);
                }

                // Check for child views that need to be auto-loaded
                // Temporary is comment child view it dynamic tabs coz child now just show on form display
                /*const childViews = tab.content.find('[data-child-view="load"]');
                if (childViews.length) {
                    const childViewAutoLoad = tab.content.find(
                        '[data-autoload="true"]'
                    );

                    if (childViewAutoLoad.length) {
                        const configChildElement = tab.content.find("[data-child-module-config]");
                        if (configChildElement.length) {
                            try {
                                const tableChildConfig = JSON.parse(configChildElement.attr("data-child-module-config"));
                                if(tableChildConfig.childUrl && tableChildConfig.childContainer){
                                    const $container = $(tableChildConfig.childContainer);
                                    const useDataTable = tableChildConfig.useDataTable === true;
                                    if ($container.length) {
                                        this.loadTabChildView($container, tableChildConfig.childUrl, { useDataTable, childDocNo: tableChildConfig.childDocNo, childUrlGetData: tableChildConfig.childUrlGetData, columnDefs: tableChildConfig.columnDefs, childTableId: tableChildConfig.childTableId  });
                                    }
                                }
                            } catch (error) {
                                console.error("Table config parse error:", error);
                            }
                        }
                    }
                }*/


                // Bind dynamic content events after view is loaded
                this.bindDynamicContent(tab.content);

                // Initialize DataTable after a short delay to ensure DOM is ready
                setTimeout(() => {
                    const configElement = tab.content.find(
                        "[data-module-config]"
                    );
                    //console.log(configElement.length);
                    if (configElement.length) {
                        try {
                            const tableConfig = JSON.parse(
                                configElement.attr("data-module-config")
                            );

                            this.initializeModuleManager(tabId, tableConfig);
                            // Initialize plugins after ModuleManager is created
                            const moduleManager =
                                this.moduleManagers.get(tabId);
                            if (moduleManager) {
                                moduleManager.initializePlugins();
                            }
                        } catch (error) {
                            console.error("Table config parse error:", error);
                            tab.content.append(
                                '<div class="alert alert-danger">Error: Invalid table configuration</div>'
                            );
                        }
                    }
                }, 100);

            },
            error: (xhr) => {
                console.error("Ajax error:", xhr);
                if (xhr.status === 401 || xhr.status === 403) {
                    // Redirect to login page if authentication fails
                    window.location.reload();
                    return;
                }
                tab.content.html(
                    '<div class="alert alert-danger">Error loading content' +
                        xhr.responseJSON.message +
                        "</div>"
                );
            },
            complete: () => {
                preloader.remove();
            },
        });
    }

    initializeModuleManager(tabId, config) {
        const tab = this.tabs.get(tabId);
        if (!tab) return;

        // Create new ModuleTableManager instance for this tab
        const moduleManager = new ModuleTableManager({
            ...config,
            //formDisplayMode: "right", // Use right panel for forms by default
            tableContainer: tab.content, // Set the tab content as container
        });
        // Store the module manager instance
        this.moduleManagers.set(tabId, moduleManager);
    }

      activateTab(tabId) {

            const tab = this.tabs.get(tabId);
            if (!tab) {
                  //console.warn("activateTab aborted, tab not found:", tabId);
                  return;
            }

            //console.log(tabId + " activateTab function start...");

            // ===============================
            // SAFE DEACTIVATE CURRENT TAB
            // ===============================
            if (this.activeTab && this.tabs.has(this.activeTab)) {

                  const activeTab = this.tabs.get(this.activeTab);

                  if (activeTab && activeTab.element && activeTab.content) {
                        //console.log(tabId + " check activeTab start...");
                        activeTab.element.find(".nav-link").removeClass("active");
                        activeTab.content.removeClass("show active");
                  }

            } else {
                  // activeTab sudah tidak valid (biasanya habis close)
                  this.activeTab = null;
            }

            // ===============================
            // ACTIVATE NEW TAB
            // ===============================
            tab.element.find(".nav-link").addClass("active");
            tab.content.addClass("show active");
            this.activeTab = tabId;

            // ===============================
            // MODULE MANAGER (DATATABLE REINIT)
            // ===============================
            const moduleManager = this.moduleManagers.get(tabId);
            if (moduleManager && moduleManager.dataTable) {

                  //console.log(tabId + " activateTab check module manager...");

                  const configElement = tab.content.find("[data-module-config]");
                  console.log(configElement);
                  if (configElement.length) {
                        try {
                              //console.log(tabId + " re initialize datatable...");

                              const tableConfig = JSON.parse(
                                    configElement.attr("data-module-config")
                              );

                              // Destroy existing instance SAFELY
                              if ($.fn.DataTable.isDataTable(moduleManager.dataTable.table())) {
                                    moduleManager.dataTable.destroy();
                              }

                              // Re-init
                              this.initializeModuleManager(tabId, tableConfig);

                              const newModuleManager = this.moduleManagers.get(tabId);
                              if (newModuleManager) {
                                    newModuleManager.initializePlugins();
                              }

                        } catch (error) {
                              console.error("Table config parse error:", error);
                        }
                  }
            }
      }

      getActiveTabUrl() {
            if (!this.activeTab) return null;
            const tab = this.tabs.get(this.activeTab);
            return tab ? tab.url : null;
      }

      reloadActiveTab(newUrl = null) {
            if (!this.activeTab) return;

            const tab = this.tabs.get(this.activeTab);
            if (!tab) return;

            const urlToLoad = newUrl || tab.url;

            // update stored url kalau berubah
            tab.url = urlToLoad;

            // 🔥 UPDATE TITLE 
            const newTitle = tab.title.replace('New', 'Edit');
            tab.title = newTitle;
            tab.element.find('.tab-title').text(newTitle);

            this.loadTabContent(this.activeTab, urlToLoad);
      }


    manageTabVisibility() {
        const visibleTabsLimit = this.maxTabs;
        let visibleCount = 0;
        const overflowTabs = [];

        // Reset overflow menu
        this.otherTabsMenu.find(".dropdown-menu").empty();

        this.tabs.forEach((tab) => {
            if (visibleCount < visibleTabsLimit) {
                tab.element.show();
                visibleCount++;
            } else {
                tab.element.hide();
                overflowTabs.push(tab);
            }
        });

        // Update overflow menu
        if (overflowTabs.length > 0) {
            this.otherTabsMenu.removeClass("d-none");
            overflowTabs.forEach((tab) => {
                $("<li>", {
                    html: `<a class="dropdown-item" href="#" data-tab-id="${tab.id}">${tab.title}</a>`,
                }).appendTo(this.otherTabsMenu.find(".dropdown-menu"));
            });
        } else {
            this.otherTabsMenu.addClass("d-none");
        }
    }

    findTabByUrl(url) {
        let foundTabId = null;
        this.tabs.forEach((tab, tabId) => {
            if (tab.url === url) foundTabId = tabId;
        });
        return foundTabId;
    }

    bindEvents() {
        // Handle tab clicks
        this.tabContainer.on("click", ".nav-link", (e) => {
            e.preventDefault();
            const tabId = $(e.target)
                .closest(".nav-link")
                .attr("id")
                .replace("-tab", "");
            this.activateTab(tabId);
        });

        // Handle tab close
        this.tabContainer.on("click", ".close-tab", (e) => {
            e.preventDefault();
            e.stopPropagation();
            const tabId = $(e.target)
                .closest(".nav-link")
                .attr("id")
                .replace("-tab", "");
            this.closeTab(tabId);
        });

        // Handle overflow menu clicks
        this.otherTabsMenu.on("click", ".dropdown-item", (e) => {
            e.preventDefault();
            const tabId = $(e.target).data("tab-id");
            this.activateTab(tabId);
        });
    }

      loadTabChildView(tabId, container, url, options = {}) {
            const tab = this.tabs.get(tabId);
            if (!tab) return;

            const { useDataTable = false, onLoad = null } = options;

            // Show loading indicator
            container.html(
                  '<div class="text-center p-3"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>'
            );

            $.ajax({
                  url: url,
                  method: "GET",
                  success: (response) => {
                  container.html(response);

                  // Initialize DataTable if needed
                  if (useDataTable) {
                        const tableElement = $(`#${options.childTableId}`);
                        if (tableElement.length) {

                              const dataTable = tableElement.DataTable({
                                    processing: true,
                                    serverSide: true,
                                    searching: false,
                                    ordering: false,
                                    pageLength: 5,
                                    stateSave: true,
                                    stateDuration: 7200,
                                    responsive: true,
                                    dom: 'lrtip',

                                    ajax: (data, callback) => {
                                    $.ajax({
                                          url: this.baseURL + '/' + options.childUrlGetData,
                                          type: "GET",
                                          dataType: "json",
                                          data: {
                                                start: data.start,
                                                length: data.length,
                                                draw: data.draw,
                                                doc_no: options.childDocNo,
                                                _token: getCsrfToken(),
                                          },
                                          success: function (response) {
                                                callback({
                                                draw: response.draw,
                                                recordsTotal: response.recordsTotal,
                                                recordsFiltered: response.recordsFiltered,
                                                data: response.data,
                                                });
                                          },
                                    });
                                    },

                                    columnDefs: options.columnDefs || [],

                                    language: {
                                    paginate: {
                                          previous: "<i class='simple-icon-arrow-left'></i>",
                                          next: "<i class='simple-icon-arrow-right'></i>",
                                    },
                                    searchPlaceholder: "Search...",
                                    lengthMenu: "Items Per Page _MENU_",
                                    },
                              });
                        }
                  }


                  // Initialize plugins if FormDisplayManager is available
                  if (window.formManager) {
                        window.formManager.initializePlugins(container);
                  }

                  // Custom callback
                  if (onLoad) {
                        onLoad(container);
                  }
                  },
                  error: (xhr, status, error) => {
                  container.html(
                        `<div class="alert alert-danger">Error loading content: ${error}</div>`
                  );
                  },
            });
      }

    bindDynamicContent(container) {
        // Bind click events for dynamic content
        container.find("a[data-dynamic-tab]").on("click", (e) => {
            e.preventDefault();
            const link = $(e.currentTarget);
            this.createTab(
                link.data("tab-title") || link.text(),
                link.attr("href"),
                link.data("tab-data") || {}
            );

        });

        // Add child view loading support
        container.find('[data-child-view="load"]').on("click", (e) => {
            const trigger = $(e.currentTarget);
            const url = trigger.data("url");
            const targetContainer = trigger.data("container");
            const useDataTable = trigger.data("useDatatable") === true;
            const tabId = container
                .closest(".tab-pane")
                .attr("id")
                .replace("-content", "");

            if (url && targetContainer) {
                const container = $(targetContainer);
                if (container.length) {
                    this.loadTabChildView(tabId, container, url, { useDataTable });
                }
            }
        });
    }

    // Add new method to initialize plugins for dashboard and other components
    initializePlugins(container) {
        // Dashboard specific plugins
        this.initializeCharts(container);
        this.initializeSmartWizard(container);
        this.initializeScrollbar(container);
        this.initializeSlick(container);
        this.initializeProgressBars(container);
    }

    // Initialize Chart.js or other chart libraries
    initializeCharts(container) {
        $(container)
            .find("[data-chart]")
            .each(function () {
                const baseURL = $('#web-base-url').val();
                const $chart = $(this);
                const chartType = $chart.data("chart");
                const chartName = $chart.data("chart-name");
                if(chartName == 'visit-chart'){
                    var chartData = visitChartDatas;
                    var chartOption = visitChartOptions;
                    var chartPlugins = [];
                } else if(chartName == 'conversion-chart'){
                    var chartData = conversionChartDatas;
                    var chartOption = conversionChartOptions;
                    var chartPlugins = [];
                } else if(chartName == 'category-chart'){
                    var chartData = categoryChartDatas;
                    var chartOption = categoryChartOptions;
                    var chartPlugins = [centerTextPlugin];
                }

                if (chartData && typeof Chart !== "undefined") {
                    new Chart(this.getContext("2d"), {
                        type: chartType,
                        data: chartData,
                        options: chartOption,
                        plugins: chartPlugins
                    });
                }
            });
    }

    // Initialize Smart Wizard for step forms
    initializeSmartWizard(container) {
        $(container)
            .find(".smartwizard")
            .each(function () {
                if (!$(this).data("smartWizard")) {
                    $(this).smartWizard({
                        selected: 0,
                        theme: "default",
                        autoAdjustHeight: false,
                        backButtonSupport: true,
                        enableURLhash: false,
                        transition: {
                            animation: "slide-horizontal",
                        },
                        toolbarSettings: {
                            toolbarPosition: "bottom",
                        },
                    });
                }
            });
    }

    // Initialize custom scrollbars
    initializeScrollbar(container) {
        $(container)
            .find("[data-scrollbar]")
            .each(function () {
                if (!$(this).data("scrollbarInstance")) {
                    new PerfectScrollbar(this);
                }
            });
    }

    // Initialize Slick carousel
    initializeSlick(container) {
        $(container)
            .find("[data-slick]")
            .each(function () {
                if (!$(this).hasClass("slick-initialized")) {
                    $(this).slick();
                }
            });
    }

    // Initialize progress bars
    initializeProgressBars(container) {
        $(container)
            .find(".progress-bar")
            .each(function () {
                const $progress = $(this);
                const value = $progress.attr('aria-valuenow')
                $progress.css("width", value + "%");
            });
    }
}

// Initialize the tab manager when document is ready
$(document).ready(() => {
    window.tabManager = new DynamicTabManager();

    // Bind click events to elements with data-dynamic-tab attribute
    $(document).on("click", "a[data-dynamic-tab]", function (e) {
        e.preventDefault();
        const link = $(this);

        //set curret url value to link
        $("#activeUrl").val(link.attr("href"));
        window.tabManager.createTab(
            link.data("tab-title") || link.text(),
            link.attr("href"),
            link.data("tab-data") || {}
        );

    });
});

function getCsrfToken() {
    return $('meta[name="csrf-token"]').attr('content') || '';
}

function ucwords(str) {
      // Convert the whole string to lowercase first for consistency
      str = str.toLowerCase(); 
      return (str + '').replace(/(^([a-z]))|(\s+([a-z]))/g, function($1) {
      return $1.toUpperCase();
      });
}

window.showLoader = function(){
    $("#global-loader").fadeIn(100);
}
window.hideLoader = function(){
    $("#global-loader").fadeOut(200);
}

