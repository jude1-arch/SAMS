import { departmentGrid } from "./datatable.js";
import { bindDepartmentEvents } from "./events.js";
import { departmentTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  departmentGrid.render(departmentTable);
  bindDepartmentEvents();
});
