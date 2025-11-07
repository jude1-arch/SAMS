import { togglePasswordVisibility } from "../../utils/dom/togglePassword.js";
import { bindFormEvents } from "./events/formEvent.js";
import { passwordField, showPasswordButton } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  bindFormEvents();
  togglePasswordVisibility({
    passwordField,
    showPasswordButton,
  });
});
