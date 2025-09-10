document.addEventListener("DOMContentLoaded", () => {
  const ctx = document.getElementById("samplechart");
  const ctx2 = document.getElementById("samplechart-2");
  const ctx3 = document.getElementById("samplechart-3");
  const ctx4 = document.getElementById("samplechart-4");

  new Chart(ctx, {
    type: "bar",
    data: {
      labels: [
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
      ],
      datasets: [
        {
          label: "Applications",
          data: [120, 95, 140, 160, 200, 180, 220, 210, 250, 230, 190, 175],
          backgroundColor: "#3b82f6", // Tailwind blue-500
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
  new Chart(ctx2, {
    type: "doughnut",
    data: {
      labels: ["Approved", "Pending", "Rejected"],
      datasets: [
        {
          label: "Applications",
          data: [120, 50, 30],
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
  new Chart(ctx3, {
    type: "pie",
    data: {
      labels: ["Academic", "Non-Academic"],
      datasets: [
        {
          label: "Scholarships",
          data: [75, 25],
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

  new Chart(ctx4, {
    type: "bar",
    data: {
      labels: ["CICS", "Engineering", "Education", "Business", "Agriculture"],
      datasets: [
        {
          label: "1st Year",
          data: [40, 55, 35, 20, 25],
          backgroundColor: "#3b82f6",
        },
        {
          label: "2nd Year",
          data: [30, 40, 28, 18, 20],
          backgroundColor: "#10b981",
        },
        {
          label: "3rd Year",
          data: [20, 35, 22, 15, 18],
          backgroundColor: "#f59e0b",
        },
        {
          label: "4th Year",
          data: [15, 25, 18, 10, 12],
          backgroundColor: "#ef4444",
        },
      ],
    },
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
