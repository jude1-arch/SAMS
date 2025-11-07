import { showAlert } from "../../../utils/alert.js";
import { resetErrDisplay } from "../../../utils/form.js";
import { updateDepartment } from "../api.js";
import { departmentGrid } from "../datatable.js";
import { csrfField } from "../variables.js";
import { setFormState } from "./setFormState.js";

export const updateDepartmentAction = async ({ target, id }) => {
  resetErrDisplay();
  setFormState();
  const formData = new FormData(target);
  formData.append("id", id);
  const { data, csrfToken } = await updateDepartment({
    form: target,
    formData: Object.fromEntries(formData.entries()),
  });
  if (csrfField.length > 0) {
    csrfField.forEach((_, i) => {
      csrfField[i].value = csrfToken;
    });
  }
  if (data.success) {
    closeDrawer("editDepartment");
    showAlert({
      text: data.message,
    });
    departmentGrid.forceRender();
  }
  setFormState();
};
