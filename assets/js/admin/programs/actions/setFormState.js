import {
  cancelProgramButton,
  formEnabled,
  programCodeField,
  programDescriptionField,
  saveProgramButton,
  setFormEnabledValue,
} from "../variables.js";

export const setFormState = () => {
  setFormEnabledValue(!formEnabled);
  [programCodeField, programDescriptionField].forEach((el) =>
    el.toggleAttribute("readonly", !formEnabled)
  );
  saveProgramButton.toggleAttribute("disabled", !formEnabled);
  cancelProgramButton.toggleAttribute("disabled", !formEnabled);
  saveProgramButton.innerHTML = formEnabled
    ? `<i class="fi fi-rr-disk pt-1"></i> Save`
    : `<div class="spinner"></div> <span class="text-primary">Saving</span>`;
};
