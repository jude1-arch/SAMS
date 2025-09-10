import { loginAction } from "../actions/loginAction.js";
import { loginForm } from "../variables.js";
export const bindFormEvents = () => {
  // On Login
  loginForm.addEventListener("submit", async (e) => {
    e.preventDefault();
    const { target } = e;
    loginAction({ target });
  });
};
