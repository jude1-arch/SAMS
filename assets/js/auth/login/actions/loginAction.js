import { resetErrDisplay } from "../../../utils/form.js";
import { login } from "../api.js";
import { csrfField } from "../variables.js";
import { setFormState } from "./setFormState.js";

export const loginAction = async ({ target }) => {
  resetErrDisplay();
  setFormState();
  const formData = new FormData(target);
  const { data, csrfToken } = await login({
    form: target,
    formData,
  });
  if (csrfField.length > 0) {
    csrfField[0].value = csrfToken;
  }
  if (data.success) {
    window.location.replace(data.redirectTo);
  }
  setFormState();
};
