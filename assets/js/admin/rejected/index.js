import { rejectedViewGrid } from "./datatable.js";
import { bindRejectedEvents } from "./events.js";
import { rejectedTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  rejectedViewGrid.render(rejectedTable);
  bindRejectedEvents();
});
