import { semesterViewGrid } from "./datatable.js";
import { semesterTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  semesterViewGrid.render(semesterTable);
});
