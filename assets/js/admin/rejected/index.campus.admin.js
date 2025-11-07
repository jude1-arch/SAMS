import { rejectedGrid } from "./datatable.js";
import { bindRejectedEvents } from "./events.js";
import { rejectedTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  rejectedGrid.render(rejectedTable);
  bindRejectedEvents();
});
