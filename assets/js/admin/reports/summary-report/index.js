import { showAlert } from "../../../utils/alert.js";
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("summary-report-filter-form");
  const summaryReportTable = document.getElementById("summary-report-table");
  const academicPeriodSelect = document.getElementById("academic_period");

  academicPeriodSelect.addEventListener("change", function () {
    summaryReportTable.classList.add("hidden");
    summaryReportTable.querySelector("tbody").innerHTML = "";
    document.getElementById("export-button-container").classList.add("hidden");
    const selectedOption =
      academicPeriodSelect.options[academicPeriodSelect.selectedIndex];
    const semester = selectedOption.innerText.split(" - ");
    const ayHeader = document.getElementById("ay");
    ayHeader.textContent = `${semester[1]} Semester - AY ${semester[0]}`;
    if (academicPeriodSelect.value === "") {
      ayHeader.textContent = "";
    }
  });

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    showAlert({
      icon: "loading",
      text: "Generating report...",
      showConfirmButton: false,
      allowEscapeKey: false,
      allowOutsideClick: false,
    });
    summaryReportTable.classList.add("hidden");
    summaryReportTable.querySelector("tbody").innerHTML = "";
    fetch(`${baseUrl}/api/admin/summary-report/${academicPeriodSelect.value}`, {
      method: "GET",
    })
      .then((response) => response.json())
      .then((data) => {
        const tbody = summaryReportTable.querySelector("tbody");
        tbody.innerHTML = data.data;
        summaryReportTable.classList.remove("hidden");
        document
          .getElementById("export-button-container")
          .classList.remove("hidden");
        Swal.close();
      });
  });

  document
    .getElementById("export-excel-btn")
    ?.addEventListener("click", function () {
      const selectedAcademicPeriod = academicPeriodSelect.value;
      if (selectedAcademicPeriod) {
        window.location.href = `${baseUrl}/api/admin/download/summary-report/${selectedAcademicPeriod}`;
      } else {
        showAlert({
          icon: "error",
          title: "Error",
          text: "Please select an academic period before exporting.",
        });
      }
    });
  document
    .getElementById("manage-signatories-btn")
    ?.addEventListener("click", function () {
      document.getElementById("signatories-modal").classList.remove("hidden");
      document.getElementById("signatory-name").focus();
    });
  document
    .getElementById("cancel-signatories-btn")
    ?.addEventListener("click", function () {
      document.getElementById("signatories-modal").classList.add("hidden");
      document.getElementById("export-excel-form").reset();
    });

     document
    .getElementById("manage-signatories-pdf-btn")
    ?.addEventListener("click", function () {
      document
        .getElementById("signatories-pdf-modal")
        .classList.remove("hidden");
    });
  document
    .getElementById("cancel-signatories-pdf-btn")
    ?.addEventListener("click", function () {
      document.getElementById("signatories-pdf-modal").classList.add("hidden");
      document.getElementById("export-pdf-form").reset();
    });

  document
    .getElementById("manage-signatories-pdf-btn")
    ?.addEventListener("click", function () {
      document
        .getElementById("signatories-pdf-modal")
        .classList.remove("hidden");
    });
  document
    .getElementById("cancel-signatories-pdf-btn")
    ?.addEventListener("click", function () {
      document.getElementById("signatories-pdf-modal").classList.add("hidden");
      document.getElementById("export-pdf-form").reset();
    });

  document
    .getElementById("export-excel-form")
    .addEventListener("submit", function (e) {
      e.preventDefault();
      const formData = new FormData(this);
      const paramString = new URLSearchParams(formData).toString();
      const selectedAcademicPeriod = academicPeriodSelect.value;
      if (selectedAcademicPeriod) {
        window.location.href = `${baseUrl}/api/admin/download/summary-report/${selectedAcademicPeriod}?${paramString}`;
        this.reset();
        document.getElementById("signatories-modal").classList.add("hidden");
      } else {
        showAlert({
          icon: "error",
          title: "Error",
          text: "Please select an academic period before exporting.",
        });
      }
    });
<<<<<<< HEAD
    
    document
=======

  document
>>>>>>> 59a3d2134048898fbbdbd23e95e8790795303433
    .getElementById("export-pdf-form")
    .addEventListener("submit", function (e) {
      e.preventDefault();
      const formData = new FormData(this);
      const paramString = new URLSearchParams(formData).toString();
      const selectedAcademicPeriod = academicPeriodSelect.value;
      if (selectedAcademicPeriod) {
        window.location.href = `${baseUrl}/api/admin/download/summary-report-pdf/${selectedAcademicPeriod}?${paramString}`;
        this.reset();
        document
          .getElementById("signatories-pdf-modal")
          .classList.add("hidden");
      } else {
        showAlert({
          icon: "error",
          title: "Error",
          text: "Please select an academic period before exporting.",
        });
      }
    });
});
