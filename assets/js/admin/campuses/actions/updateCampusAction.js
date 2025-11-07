import { showAlert } from "../../../utils/alert.js";
import { resetErrDisplay } from "../../../utils/form.js";
import { updateCampus } from "../api.js";
import { campusGrid } from "../datatable.js";
import { csrfField } from "../variables.js";
import { setFormState } from "./setFormState.js";

export const updateCampusAction = async ({ target, id }) => {
  resetErrDisplay();
  setFormState();
  const formData = new FormData(target);
  formData.append("id", id);
  const { data, csrfToken } = await updateCampus({
    form: target,
    formData: Object.fromEntries(formData.entries()),
  });
  if (csrfField.length > 0) {
    csrfField.forEach((_, i) => {
      csrfField[i].value = csrfToken;
    });
  }
  if (data.success) {
    closeDrawer("editCampus");
    showAlert({
      text: data.message,
    });
    campusGrid.forceRender();
  }
  setFormState();
};
