import { beneficiaryGrid } from "./datatable.js";
import { bindBeneficiaryEvents } from "./events.js";
import { beneficiaryTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  beneficiaryGrid.render(beneficiaryTable);
  bindBeneficiaryEvents();
});
