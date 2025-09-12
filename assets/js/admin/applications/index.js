import { applicationViewGrid } from "./datatable.js";
import { bindApplicationEvents } from "./events.js";
import { applicationTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  applicationViewGrid.render(applicationTable);
  bindApplicationEvents();
});
