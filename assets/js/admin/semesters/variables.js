export const semesterTable = document.getElementById("tbl-semesters");

export const addSemesterForm = document.getElementById("add-semester-form");
export const semesterField = document.getElementById("semester");
export const startYearField = document.getElementById("start-year");
export const endYearField = document.getElementById("end-year");
export const saveSemesterButton = document.getElementById(
  "save-semester-button"
);
export const cancelSemesterButton = document.getElementById(
  "cancel-semester-button"
);

export const editSemesterButton = document.getElementsByName(
  "edit-semester-button"
);
export const editSemesterForm = document.getElementById("edit-semester-form");
export const eSemesterField = document.getElementById("e-semester");
export const eStartYearField = document.getElementById("e-start-year");
export const eEndYearField = document.getElementById("e-end-year");
export const udpateSemesterButton = document.getElementById(
  "update-semester-button"
);
export const cancelUpdateSemesterButton = document.getElementById(
  "cancel-update-semester-button"
);

export const deleteSemesterButton = document.getElementsByName(
  "delete-semester-button"
);

export const csrfField = document.getElementsByName("_csrf_token");

export let formEnabled = true;
export const setFormEnabledValue = (value) => {
  formEnabled = value;
};
