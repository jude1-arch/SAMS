import { initHeadDataTable } from "./datatable.js";
import { bindScholarshipAnyEvents } from "./events.js";

document.addEventListener("DOMContentLoaded", () => {
  bindScholarshipAnyEvents();
  initHeadDataTable();
});
