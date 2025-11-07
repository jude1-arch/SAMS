export const campusTable = document.getElementById("tbl-campuses");

export const addCampusForm = document.getElementById("add-campus-form");
export const campusNameField = document.getElementById("name");
export const campusAddressField = document.getElementById("address");
export const saveCampusButton = document.getElementById("save-campus-button");
export const cancelCampusButton = document.getElementById(
  "cancel-campus-button"
);

export const editCampusButton =
  document.getElementsByName("edit-campus-button");
export const editCampusForm = document.getElementById("edit-campus-form");
export const eCampusNameField = document.getElementById("e-name");
export const eCampusAddressField = document.getElementById("e-address");
export const udpateCampusButton = document.getElementById(
  "update-campus-button"
);
export const cancelUpdateCampusButton = document.getElementById(
  "cancel-update-campus-button"
);

export const deleteCampusButton = document.getElementsByName(
  "delete-campus-button"
);

export const csrfField = document.getElementsByName("_csrf_token");

export let formEnabled = true;
export const setFormEnabledValue = (value) => {
  formEnabled = value;
};
