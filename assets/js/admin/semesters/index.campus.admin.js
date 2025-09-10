import { semesterGrid } from "./datatable.js";
import { bindSemesterEvents } from "./events.js";
import { semesterTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  semesterGrid.render(semesterTable);
  bindSemesterEvents();
});
