import {
  cancelScholarshipButton,
  formEnabled,
  nameField,
  saveScholarshipButton,
  setFormEnabledValue,
} from "../variables.js";

export const setFormState = () => {
  setFormEnabledValue(!formEnabled);
  [nameField].forEach((el) => el.toggleAttribute("readonly", !formEnabled));
  saveScholarshipButton.toggleAttribute("disabled", !formEnabled);
  cancelScholarshipButton.toggleAttribute("disabled", !formEnabled);
  saveScholarshipButton.innerHTML = formEnabled
    ? `<i class="fi fi-rr-disk pt-1"></i> Save`
    : `<div class="spinner"></div> <span class="text-primary">Saving</span>`;
};
