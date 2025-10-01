import { showAlert } from "../../utils/alert.js";
import { togglePasswordVisibility } from "../../utils/dom/togglePassword.js";
import { resetErrDisplay } from "../../utils/form.js";
import { addCampusAdmin } from "./api.js";
import { initCampusAdminsDatatable } from "./datatable.js";

document.addEventListener("DOMContentLoaded", () => {
  const addCampusAdminForm = document.getElementById("add-campus-admin-form");
  const editCampusAdminForm = document.getElementById("edit-campus-admin-form");
  const firstNameField = document.getElementById("first-name");
  const lastNameField = document.getElementById("last-name");
  const usernameField = document.getElementById("username");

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

  initCampusAdminsDatatable();
});
