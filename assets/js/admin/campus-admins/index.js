import { showAlert } from "../../utils/alert.js";
import { togglePasswordVisibility } from "../../utils/dom/togglePassword.js";
import { resetErrDisplay } from "../../utils/form.js";
import {
  activateCampusAdmin,
  addCampusAdmin,
  deactivateCampusAdmin,
  deleteCampusAdmin,
  getCampusAdminDetail,
  resetCampusAdminPassword,
  updateCampusAdmin,
} from "./api.js";
import { initCampusAdminsDatatable } from "./datatable.js";

document.addEventListener("DOMContentLoaded", () => {
  const addCampusAdminForm = document.getElementById("add-campus-admin-form");
  const editCampusAdminForm = document.getElementById("edit-campus-admin-form");
  const firstNameField = document.getElementById("first-name");
  const lastNameField = document.getElementById("last-name");
  const usernameField = document.getElementById("username");
  let campusAdminId = 0;

  firstNameField?.addEventListener("input", () => {
    if (firstNameField.value.length > 0) {
      usernameField.value = createUsername(
        firstNameField.value,
        lastNameField.value
      );
    }
  });
  lastNameField?.addEventListener("input", () => {
    if (lastNameField.value.length > 0) {
      usernameField.value = createUsername(
        firstNameField.value,
        lastNameField.value
      );
    }
  });

  function createUsername(firstName, lastName) {
    const firstPart = firstName.trim().toLowerCase().replace(/\s+/g, ".");
    const lastPart = lastName.trim().toLowerCase().replace(/\s+/g, ".");
    return lastPart ? `${firstPart}.${lastPart}` : firstPart;
  }

  togglePasswordVisibility({
    showPasswordButton: document.getElementById("show-password-button"),
    passwordField: document.getElementById("password"),
  });
  window.onClickAddCampusAdmin = () => {
    openDrawer("addCampusAdmin", "Add Campus Admin");
  };

  if (addCampusAdminForm) {
    addCampusAdminForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      resetErrDisplay();
      const { target } = e;
      const csrfField = target.querySelectorAll('input[name="_csrf_token"]');
      const formData = new FormData(target);
      const { data, csrfToken } = await addCampusAdmin({
        form: target,
        formData,
      });
      if (csrfField.length > 0) {
        csrfField.forEach((_, i) => {
          csrfField[i].value = csrfToken;
        });
      }
      if (data.success) {
        closeDrawer("addCampusAdmin");
        showAlert({
          text: data.message,
        });
        $("#tbl-campus-admins").DataTable().ajax.reload();
      }
    });
  }

  if (editCampusAdminForm) {
    editCampusAdminForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      resetErrDisplay();
      const { target } = e;
      const csrfField = target.querySelectorAll('input[name="_csrf_token"]');
      const formData = new FormData(target);
      formData.append("id", campusAdminId);
      const { data, csrfToken } = await updateCampusAdmin({
        form: target,
        formData: Object.fromEntries(formData.entries()),
      });
      if (csrfField.length > 0) {
        csrfField.forEach((_, i) => {
          csrfField[i].value = csrfToken;
        });
      }
      if (data.success) {
        closeDrawer("editCampusAdmin");
        showAlert({
          text: data.message,
        });
        $("#tbl-campus-admins").DataTable().ajax.reload();
      }
    });
  }

  window.onClickEditCampusAdmin = async (id) => {
    showAlert({
      icon: "loading",
      text: "Fetching details",
      showConfirmButton: false,
      allowEscapeKey: false,
      allowOutsideClick: false,
    });
    const { data } = await getCampusAdminDetail(id);
    if (data.success) {
      Swal.close();
      openDrawer("editCampusAdmin", "Edit Campus Admin");

      document.getElementById("e-first-name").value = data.data.first_name;
      document.getElementById("e-middle-name").value = data.data.middle_name;
      document.getElementById("e-last-name").value = data.data.last_name;
      document.getElementById("e-campus").value = data.data.campus;
      document.getElementById("e-username").value = data.data.username;
      campusAdminId = data.data.id;
      requestAnimationFrame(() => {
        document.getElementById("e-first-name").focus();
      });
    }
  };

  window.onClickDeactivateCampusAdmin = (id, username) => {
    Swal.fire({
      title: "Are you sure?",
      html: `The campus admin <b>${username}</b> account will be deactivated.`,
      icon: "question",
      showCancelButton: true,
      confirmButtonText: "Yes, deactivate it!",
      cancelButtonText: "No, cancel!",
    }).then(async (result) => {
      if (result.isConfirmed) {
        const { data } = await deactivateCampusAdmin(id);
        if (data.success) {
          showAlert({
            text: data.message,
          });
          $("#tbl-campus-admins").DataTable().ajax.reload();
        }
      }
    });
  };

  window.onClickActivateCampusAdmin = (id, username) => {
    Swal.fire({
      title: "Are you sure?",
      html: `The campus admin <b>${username}</b> account will be activated.`,
      icon: "question",
      showCancelButton: true,
      confirmButtonText: "Yes, activate it!",
      cancelButtonText: "No, cancel!",
    }).then(async (result) => {
      if (result.isConfirmed) {
        const { data } = await activateCampusAdmin(id);
        if (data.success) {
          showAlert({
            text: data.message,
          });
          $("#tbl-campus-admins").DataTable().ajax.reload();
        }
      }
    });
  };

  window.onClickResetPassword = (id, username) => {
    Swal.fire({
      title: "Are you sure?",
      html: `The campus admin <b>${username}</b> account password will be reset.`,
      icon: "question",
      showCancelButton: true,
      confirmButtonText: "Yes, reset it!",
      cancelButtonText: "No, cancel!",
    }).then(async (result) => {
      if (result.isConfirmed) {
        const { data } = await resetCampusAdminPassword(id);
        if (data.success) {
          showAlert({
            text: data.message,
          });
          $("#tbl-campus-admins").DataTable().ajax.reload();
        }
      }
    });
  };

  window.onClickDeleteCampusAdmin = (id, username) => {
    Swal.fire({
      title: "Are you sure?",
      html: `The campus admin <b>${username}</b> account will be deleted.`,
      icon: "question",
      showCancelButton: true,
      confirmButtonText: "Yes, delete it!",
      cancelButtonText: "No, cancel!",
    }).then(async (result) => {
      if (result.isConfirmed) {
        const { data } = await deleteCampusAdmin(id);
        if (data.success) {
          showAlert({
            text: data.message,
          });
          $("#tbl-campus-admins").DataTable().ajax.reload();
        }
      }
    });
  };

  initCampusAdminsDatatable();
});
