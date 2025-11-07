import { resetErrDisplay } from "../../../utils/form.js";
import { resetPassword } from "../api.js";
import { csrfField } from "../variables.js";
import { setFormState } from "./setFormState.js";

export const resetPasswordAction = async ({ target }) => {
  resetErrDisplay();
  setFormState(true);
  const formData = new FormData(target);
  const { data, csrfToken } = await resetPassword({
    form: target,
    formData,
  });
  if (csrfField.length > 0) {
    csrfField[0].value = csrfToken;
  }

  if (data.success) {
    // Show success message and redirect
    const successDiv = document.createElement("div");
    successDiv.className =
      "w-80 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4";
    successDiv.innerHTML = `
      <div class="flex items-start">
        <i class="fi fi-rr-check-circle mr-2 mt-1"></i>
        <div>
          <p class="font-medium">Password reset successful!</p>
          <p class="text-sm mt-1">${data.message}</p>
          <p class="text-sm mt-2">Redirecting to login...</p>
        </div>
      </div>
    `;

    // Insert before the form
    const form = document.getElementById("reset-password-form");
    form.parentNode.insertBefore(successDiv, form);

    // Hide the form
    form.style.display = "none";

    // Redirect after 3 seconds
    setTimeout(() => {
      window.location.href = data.redirectTo;
    }, 3000);
  }

  setFormState(false);
};
