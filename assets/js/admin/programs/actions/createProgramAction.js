import { showAlert } from "../../../utils/alert.js";
import { resetErrDisplay } from "../../../utils/form.js";
import { createProgram } from "../api.js";
import { programGrid } from "../datatable.js";
import { csrfField } from "../variables.js";
import { setFormState } from "./setFormState.js";

export const createProgramAction = async ({ target }) => {
  resetErrDisplay();
  setFormState();
  const formData = new FormData(target);
  const { data, csrfToken } = await createProgram({
    form: target,
    formData,
  });
  if (csrfField.length > 0) {
    csrfField.forEach((_, i) => {
      csrfField[i].value = csrfToken;
    });
  }
  if (data.success) {
    closeDrawer("addProgram");
    showAlert({
      text: data.message,
    });
    programGrid.forceRender();
  }
  setFormState();
};
