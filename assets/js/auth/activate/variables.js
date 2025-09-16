export const activateForm = document.getElementById("activate-form");
export const idNoField = document.getElementById("id-no");
export const firstNameField = document.getElementById("first-name");
export const lastNameField = document.getElementById("last-name");
export const passwordField = document.getElementById("password");
export const showPasswordButton = document.getElementById(
  "show-password-button"
);
export const activateButton = document.getElementById("activate-button");
export const csrfField = document.getElementsByName("_csrf_token");

export let formEnabled = true;
export const setFormEnabledValue = (value) => {
  formEnabled = value;
};
