import { resetPasswordAction } from "../actions/resetPasswordAction.js";

export const bindFormEvents = () => {
  const form = document.getElementById("reset-password-form");
  if (form) {
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      resetPasswordAction(e);
    });
  }

  const passwordField = document.getElementById("password");
  const confirmPasswordField = document.getElementById("confirm-password");

  if (passwordField && confirmPasswordField) {
    const validatePasswordMatch = () => {
      const errorSpan = document.getElementById("confirm-password-err");
      if (
        confirmPasswordField.value &&
        passwordField.value !== confirmPasswordField.value
      ) {
        errorSpan.textContent = "Passwords do not match";
        confirmPasswordField.setCustomValidity("Passwords do not match");
      } else {
        errorSpan.textContent = "";
        confirmPasswordField.setCustomValidity("");
      }
    };

    passwordField.addEventListener("input", validatePasswordMatch);
    confirmPasswordField.addEventListener("input", validatePasswordMatch);
  }
};
