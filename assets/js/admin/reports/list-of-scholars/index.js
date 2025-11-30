import { showAlert } from "../../../utils/alert.js";
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("summary-report-filter-form");
  const listOfScholarsTable = document.getElementById("list-of-scholars-table");
  const academicPeriodSelect = document.getElementById("academic_period");
  let dTable = new DataTable("#list-of-scholars-table", {
    searching: true,
    paging: true,
    autoWidth: false,
    scrollX: true,
  });

  academicPeriodSelect.addEventListener("change", function () {
    listOfScholarsTable.classList.add("hidden");
    listOfScholarsTable.querySelector("tbody").innerHTML = "";
    document.getElementById("export-button-container").classList.add("hidden");
    const selectedOption =
      academicPeriodSelect.options[academicPeriodSelect.selectedIndex];
    const semester = selectedOption.innerText.split(" - ");
    const ayHeader = document.getElementById("ay");
    if (academicPeriodSelect.value === "") {
      ayHeader.textContent = "";
      dTable.destroy();
    }
  });

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    dTable.destroy();
    showAlert({
      icon: "loading",
      text: "Generating report...",
      showConfirmButton: false,
      allowEscapeKey: false,
      allowOutsideClick: false,
    });
    listOfScholarsTable.classList.add("hidden");
    listOfScholarsTable.querySelector("tbody").innerHTML = "";
    fetch(
      `${baseUrl}/api/admin/list-of-scholars/${academicPeriodSelect.value}`,
      {
        method: "GET",
      }
    )
      .then((response) => response.json())
      .then((data) => {
        const tbody = listOfScholarsTable.querySelector("tbody");
        tbody.innerHTML = data.data;
        listOfScholarsTable.classList.remove("hidden");
        document
          .getElementById("export-button-container")
          .classList.remove("hidden");
        Swal.close();
        dTable = new DataTable("#list-of-scholars-table", {
          searching: true,
          paging: true,
          autoWidth: false,
          scrollX: true,
        });
      });
  });

  document
    .getElementById("manage-signatories-btn")
    .addEventListener("click", function () {
      document.getElementById("signatories-modal").classList.remove("hidden");
    });

  document
    .getElementById("cancel-signatories-btn")
    .addEventListener("click", function () {
      document.getElementById("signatories-modal").classList.add("hidden");
      document.getElementById("export-excel-form").reset();
    });

  document
    .getElementById("manage-signatories-pdf-btn")
    .addEventListener("click", function () {
      document
        .getElementById("signatories-pdf-modal")
        .classList.remove("hidden");
    });

  document
    .getElementById("cancel-signatories-pdf-btn")
    .addEventListener("click", function () {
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
        window.location.href = `${baseUrl}/api/admin/download/list-of-scholars/${selectedAcademicPeriod}?${paramString}`;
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

  document
    .getElementById("export-pdf-form")
    .addEventListener("submit", function (e) {
      e.preventDefault();
      const formData = new FormData(this);
      const paramString = new URLSearchParams(formData).toString();
      const selectedAcademicPeriod = academicPeriodSelect.value;
      if (selectedAcademicPeriod) {
        window.location.href = `${baseUrl}/api/admin/download/list-of-scholars-pdf/${selectedAcademicPeriod}?${paramString}`;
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
