export const setFormState = (isSubmitting = false) => {
  const submitButton = document.getElementById("forgot-password-button");
  const inputs = document.querySelectorAll(
    "#forgot-password-form input[type='text'], #forgot-password-form input[type='email']"
  );

  if (isSubmitting) {
    submitButton.disabled = true;
    submitButton.innerHTML =
      '<i class="fi fi-rr-spinner animate-spin"></i> Sending...';
    inputs.forEach((input) => (input.readonly = true));
  } else {
    submitButton.disabled = false;
    submitButton.innerHTML = "Send Reset Link";
    inputs.forEach((input) => (input.readonly = false));
  }
};
