export const loginForm = document.getElementById("login-form");
export const usernameField = document.getElementById("username");
export const passwordField = document.getElementById("password");
export const showPasswordButton = document.getElementById(
  "show-password-button"
);
export const loginButton = document.getElementById("login-button");
export const csrfField = document.getElementsByName("_csrf_token");

export let formEnabled = true;
export const setFormEnabledValue = (value) => {
  formEnabled = value;
};
