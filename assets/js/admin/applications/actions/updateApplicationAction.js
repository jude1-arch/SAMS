import { showAlert } from "../../../utils/alert.js";
import { resetErrDisplay } from "../../../utils/form.js";
import { updateScholarship } from "../api.js";
import { scholarshipGrid } from "../datatable.js";
import { csrfField } from "../variables.js";
import { setFormState } from "./setFormState.js";

export const updateScholarshipAction = async ({ target, id }) => {
  resetErrDisplay();
  setFormState();
  const formData = new FormData(target);
  formData.append("id", id);
  const requirements = document.getElementsByName("e-requirements");
  formData.delete("e-requirements");
  const reqValues = [];
  requirements.forEach((v) => {
    reqValues.push(v.value);
  });
  formData.append("e-requirements", JSON.stringify(reqValues));
  const { data, csrfToken } = await updateScholarship({
    form: target,
    formData: Object.fromEntries(formData.entries()),
  });
  if (csrfField.length > 0) {
    csrfField.forEach((_, i) => {
      csrfField[i].value = csrfToken;
    });
  }
  if (data.success) {
    closeDrawer("editScholarship");
    showAlert({
      text: data.message,
    });
    scholarshipGrid.forceRender();
  }
  setFormState();
};
