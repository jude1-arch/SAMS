import { activateAction } from "../actions/activateAction.js";
import { activateForm } from "../variables.js";
export const bindFormEvents = () => {
  // On Activate
  activateForm.addEventListener("submit", async (e) => {
    e.preventDefault();
    const { target } = e;
    activateAction({ target });
  });
};
