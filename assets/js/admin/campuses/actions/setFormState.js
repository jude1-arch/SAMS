import {
  campusAddressField,
  campusNameField,
  cancelCampusButton,
  formEnabled,
  saveCampusButton,
  setFormEnabledValue,
} from "../variables.js";

export const setFormState = () => {
  setFormEnabledValue(!formEnabled);
  [campusNameField, campusAddressField].forEach((el) =>
    el.toggleAttribute("readonly", !formEnabled)
  );
  saveCampusButton.toggleAttribute("disabled", !formEnabled);
  cancelCampusButton.toggleAttribute("disabled", !formEnabled);
  saveCampusButton.innerHTML = formEnabled
    ? `<i class="fi fi-rr-disk pt-1"></i> Save`
    : `<div class="spinner"></div> <span class="text-primary">Saving</span>`;
};
