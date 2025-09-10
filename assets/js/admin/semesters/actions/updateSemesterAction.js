import { showAlert } from "../../../utils/alert.js";
import { resetErrDisplay } from "../../../utils/form.js";
import { updateSemester } from "../api.js";
import { semesterGrid } from "../datatable.js";
import { csrfField } from "../variables.js";
import { setFormState } from "./setFormState.js";

export const updateSemesterAction = async ({ target, id }) => {
  resetErrDisplay();
  setFormState();
  const formData = new FormData(target);
  formData.append("id", id);
  const { data, csrfToken } = await updateSemester({
    form: target,
    formData: Object.fromEntries(formData.entries()),
  });
  if (csrfField.length > 0) {
    csrfField.forEach((_, i) => {
      csrfField[i].value = csrfToken;
    });
  }
  if (data.success) {
    closeDrawer("editSemester");
    showAlert({
      text: data.message,
    });
    semesterGrid.forceRender();
  }
  setFormState();
};
