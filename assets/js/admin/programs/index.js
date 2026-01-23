import { programViewGrid } from "./datatable.js";
import { programTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  programViewGrid.render(programTable);
  
  // Initialize selectize for all dropdowns
  // $("#filterByCampus").selectize();
  // $("#filterByDepartment").selectize();

  // Event listener for filter changes (Campus, Department, etc.)
  $("#filterByCampus, #filterByDepartment").on("change", function () {
    const campusId = $("#filterByCampus").val();
    const departmentCode = $("#filterByDepartment").val();

    // Create the URL with the necessary search parameters
    const url = new URL(baseUrl + "/api/admin/programs", window.location.origin);

    // Add campus and department filters to the URL
    if (campusId && campusId !== "") {
      url.searchParams.set("campusId", campusId);
    }
    if (departmentCode && departmentCode !== "") {
      url.searchParams.set("departmentCode", departmentCode);
    }

    // Update the program table with new data
    programViewGrid
      .updateConfig({
        server: {
          url: url.toString(),
          then: (data) =>
            data.data.map((program) => [
              program.department,
              program.code,
              program.description,
              program.campus,
              program.id,
            ]),
          total: (data) => data.total,
        },
      })
      .forceRender();
  });

  // Event listener for campus filter change
  window.onChangeFilterByCampus = (el) => {
    const campusId = el.value;
    const departmentCode = $("#filterByDepartment").val(); // Get the current department filter value

    const url = new URL(baseUrl + "/api/admin/programs", window.location.origin);

    // Add campus and department filters to the URL
    if (campusId && campusId !== "") {
      url.searchParams.set("campusId", campusId);
    }
    if (departmentCode && departmentCode !== "") {
      url.searchParams.set("departmentCode", departmentCode);
    }

    // Update the program table with new data
    programViewGrid
      .updateConfig({
        server: {
          url: url.toString(),
          then: (data) =>
            data.data.map((program) => [
              program.department,
              program.code,
              program.description,
              program.campus,
              program.id,
            ]),
          total: (data) => data.total,
        },
      })
      .forceRender();
  };

  // Event listener for department filter change
  window.onChangeFilterByDepartment = (el) => {
    const departmentCode = el.value;
    const campusId = $("#filterByCampus").val(); // Get the current campus filter value

    const url = new URL(baseUrl + "/api/admin/programs", window.location.origin);

    // Add campus and department filters to the URL
    if (departmentCode && departmentCode !== "") {
      url.searchParams.set("departmentCode", departmentCode);
    }
    if (campusId && campusId !== "") {
      url.searchParams.set("campusId", campusId);
    }

    // Update the program table with new data
    programViewGrid
      .updateConfig({
        server: {
          url: url.toString(),
          then: (data) =>
            data.data.map((program) => [
              program.department,
              program.code,
              program.description,
              program.campus,
              program.id,
            ]),
          total: (data) => data.total,
        },
      })
      .forceRender();
  };
});
