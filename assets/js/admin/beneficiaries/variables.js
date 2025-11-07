export const beneficiaryTable = document.getElementById("tbl-beneficiaries");

export const csrfField = document.getElementsByName("_csrf_token");

export let formEnabled = true;
export const setFormEnabledValue = (value) => {
  formEnabled = value;
};
