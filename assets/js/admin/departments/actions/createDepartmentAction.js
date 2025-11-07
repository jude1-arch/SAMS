import { showAlert } from "../../../utils/alert.js";
import { resetErrDisplay } from "../../../utils/form.js";
import { createDepartment } from "../api.js";
import { departmentGrid } from "../datatable.js";
import { csrfField } from "../variables.js";
import { setFormState } from "./setFormState.js";

export const createDepartmentAction = async ({ target }) => {
  resetErrDisplay();
  setFormState();
  const formData = new FormData(target);
  const { data, csrfToken } = await createDepartment({
    form: target,
    formData,
  });
  if (csrfField.length > 0) {
    csrfField.forEach((_, i) => {
      csrfField[i].value = csrfToken;
    });
  }
  if (data.success) {
    closeDrawer("addDepartment");
    showAlert({
      text: data.message,
    });
    departmentGrid.forceRender();
  }
  setFormState();
};
