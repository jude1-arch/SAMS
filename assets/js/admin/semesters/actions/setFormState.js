import {
  cancelSemesterButton,
  endYearField,
  formEnabled,
  saveSemesterButton,
  semesterField,
  setFormEnabledValue,
  startYearField,
} from "../variables.js";

export const setFormState = () => {
  setFormEnabledValue(!formEnabled);
  [semesterField, startYearField, endYearField].forEach((el) =>
    el.toggleAttribute("readonly", !formEnabled)
  );
  saveSemesterButton.toggleAttribute("disabled", !formEnabled);
  cancelSemesterButton.toggleAttribute("disabled", !formEnabled);
  saveSemesterButton.innerHTML = formEnabled
    ? `<i class="fi fi-rr-disk pt-1"></i> Save`
    : `<div class="spinner"></div> <span class="text-primary">Saving</span>`;
};
