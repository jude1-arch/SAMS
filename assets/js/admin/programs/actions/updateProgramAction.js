import { showAlert } from "../../../utils/alert.js";
import { resetErrDisplay } from "../../../utils/form.js";
import { updateProgram } from "../api.js";
import { programGrid } from "../datatable.js";
import { csrfField } from "../variables.js";
import { setFormState } from "./setFormState.js";

export const updateProgramAction = async ({ target, id }) => {
  resetErrDisplay();
  setFormState();
  const formData = new FormData(target);
  formData.append("id", id);
  const { data, csrfToken } = await updateProgram({
    form: target,
    formData: Object.fromEntries(formData.entries()),
  });
  if (csrfField.length > 0) {
    csrfField.forEach((_, i) => {
      csrfField[i].value = csrfToken;
    });
  }
  if (data.success) {
    closeDrawer("editProgram");
    showAlert({
      text: data.message,
    });
    programGrid.forceRender();
  }
  setFormState();
};
