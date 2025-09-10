import { scholarshipGrid } from "./datatable.js";
import { bindScholarshipEvents } from "./events.js";
import { scholarshipTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  scholarshipGrid.render(scholarshipTable);
  bindScholarshipEvents();
});
