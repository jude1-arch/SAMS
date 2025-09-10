import {
  formEnabled,
  loginButton,
  passwordField,
  setFormEnabledValue,
  showPasswordButton,
  usernameField,
} from "../variables.js";

export const setFormState = () => {
  setFormEnabledValue(!formEnabled);
  [usernameField, passwordField].forEach((el) =>
    el.toggleAttribute("readonly", !formEnabled)
  );
  showPasswordButton.toggleAttribute("disabled", !formEnabled);
  loginButton.toggleAttribute("disabled", !formEnabled);

  loginButton.innerHTML = formEnabled
    ? "Login"
    : `<div class="spinner"></div> <span class="text-primary">Logging in</span>`;
};
