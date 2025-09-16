import { beneficiaryViewGrid } from "./datatable.js";
import { bindBeneficiaryEvents } from "./events.js";
import { beneficiaryTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  beneficiaryViewGrid.render(beneficiaryTable);
  bindBeneficiaryEvents();
});
