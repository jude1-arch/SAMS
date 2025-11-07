import { togglePasswordVisibility } from "../../utils/dom/togglePassword.js";
import { bindFormEvents } from "./events/formEvent.js";
import {
  confirmPasswordField,
  passwordField,
  showConfirmPasswordButton,
  showPasswordButton,
} from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  bindFormEvents();

  if (passwordField && showPasswordButton) {
    togglePasswordVisibility({
      passwordField,
      showPasswordButton,
    });
  }

  if (confirmPasswordField && showConfirmPasswordButton) {
    togglePasswordVisibility({
      passwordField: confirmPasswordField,
      showPasswordButton: showConfirmPasswordButton,
    });
  }
});
