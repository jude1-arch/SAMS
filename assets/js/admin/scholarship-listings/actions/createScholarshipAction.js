import { showAlert } from "../../../utils/alert.js";
import { resetErrDisplay } from "../../../utils/form.js";
import { createScholarship } from "../api.js";
import { scholarshipGrid } from "../datatable.js";
import { csrfField } from "../variables.js";
import { setFormState } from "./setFormState.js";

export const createScholarshipAction = async ({ target }) => {
  resetErrDisplay();
  setFormState();
  const formData = new FormData(target);
  const requirements = document.getElementsByName("requirements");
  formData.delete("requirements");
  const reqValues = [];
  requirements.forEach((v) => {
    reqValues.push(v.value);
  });
  formData.append("requirements", JSON.stringify(reqValues));
  const { data, csrfToken } = await createScholarship({
    form: target,
    formData,
  });
  if (csrfField.length > 0) {
    csrfField.forEach((_, i) => {
      csrfField[i].value = csrfToken;
    });
  }
  if (data.success) {
    closeDrawer("addScholarship");
    showAlert({
      text: data.message,
    });
    scholarshipGrid.forceRender();
  }
  setFormState();
};
