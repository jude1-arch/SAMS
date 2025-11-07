import { initArchivedBeneficiariesDatatable } from "./datatatable.js";

document.addEventListener("DOMContentLoaded", function () {
  initArchivedBeneficiariesDatatable();
  window.onClickRestoreBeneficiary = function (id) {
    Swal.fire({
      title: "Are you sure?",
      text: "You are about to restore this beneficiary.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonText: "Yes, restore it!",
      cancelButtonText: "No, cancel!",
    }).then((result) => {
      if (result.isConfirmed) {
        restoreBeneficiary(id);
      }
    });
  };

  const restoreBeneficiary = (id) => {
    fetch(`${baseUrl}/api/admin/archives/beneficiaries/${id}/restore`, {
      method: "PUT",
    }).then((response) => {
      if (response.ok) {
        Swal.fire({
          title: "Restored!",
          text: "The beneficiary has been restored.",
          icon: "success",
        }).then(() => {
          $("#tbl-archived-beneficiaries").DataTable().ajax.reload(null, false);
        });
      } else {
        Swal.fire({
          title: "Error!",
          text: "There was an error restoring the beneficiary.",
          icon: "error",
        });
      }
    });
  };
});
