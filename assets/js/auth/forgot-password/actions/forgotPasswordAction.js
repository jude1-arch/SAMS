import { resetErrDisplay } from "../../../utils/form.js";
import { forgotPassword } from "../api.js";
import { csrfField } from "../variables.js";
import { setFormState } from "./setFormState.js";

export const forgotPasswordAction = async ({ target }) => {
  resetErrDisplay();
  setFormState(true);
  const formData = new FormData(target);
  const { data, csrfToken } = await forgotPassword({
    form: target,
    formData,
  });
  if (csrfField.length > 0) {
    csrfField[0].value = csrfToken;
  }

  if (data.success) {
    // Show success message
    const successDiv = document.createElement("div");
    successDiv.className =
      "w-80 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4";
    successDiv.innerHTML = `
      <div class="flex items-start">
        <i class="fi fi-rr-check-circle mr-2 mt-1"></i>
        <div>
          <p class="font-medium">Reset link sent!</p>
          <p class="text-sm mt-1">${data.message}</p>
        </div>
      </div>
    `;

    // Insert before the form
    const form = document.getElementById("forgot-password-form");
    form.parentNode.insertBefore(successDiv, form);

    // Clear the form
    target.reset();

    // Auto-remove success message after 30 seconds
    setTimeout(() => {
      if (successDiv.parentNode) {
        successDiv.remove();
      }
    }, 30000);
  }

  setFormState(false);
};
