export const departmentTable = document.getElementById("tbl-departments");

export const addDepartmentForm = document.getElementById("add-department-form");
export const departmentNameField = document.getElementById("code");
export const departmentAddressField = document.getElementById("description");
export const saveDepartmentButton = document.getElementById(
  "save-department-button"
);
export const cancelDepartmentButton = document.getElementById(
  "cancel-department-button"
);

export const editDepartmentButton = document.getElementsByName(
  "edit-department-button"
);
export const editDepartmentForm = document.getElementById(
  "edit-department-form"
);
export const eDepartmentCodeField = document.getElementById("e-code");
export const eDepartmentDescriptionField =
  document.getElementById("e-description");
export const udpateDepartmentButton = document.getElementById(
  "update-department-button"
);
export const cancelUpdateDepartmentButton = document.getElementById(
  "cancel-update-department-button"
);

export const deleteDepartmentButton = document.getElementsByName(
  "delete-department-button"
);

export const csrfField = document.getElementsByName("_csrf_token");

export let formEnabled = true;
export const setFormEnabledValue = (value) => {
  formEnabled = value;
};
