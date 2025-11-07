import { campusGrid } from "./datatable.js";
import { bindCampusEvents } from "./events.js";
import { campusTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  campusGrid.render(campusTable);
  bindCampusEvents();
});
