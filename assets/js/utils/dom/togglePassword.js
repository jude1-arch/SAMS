export const togglePasswordVisibility = ({
  showPasswordButton,
  passwordField,
}) => {
  showPasswordButton?.addEventListener("click", () => {
    showPasswordButton.children[0].classList.toggle("fi-rr-eye-crossed");
    if (passwordField.type === "password") {
      showPasswordButton.title = "Hide password";
      return (passwordField.type = "text");
    }
    showPasswordButton.title = "Show password";
    passwordField.type = "password";
  });
};
