export const programTable = document.getElementById("tbl-programs");

export const addProgramForm = document.getElementById("add-program-form");
export const departmentField = document.getElementById("department");
export const programCodeField = document.getElementById("code");
export const programDescriptionField = document.getElementById("description");
export const saveProgramButton = document.getElementById("save-program-button");
export const cancelProgramButton = document.getElementById(
  "cancel-program-button"
);

export const editProgramButton = document.getElementsByName(
  "edit-program-button"
);
export const editProgramForm = document.getElementById("edit-program-form");
export const eDepartmentField = document.getElementById("e-department");
export const eProgramCodeField = document.getElementById("e-code");
export const eProgramDescriptionField =
  document.getElementById("e-description");
export const udpateProgramButton = document.getElementById(
  "update-program-button"
);
export const cancelUpdateProgramButton = document.getElementById(
  "cancel-update-program-button"
);

export const deleteProgramButton = document.getElementsByName(
  "delete-program-button"
);

export const csrfField = document.getElementsByName("_csrf_token");

export let formEnabled = true;
export const setFormEnabledValue = (value) => {
  formEnabled = value;
};
