import {
  activateButton,
  firstNameField,
  formEnabled,
  idNoField,
  lastNameField,
  setFormEnabledValue,
  showPasswordButton,
} from "../variables.js";

export const setFormState = () => {
  setFormEnabledValue(!formEnabled);
  [idNoField, firstNameField, lastNameField].forEach((el) =>
    el.toggleAttribute("readonly", !formEnabled)
  );
  showPasswordButton.toggleAttribute("disabled", !formEnabled);
  activateButton.toggleAttribute("disabled", !formEnabled);

  activateButton.innerHTML = formEnabled
    ? "Verify"
    : `<div class="spinner"></div> <span class="text-primary">Verifying</span>`;
};
