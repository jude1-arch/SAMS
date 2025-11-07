import { applicationGrid } from "./datatable.js";
import { bindApplicationEvents } from "./events.js";
import { applicationTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  applicationGrid.render(applicationTable);
  bindApplicationEvents();
});
