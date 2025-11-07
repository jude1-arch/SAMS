import { forgotPasswordAction } from "../actions/forgotPasswordAction.js";

export const bindFormEvents = () => {
  const form = document.getElementById("forgot-password-form");
  if (form) {
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      forgotPasswordAction(e);
    });
  }
};
