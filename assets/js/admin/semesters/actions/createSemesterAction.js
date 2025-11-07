import { showAlert } from "../../../utils/alert.js";
import { resetErrDisplay } from "../../../utils/form.js";
import { createSemester } from "../api.js";
import { semesterGrid } from "../datatable.js";
import { csrfField } from "../variables.js";
import { setFormState } from "./setFormState.js";

export const createSemesterAction = async ({ target }) => {
  resetErrDisplay();
  setFormState();
  const formData = new FormData(target);
  const { data, csrfToken } = await createSemester({
    form: target,
    formData,
  });
  if (csrfField.length > 0) {
    csrfField.forEach((_, i) => {
      csrfField[i].value = csrfToken;
    });
  }
  if (data.success) {
    closeDrawer("addSemester");
    showAlert({
      text: data.message,
    });
    semesterGrid.forceRender();
  }
  setFormState();
};
