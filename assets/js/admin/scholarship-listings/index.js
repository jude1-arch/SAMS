import { scholarshipViewGrid } from "./datatable.js";
import { bindScholarshipAnyEvents } from "./events.js";
import { scholarshipTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  scholarshipViewGrid.render(scholarshipTable);
  bindScholarshipAnyEvents();
});
