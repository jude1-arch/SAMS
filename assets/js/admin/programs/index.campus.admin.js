import { programGrid } from "./datatable.js";
import { bindProgramEvents } from "./events.js";
import { programTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  programGrid.render(programTable);
  bindProgramEvents();
});
