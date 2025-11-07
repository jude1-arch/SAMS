export const setFormState = (isSubmitting = false) => {
  const submitButton = document.getElementById("reset-password-button");
  const inputs = document.querySelectorAll(
    "#reset-password-form input[type='password']"
  );

  if (isSubmitting) {
    submitButton.disabled = true;
    submitButton.innerHTML =
      '<i class="fi fi-rr-spinner animate-spin"></i> Resetting...';
    inputs.forEach((input) => (input.readonly = true));
  } else {
    submitButton.disabled = false;
    submitButton.innerHTML = "Reset Password";
    inputs.forEach((input) => (input.readonly = false));
  }
};
