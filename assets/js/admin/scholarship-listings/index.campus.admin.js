import { initDataTable } from "./datatable.js";
import { bindScholarshipEvents } from "./events.js";

document.addEventListener("DOMContentLoaded", () => {
  bindScholarshipEvents();
  initDataTable();
});
