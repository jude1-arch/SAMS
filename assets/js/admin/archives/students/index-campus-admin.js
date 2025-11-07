import { initStudentsDatatable } from "./datatatable.js";

document.addEventListener("DOMContentLoaded", function () {
  initStudentsDatatable();
  window.onClickRestoreStudent = function (id) {
    Swal.fire({
      title: "Are you sure?",
      text: "You are about to restore this student.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonText: "Yes, restore it!",
      cancelButtonText: "No, cancel!",
    }).then((result) => {
      if (result.isConfirmed) {
        restoreStudent(id);
      }
    });
  };

  const restoreStudent = (id) => {
    fetch(`${baseUrl}/api/admin/archives/students/${id}/restore`, {
      method: "PUT",
    }).then((response) => {
      if (response.ok) {
        Swal.fire({
          title: "Restored!",
          text: "The student has been restored.",
          icon: "success",
        }).then(() => {
          $("#tbl-archived-students").DataTable().ajax.reload(null, false);
        });
      } else {
        Swal.fire({
          title: "Error!",
          text: "There was an error restoring the student.",
          icon: "error",
        });
      }
    });
  };
});
