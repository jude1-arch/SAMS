document.addEventListener("DOMContentLoaded", function () {
  initializeActivityLogsTable();
});

function initializeActivityLogsTable() {
  const buildRequestParams = function (params) {
    params.actionFilter =
      document.getElementById("filterByAction")?.value || "";
    params.resourceFilter =
      document.getElementById("filterByResource")?.value || "";
    params.userFilter = document.getElementById("filterByUser")?.value || "";
    params.dateFromFilter =
      document.getElementById("filterDateFrom")?.value || "";
    params.dateToFilter = document.getElementById("filterDateTo")?.value || "";

    return params;
  };

  activityLogsTable = $("#tbl-activity-logs").DataTable({
    retrieve: true,
    processing: true,
    serverSide: true,
    ajax: {
      url: `${baseUrl}/api/admin/activity-logs`,
      type: "GET",
      data: function (params) {
        return buildRequestParams(params);
      },
      error: function (xhr, error, thrown) {
        console.error("DataTable AJAX error:", error);
        Swal.fire({
          icon: "error",
          title: "Error Loading Data",
          text: "Failed to load activity logs. Please try again.",
        });
      },
    },
    columns: [
      {
        data: "id",
        name: "id",
        title: "ID",
        width: "80px",
        orderable: true,
      },
      {
        data: "username",
        name: "username",
        title: "User",
        width: "150px",
        orderable: true,
        render: function (data, type, row) {
          if (type === "display") {
            return `<span class="font-medium text-gray-900">${escapeHtml(
              data
            )}</span>`;
          }
          return data;
        },
      },
      {
        data: "action",
        name: "action",
        title: "Action",
        width: "120px",
        orderable: true,
        render: function (data, type, row) {
          if (type === "display") {
            const actionColor = getActionColor(data);
            return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${actionColor}">
                                    ${escapeHtml(data)}
                                </span>`;
          }
          return data;
        },
      },
      {
        data: "resource",
        name: "resource",
        title: "Resource",
        width: "120px",
        orderable: true,
        render: function (data, type, row) {
          if (type === "display") {
            return `<span class="text-gray-700">${escapeHtml(data)}</span>`;
          }
          return data;
        },
      },
      {
        data: "description",
        name: "description",
        title: "Description",
        orderable: false,
        render: function (data, type, row) {
          if (type === "display") {
            const maxLength = 100;
            if (data && data.length > maxLength) {
              return `<span class="text-gray-600" title="${escapeHtml(data)}">
                                        ${escapeHtml(
                                          data.substring(0, maxLength)
                                        )}...
                                    </span>`;
            }
            return `<span class="text-gray-600">${escapeHtml(
              data || ""
            )}</span>`;
          }
          return data;
        },
      },
      {
        data: "ip_address",
        name: "ip_address",
        title: "IP Address",
        width: "120px",
        orderable: false,
        render: function (data, type, row) {
          if (type === "display") {
            return `<span class="font-mono text-sm text-gray-600">${escapeHtml(
              data || "N/A"
            )}</span>`;
          }
          return data;
        },
      },
      {
        data: "created_at",
        name: "created_at",
        title: "Date & Time",
        width: "180px",
        orderable: true,
        render: function (data, type, row) {
          if (type === "display") {
            const date = new Date(data);
            return `<div class="text-sm">
                                    <div class="text-gray-900">${date.toLocaleDateString()}</div>
                                    <div class="text-gray-500">${date.toLocaleTimeString()}</div>
                                </div>`;
          }
          return data;
        },
      },
      {
        data: "id",
        name: "actions",
        title: "Actions",
        width: "100px",
        orderable: false,
        render: function (data, type, row) {
          if (type === "display") {
            return `<div class="flex gap-2">
                                    <button onclick="viewActivityLogDetail(${data})" 
                                            class="text-blue-600 hover:text-blue-800 p-1 rounded" 
                                            title="View Details">
                                        <i class="fi fi-rr-eye text-sm"></i>
                                    </button>
                                </div>`;
          }
          return data;
        },
      },
    ],
    order: [[6, "desc"]],
    pageLength: 25,
    lengthMenu: [
      [10, 25, 50, 100],
      [10, 25, 50, 100],
    ],
    language: {
      processing: "Loading activity logs...",
      search: "Search logs:",
      lengthMenu: "Show _MENU_ logs per page",
      info: "Showing _START_ to _END_ of _TOTAL_ activity logs",
      infoEmpty: "No activity logs found",
      infoFiltered: "(filtered from _MAX_ total logs)",
      paginate: {
        first: "First",
        last: "Last",
        next: "Next",
        previous: "Previous",
      },
    },
    dom: '<"flex flex-col lg:flex-row lg:items-center lg:justify-between mb-4"<"mb-2 lg:mb-0"l><"mb-2 lg:mb-0"f>>rt<"flex flex-col lg:flex-row lg:items-center lg:justify-between mt-4"<"mb-2 lg:mb-0"i><"mb-2 lg:mb-0"p>>',
    responsive: true,
    autoWidth: false,
  });

  setupFilterHandlers();
}

function setupFilterHandlers() {
  const filterElements = [
    "filterByAction",
    "filterByResource",
    "filterByUser",
    "filterDateFrom",
    "filterDateTo",
  ];

  filterElements.forEach((filterId) => {
    const element = document.getElementById(filterId);
    if (element) {
      element.addEventListener("change", function () {
        activityLogsTable.ajax.reload();
      });
    }
  });
}

function getActionColor(action) {
  const actionColors = {
    LOGIN: "bg-green-100 text-green-800",
    LOGOUT: "bg-gray-100 text-gray-800",
    LOGIN_FAILED: "bg-red-100 text-red-800",
    CREATE: "bg-blue-100 text-blue-800",
    UPDATE: "bg-yellow-100 text-yellow-800",
    DELETE: "bg-red-100 text-red-800",
    APPROVE: "bg-green-100 text-green-800",
    REJECT: "bg-red-100 text-red-800",
    UPLOAD: "bg-purple-100 text-purple-800",
    DOWNLOAD: "bg-indigo-100 text-indigo-800",
    EXPORT: "bg-orange-100 text-orange-800",
    ACCESS_GRANTED: "bg-green-100 text-green-800",
    ACCESS_DENIED: "bg-red-100 text-red-800",
    SYSTEM: "bg-gray-100 text-gray-800",
  };

  return actionColors[action] || "bg-gray-100 text-gray-800";
}

function escapeHtml(text) {
  const map = {
    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    '"': "&quot;",
    "'": "&#039;",
  };
  return text ? String(text).replace(/[&<>"']/g, (m) => map[m]) : "";
}

window.viewActivityLogDetail = function (logId) {
  fetch(`${baseUrl}/api/admin/activity-logs/${logId}`)
    .then((response) => response.json())
    .then((data) => {
      if (data.error) {
        throw new Error(data.error);
      }
      showActivityLogDetailModal(data);
    })
    .catch((error) => {
      console.error("Error fetching log details:", error);
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "Failed to load activity log details.",
      });
    });
};

function showActivityLogDetailModal(logData) {
  const modal = document.getElementById("activityLogDetailModal");
  const content = document.getElementById("activityLogDetailContent");

  let metadataHtml = "";
  if (logData.metadata) {
    try {
      const metadata =
        typeof logData.metadata === "string"
          ? JSON.parse(logData.metadata)
          : logData.metadata;
      metadataHtml = `<pre class="bg-gray-100 p-3 rounded-md text-sm overflow-x-auto">${JSON.stringify(
        metadata,
        null,
        2
      )}</pre>`;
    } catch (e) {
      metadataHtml = `<span class="text-gray-500">Invalid JSON data</span>`;
    }
  } else {
    metadataHtml = `<span class="text-gray-500">No additional data</span>`;
  }

  content.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h4 class="font-semibold text-gray-900 mb-2">Basic Information</h4>
                <dl class="space-y-2 text-sm">
                    <div class="flex">
                        <dt class="font-medium text-gray-700 w-20">ID:</dt>
                        <dd class="text-gray-900">${escapeHtml(logData.id)}</dd>
                    </div>
                    <div class="flex">
                        <dt class="font-medium text-gray-700 w-20">User:</dt>
                        <dd class="text-gray-900">${escapeHtml(
                          logData.username
                        )}</dd>
                    </div>
                    <div class="flex">
                        <dt class="font-medium text-gray-700 w-20">Action:</dt>
                        <dd><span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getActionColor(
                          logData.action
                        )}">${escapeHtml(logData.action)}</span></dd>
                    </div>
                    <div class="flex">
                        <dt class="font-medium text-gray-700 w-20">Resource:</dt>
                        <dd class="text-gray-900">${escapeHtml(
                          logData.resource
                        )}</dd>
                    </div>
                    ${
                      logData.resource_id
                        ? `
                    <div class="flex">
                        <dt class="font-medium text-gray-700 w-20">Resource ID:</dt>
                        <dd class="text-gray-900">${escapeHtml(
                          logData.resource_id
                        )}</dd>
                    </div>
                    `
                        : ""
                    }
                </dl>
            </div>
            
            <div>
                <h4 class="font-semibold text-gray-900 mb-2">Technical Details</h4>
                <dl class="space-y-2 text-sm">
                    <div class="flex">
                        <dt class="font-medium text-gray-700 w-20">IP Address:</dt>
                        <dd class="font-mono text-gray-900">${escapeHtml(
                          logData.ip_address || "N/A"
                        )}</dd>
                    </div>
                    <div class="flex">
                        <dt class="font-medium text-gray-700 w-20">Date:</dt>
                        <dd class="text-gray-900">${new Date(
                          logData.created_at
                        ).toLocaleString()}</dd>
                    </div>
                </dl>
            </div>
        </div>
        
        ${
          logData.description
            ? `
        <div class="mt-6">
            <h4 class="font-semibold text-gray-900 mb-2">Description</h4>
            <p class="text-gray-700 bg-gray-50 p-3 rounded-md">${escapeHtml(
              logData.description
            )}</p>
        </div>
        `
            : ""
        }
        
        ${
          logData.user_agent
            ? `
        <div class="mt-6">
            <h4 class="font-semibold text-gray-900 mb-2">User Agent</h4>
            <p class="text-xs text-gray-600 bg-gray-50 p-3 rounded-md break-all">${escapeHtml(
              logData.user_agent
            )}</p>
        </div>
        `
            : ""
        }
        
        <div class="mt-6">
            <h4 class="font-semibold text-gray-900 mb-2">Additional Data</h4>
            ${metadataHtml}
        </div>
    `;

  modal.classList.remove("hidden");
}

window.clearAllFilters = function () {
  document.getElementById("filterByAction").value = "";
  document.getElementById("filterByResource").value = "";
  document.getElementById("filterByUser").value = "";
  document.getElementById("filterDateFrom").value = "";
  document.getElementById("filterDateTo").value = "";

  if (activityLogsTable) {
    activityLogsTable.ajax.reload();
  }
};

window.refreshActivityLogsTable = function () {
  if (activityLogsTable) {
    activityLogsTable.ajax.reload();
  }
};
