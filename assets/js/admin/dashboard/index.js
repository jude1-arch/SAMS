document.addEventListener("DOMContentLoaded", () => {
const months = [
  "Jan",
  "Feb",
  "Mar",
  "Apr",
  "May",
  "Jun",
  "Jul",
  "Aug",
  "Sep",
  "Oct",
  "Nov",
  "Dec",
];
const ctx = document.getElementById("applications-trend");
const ctx2 = document.getElementById("application-status-distribution");
const ctx3 = document.getElementById("scholarship-type-distribution");
const ctx4 = document.getElementById(
  "scholar-yearlevel-department-distribution"
);
const filterByDepartmentSelect = document.getElementById("department-filter");
$("#department-filter").selectize({
  plugins: ["remove_button"],
  placeholder: "Select departments...",
  onChange: function () {
    const select = document.getElementById("department-filter");
    const selectedDepartments = Array.from(select.selectedOptions).map(
      (option) => option.value
    );
    console.log("Selected Departments:", selectedDepartments);
    let url = `${baseUrl}/api/admin/dashboard/get-scholar-yearlevel-department-distribution`;
    if (selectedDepartments.length > 0) {
      const params = new URLSearchParams();
      selectedDepartments.forEach((dept) =>
        params.append("departments[]", dept)
      );
      url += `?${params.toString()}`;
    }
    if (window.ylddChart) {
      window.ylddChart.destroy();
    }
    ctx4.innerHTML = "";
    fetch(url)
      .then((response) => response.json())
      .then((data) => {
        window.ylddChart = new Chart(ctx4, {
          type: "bar",
          data: data,
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              title: {
                display: false,
              },
              legend: {
                position: "top",
              },
            },
            scales: {
              x: { stacked: true },
              y: { stacked: true, beginAtZero: true },
            },
          },
        });
      });
  },
});
fetch(`${baseUrl}/api/admin/dashboard/get-monthly-applications`)
  .then((response) => response.json())
  .then((data) => {
    const applicationCounts = data;
    new Chart(ctx, {
      type: "bar",
      data: {
        labels: months,
        datasets: [
          {
            label: "Applications",
            data: applicationCounts.map((item) => item.total),
            backgroundColor: "#3b82f6",
            borderRadius: 6,
          },
        ],
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: function (context) {
                return `${context.raw} applications`;
              },
            },
          },
        },
        scales: {
          x: {
            grid: { display: false },
          },
          y: {
            beginAtZero: true,
            ticks: {
              stepSize: 50,
            },
          },
        },
      },
    });
  });

fetch(`${baseUrl}/api/admin/dashboard/get-application-status-distribution`)
  .then((response) => response.json())
  .then((data) => {
    new Chart(ctx2, {
      type: "doughnut",
      data: {
        labels: data.map((item) => item.status),
        datasets: [
          {
            label: "Applications",
            data: data.map((item) => item.total),
            backgroundColor: ["#10b981", "#f59e0b", "#ef4444"],
            borderWidth: 2,
            borderColor: "#fff",
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: "bottom",
            labels: {
              padding: 20,
              font: {
                size: 14,
              },
            },
          },
        },
      },
    });
  });

fetch(`${baseUrl}/api/admin/dashboard/get-scholarship-type-distribution`)
  .then((response) => response.json())
  .then((data) => {
    new Chart(ctx3, {
      type: "pie",
      data: {
        labels: data.map((item) => item.type),
        datasets: [
          {
            label: "Scholarships",
            data: data.map((item) => item.total),
            backgroundColor: ["#3b82f6", "#f97316"],
            borderColor: "#fff",
            borderWidth: 2,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: "70%",
        plugins: {
          legend: {
            position: "bottom",
            labels: {
              padding: 20,
              font: { size: 14 },
            },
          },
          tooltip: {
            callbacks: {
              label: (context) => {
                let total = context.chart.data.datasets[0].data.reduce(
                  (a, b) => a + b,
                  0
                );
                let value = context.raw;
                let percentage = ((value / total) * 100).toFixed(1);
                return `${context.label}: ${value} (${percentage}%)`;
              },
            },
          },
        },
      },
    });
  });
fetch(
  `${baseUrl}/api/admin/dashboard/get-scholar-yearlevel-department-distribution`
)
  .then((response) => response.json())
  .then((data) => {
    window.ylddChart = new Chart(ctx4, {
      type: "bar",
      data: data,
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          title: {
            display: false,
          },
          legend: {
            position: "top",
          },
        },
        scales: {
          x: { stacked: true },
          y: { stacked: true, beginAtZero: true },
        },
      },
    });
  });
});
