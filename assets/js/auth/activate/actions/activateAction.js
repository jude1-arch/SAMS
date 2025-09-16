import { showAlert } from "../../../utils/alert.js";
import { resetErrDisplay } from "../../../utils/form.js";
import { activate } from "../api.js";
import { csrfField } from "../variables.js";
import { setFormState } from "./setFormState.js";

export const activateAction = async ({ target }) => {
  resetErrDisplay();
  setFormState();
  const formData = new FormData(target);
  const { data, csrfToken } = await activate({
    form: target,
    formData,
  });
  if (csrfField.length > 0) {
    csrfField[0].value = csrfToken;
  }
  if (data.success) {
    showAlert({
      title: "Account Verified",
      text: data.message,
      icon: "success",
      callback: () => {
        window.location.replace(data.redirectTo);
      },
    });
  }
  setFormState();
};
