import { programViewGrid } from "./datatable.js";
import { programTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  programViewGrid.render(programTable);
});
