import {
  cancelDepartmentButton,
  departmentAddressField,
  departmentNameField,
  formEnabled,
  saveDepartmentButton,
  setFormEnabledValue,
} from "../variables.js";

export const setFormState = () => {
  setFormEnabledValue(!formEnabled);
  [departmentNameField, departmentAddressField].forEach((el) =>
    el.toggleAttribute("readonly", !formEnabled)
  );
  saveDepartmentButton.toggleAttribute("disabled", !formEnabled);
  cancelDepartmentButton.toggleAttribute("disabled", !formEnabled);
  saveDepartmentButton.innerHTML = formEnabled
    ? `<i class="fi fi-rr-disk pt-1"></i> Save`
    : `<div class="spinner"></div> <span class="text-primary">Saving</span>`;
};
