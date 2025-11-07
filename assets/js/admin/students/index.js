import { showAlert } from "../../utils/alert.js";
import {
  deleteStudent,
  fetchDepartmentsByCampus,
  fetchProgramsByDepartment,
  fetchStudentDetails,
  resetStudentPassword,
  toggleStudentStatus,
  updateStudentDetails,
} from "./api.js";
import { initStudentsDatatable } from "./datatable.js";

document.addEventListener("DOMContentLoaded", function () {
  initStudentsDatatable();
  let studentId = null;

  const campusSelect = document.getElementById("e-campus");
  const departmentSelect = document.getElementById("e-department");
  const programSelect = document.getElementById("e-program");

  window.onClickEditStudent = async function (id) {
    studentId = id;
    showAlert({
      icon: "loading",
      text: "Fetching details",
      showConfirmButton: false,
      allowEscapeKey: false,
      allowOutsideClick: false,
    });
    const { data } = await fetchStudentDetails(studentId);
    if (data.success) {
      document.getElementById("e-id-number").value = data.data.idNo;
      document.getElementById("e-first-name").value = data.data.firstName;
      document.getElementById("e-middle-name").value = data.data.middleName;
      document.getElementById("e-last-name").value = data.data.lastName;
      document.getElementById("e-year-level").value = data.data.yearLevel;
      document.getElementById("e-campus").value = data.data.campus;
      if (document.getElementById("e-campus").options.length > 1) {
        const departmentOptions = await fetchDepartmentsByCampus(
          data.data.campus
        );
        departmentSelect.innerHTML = "";
        departmentOptions.data.data.forEach((department) => {
          const option = document.createElement("option");
          option.value = department.id;
          option.textContent = department.code;
          departmentSelect.appendChild(option);
        });
      }
      document.getElementById("e-department").value = data.data.department;
      const programOptions = await fetchProgramsByDepartment(
        data.data.department
      );
      programSelect.innerHTML = "";
      programOptions.data.data.forEach((program) => {
        const option = document.createElement("option");
        option.value = program.id;
        option.textContent = program.name;
        programSelect.appendChild(option);
      });
      document.getElementById("e-program").value = data.data.program;
      Swal.close();
      openDrawer("editStudent", "Edit Student");
    }
  };

  campusSelect.addEventListener("change", async function () {
    campusSelect.disabled = true;
    departmentSelect.disabled = true;
    const departmentOptions = await fetchDepartmentsByCampus(
      campusSelect.value
    );
    departmentSelect.innerHTML = "";
    departmentOptions.data.data.forEach((department) => {
      const option = document.createElement("option");
      option.value = department.id;
      option.textContent = department.code;
      departmentSelect.appendChild(option);
    });
    departmentSelect.disabled = false;
    campusSelect.disabled = false;
    const event = new Event("change");
    departmentSelect.dispatchEvent(event);
  });
  departmentSelect.addEventListener("change", async function () {
    programSelect.disabled = true;
    const programOptions = await fetchProgramsByDepartment(
      departmentSelect.value
    );
    programSelect.innerHTML = "";
    programOptions.data.data.forEach((program) => {
      const option = document.createElement("option");
      option.value = program.id;
      option.textContent = program.name;
      programSelect.appendChild(option);
    });
    programSelect.disabled = false;
  });

  const editForm = document.getElementById("edit-student-form");
  editForm.addEventListener("submit", async (e) => {
    showAlert({
      icon: "loading",
      text: "Updating details",
      showConfirmButton: false,
      allowEscapeKey: false,
      allowOutsideClick: false,
    });
    e.preventDefault();
    const formData = new FormData(editForm);
    const { data } = await updateStudentDetails(studentId, formData);
    if (data.success) {
      Swal.close();
      showAlert({
        icon: "success",
        text: data.message,
      });
      $("#tbl-students").DataTable().ajax.reload(null, false);
      closeDrawer("editStudent");
      editForm.reset();
    }
  });

  window.onClickDeactivateStudent = function (id, name) {
    showAlert({
      title: `Are you sure you want to deactivate ${name}?`,
      icon: "question",
      showCancelButton: true,
      cancelButtonText: "No, Cancel",
      confirmButtonText: "Yes, Deactivate",
      confirmButtonColor: "#d33",
      callback: async () => {
        const { data } = await toggleStudentStatus(id);
        if (data.success) {
          showAlert({
            icon: "success",
            text: data.message,
          });
          $("#tbl-students").DataTable().ajax.reload(null, false);
        }
      },
    });
  };

  window.onClickActivateStudent = function (id, name) {
    showAlert({
      title: `Are you sure you want to activate ${name}?`,
      icon: "question",
      showCancelButton: true,
      cancelButtonText: "No, Cancel",
      confirmButtonText: "Yes, Activate",
      confirmButtonColor: "#3085d6",
      callback: async () => {
        const { data } = await toggleStudentStatus(id);
        if (data.success) {
          showAlert({
            icon: "success",
            text: data.message,
          });
          $("#tbl-students").DataTable().ajax.reload(null, false);
        }
      },
    });
  };
  window.onClickDeleteStudent = function (id, name) {
    showAlert({
      title: `Are you sure you want to delete ${name}? This action cannot be undone.`,
      icon: "question",
      showCancelButton: true,
      cancelButtonText: "No, Cancel",
      confirmButtonText: "Yes, Delete",
      confirmButtonColor: "#d33",
      callback: async () => {
        const { data } = await deleteStudent(id);
        if (data.success) {
          showAlert({
            icon: "success",
            text: data.message,
          });
          $("#tbl-students").DataTable().ajax.reload(null, false);
        }
      },
    });
  };
  window.onClickResetPassword = function (id, name) {
    showAlert({
      text: `Are you sure you want to reset the password of ${name} to 'student123'?`,
      title: "Reset Password",
      icon: "question",
      showCancelButton: true,
      cancelButtonText: "No, Cancel",
      confirmButtonText: "Yes, Reset",
      confirmButtonColor: "#3085d6",
      callback: async () => {
        const { data } = await resetStudentPassword(id);
        if (data.success) {
          showAlert({
            icon: "success",
            text: data.message,
          });
          $("#tbl-students").DataTable().ajax.reload(null, false);
        }
      },
    });
  };

  window.onClickBulkImport = function () {
    Swal.fire({
      title: "Bulk Import Students",
      html: `
    <form id="bulk-import-form" enctype="multipart/form-data">
      <input type="file" name="student_file" accept=".xlsx" required />
      <div id="progress-container" style="display:none; margin-top: 15px;">
        <progress id="progress-bar" value="0" max="100" style="width:100%;"></progress>
        <p id="upload-status" style="margin-top: 5px; font-size: 14px;"></p>
      </div>
    </form>
  `,
      showCancelButton: true,
      cancelButtonText: "Cancel",
      confirmButtonText: "Import",
      confirmButtonColor: "#3085d6",
      allowOutsideClick: () => !Swal.isLoading(),
      showLoaderOnConfirm: true,
      preConfirm: async () => {
        const fileInput = document.querySelector('input[type="file"]');
        if (!fileInput.files.length) {
          Swal.showValidationMessage("Please select an .xlsx file to import.");
          return false;
        }
        const formData = new FormData();
        formData.append("student_file", fileInput.files[0]);
        const progressBar = document.getElementById("progress-bar");
        const progressContainer = document.getElementById("progress-container");
        const uploadStatus = document.getElementById("upload-status");

        progressContainer.style.display = "block";
        return new Promise((resolve) => {
          const xhr = new XMLHttpRequest();
          xhr.open("POST", `${baseUrl}/api/admin/students/bulk-import`, true);

          Swal.getCancelButton().style.display = "none";

          xhr.upload.onprogress = (event) => {
            if (event.lengthComputable) {
              const percent = Math.round((event.loaded / event.total) * 100);
              progressBar.value = percent;
              uploadStatus.textContent = `Uploading: ${percent}%`;
              if (percent >= 100) {
                progressBar.style.display = "none";
                uploadStatus.textContent = `Processing file, please wait...`;
              }
            }
          };

          xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
              try {
                const response = JSON.parse(xhr.responseText);

                if (response.progress === 100) {
                  let summaryHtml = `
              <p><strong>Imported:</strong> ${response.imported_count} / ${response.total_count}</p>
            `;
                  if (response.failed_data.length > 0) {
                    summaryHtml += `
                <p><strong>Failed Data:</strong> 
                <br/>
                  <details>
                    <summary>Click to view details</summary>
                    <pre>${JSON.stringify(response.failed_data, null, 2)}</pre>
                  </details>
                </p>
              `;
                  }

                  Swal.fire({
                    icon: "success",
                    title: "Import Completed",
                    html: summaryHtml,
                    width: 600,
                  }).then(() => {
                    $("#tbl-students").DataTable().ajax.reload(null, false);
                    resolve();
                  });
                }
              } catch (err) {
                Swal.fire({
                  icon: "error",
                  title: "Error",
                  text: "Invalid server response. Please try again.",
                });
              }
            }
          };

          xhr.onerror = () => {
            Swal.fire({
              icon: "error",
              title: "Upload Error",
              text: "Network error or server unavailable.",
            });
          };

          xhr.send(formData);
        });
      },
    });
  };
});
