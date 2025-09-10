import { departmentViewGrid } from "./datatable.js";
import { departmentTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  departmentViewGrid.render(departmentTable);
});
