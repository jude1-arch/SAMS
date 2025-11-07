document.addEventListener("DOMContentLoaded", function () {
  initializeEventHandlers();
});

function initializeEventHandlers() {
  const clearFiltersBtn = document.getElementById("clearFilters");
  if (clearFiltersBtn) {
    clearFiltersBtn.addEventListener("click", clearAllFilters);
  }

  const refreshBtn = document.getElementById("refreshTable");
  if (refreshBtn) {
    refreshBtn.addEventListener("click", refreshActivityLogsTable);
  }

  const exportBtn = document.getElementById("exportLogs");
  if (exportBtn) {
    exportBtn.addEventListener("click", exportActivityLogs);
  }

  const cleanupBtn = document.getElementById("cleanupLogs");
  if (cleanupBtn) {
    cleanupBtn.addEventListener("click", showCleanupModal);
  }

  const closeDetailModal = document.getElementById("closeDetailModal");
  if (closeDetailModal) {
    closeDetailModal.addEventListener("click", hideActivityLogDetailModal);
  }

  const cancelCleanup = document.getElementById("cancelCleanup");
  if (cancelCleanup) {
    cancelCleanup.addEventListener("click", hideCleanupModal);
  }

  const confirmCleanup = document.getElementById("confirmCleanup");
  if (confirmCleanup) {
    confirmCleanup.addEventListener("click", performLogCleanup);
  }

  const detailModal = document.getElementById("activityLogDetailModal");
  if (detailModal) {
    detailModal.addEventListener("click", function (e) {
      if (e.target === detailModal) {
        hideActivityLogDetailModal();
      }
    });
  }

  const cleanupModal = document.getElementById("cleanupModal");
  if (cleanupModal) {
    cleanupModal.addEventListener("click", function (e) {
      if (e.target === cleanupModal) {
        hideCleanupModal();
      }
    });
  }

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      hideActivityLogDetailModal();
      hideCleanupModal();
    }
  });
}

function exportActivityLogs() {
  const exportBtn = document.getElementById("exportLogs");
  const originalText = exportBtn.innerHTML;

  exportBtn.innerHTML =
    '<i class="fi fi-rr-spinner animate-spin mr-2"></i>Exporting...';
  exportBtn.disabled = true;

  const params = new URLSearchParams();

  const actionFilter = document.getElementById("filterByAction")?.value;
  if (actionFilter) params.append("actionFilter", actionFilter);

  const resourceFilter = document.getElementById("filterByResource")?.value;
  if (resourceFilter) params.append("resourceFilter", resourceFilter);

  const userFilter = document.getElementById("filterByUser")?.value;
  if (userFilter) params.append("userFilter", userFilter);

  const dateFromFilter = document.getElementById("filterDateFrom")?.value;
  if (dateFromFilter) params.append("dateFromFilter", dateFromFilter);

  const dateToFilter = document.getElementById("filterDateTo")?.value;
  if (dateToFilter) params.append("dateToFilter", dateToFilter);

  const exportUrl = `${baseUrl}/api/admin/activity-logs/export?${params.toString()}`;

  const link = document.createElement("a");
  link.href = exportUrl;
  link.download = `activity_logs_${new Date().toISOString().split("T")[0]}.csv`;
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);

  setTimeout(() => {
    exportBtn.innerHTML = originalText;
    exportBtn.disabled = false;

    Swal.fire({
      icon: "success",
      title: "Export Completed",
      text: "Activity logs have been exported successfully.",
      timer: 2000,
      showConfirmButton: false,
    });
  }, 1000);
}

function showCleanupModal() {
  const modal = document.getElementById("cleanupModal");
  if (modal) {
    modal.classList.remove("hidden");

    const daysInput = document.getElementById("daysToKeep");
    if (daysInput) {
      daysInput.focus();
    }
  }
}

function hideCleanupModal() {
  const modal = document.getElementById("cleanupModal");
  if (modal) {
    modal.classList.add("hidden");
  }
}

function performLogCleanup() {
  const daysToKeep = document.getElementById("daysToKeep")?.value;

  if (!daysToKeep || daysToKeep < 30) {
    Swal.fire({
      icon: "error",
      title: "Invalid Input",
      text: "Please enter a valid number of days (minimum 30).",
    });
    return;
  }

  Swal.fire({
    title: "Are you sure?",
    text: `This will permanently delete all activity logs older than ${daysToKeep} days. This action cannot be undone.`,
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Yes, delete logs",
    cancelButtonText: "Cancel",
  }).then((result) => {
    if (result.isConfirmed) {
      executeLogCleanup(daysToKeep);
    }
  });
}

function executeLogCleanup(daysToKeep) {
  const formData = new FormData();
  formData.append("days_to_keep", daysToKeep);

  fetch(`${baseUrl}/api/admin/activity-logs/cleanup`, {
    method: "POST",
    body: formData,
    headers: {
      "X-Requested-With": "XMLHttpRequest",
    },
  })
    .then((response) => response.json())
    .then((data) => {
      hideCleanupModal();

      if (data.success) {
        Swal.fire({
          icon: "success",
          title: "Cleanup Completed",
          text: data.message,
          timer: 3000,
          showConfirmButton: false,
        });

        refreshActivityLogsTable();
        setTimeout(() => {
          location.reload();
        }, 2000);
      } else {
        throw new Error(data.message || "Cleanup failed");
      }
    })
    .catch((error) => {
      console.error("Error during cleanup:", error);
      hideCleanupModal();

      Swal.fire({
        icon: "error",
        title: "Cleanup Failed",
        text: error.message || "An error occurred during log cleanup.",
      });
    });
}

function hideActivityLogDetailModal() {
  const modal = document.getElementById("activityLogDetailModal");
  if (modal) {
    modal.classList.add("hidden");
  }
}

var autoRefreshInterval;

function startAutoRefresh(intervalMinutes = 5) {
  if (autoRefreshInterval) {
    clearInterval(autoRefreshInterval);
  }

  autoRefreshInterval = setInterval(() => {
    if (activityLogsTable) {
      activityLogsTable.ajax.reload(null, false);
    }
  }, intervalMinutes * 60 * 1000);
}

function stopAutoRefresh() {
  if (autoRefreshInterval) {
    clearInterval(autoRefreshInterval);
    autoRefreshInterval = null;
  }
}

function initializeRealTimeUpdates() {
  if (typeof EventSource !== "undefined") {
    const eventSource = new EventSource(
      `${baseUrl}/api/admin/activity-logs/stream`
    );

    eventSource.onmessage = function (event) {
      try {
        const data = JSON.parse(event.data);
        if (data.type === "new_log" && activityLogsTable) {
          activityLogsTable.ajax.reload(null, false);
        }
      } catch (e) {
        console.warn("Invalid SSE data received:", event.data);
      }
    };

    eventSource.onerror = function (event) {
      console.warn("SSE connection error:", event);
      eventSource.close();
    };

    window.addEventListener("beforeunload", function () {
      eventSource.close();
    });
  }
}

function formatBytes(bytes) {
  if (bytes === 0) return "0 Bytes";
  const k = 1024;
  const sizes = ["Bytes", "KB", "MB", "GB"];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i];
}

function formatDuration(milliseconds) {
  const seconds = Math.floor(milliseconds / 1000);
  const minutes = Math.floor(seconds / 60);
  const hours = Math.floor(minutes / 60);

  if (hours > 0) {
    return `${hours}h ${minutes % 60}m`;
  } else if (minutes > 0) {
    return `${minutes}m ${seconds % 60}s`;
  } else {
    return `${seconds}s`;
  }
}

startAutoRefresh(5);
