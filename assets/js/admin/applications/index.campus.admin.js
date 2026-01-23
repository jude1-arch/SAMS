import { applicationGrid } from "./datatable.js";
import { bindApplicationEvents } from "./events.js";
import { applicationTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  applicationGrid.render(applicationTable);
  bindApplicationEvents();
  const filterByApplicationType = $("#filterByApplicationType").selectize();
  const filterByScholarship = $("#filterByScholarship").selectize();
  const filterByCampus = $("#filterByCampus").selectize();

  const departmentSelect = document.getElementById("filterByDepartment");
  const departmentOptions = [];
  if (departmentSelect) {
    Array.from(departmentSelect.options).forEach((option) => {
      departmentOptions.push({
        value: option.value,
        text: option.text,
        id: option.dataset.id || option.value,
      });
    });
  }

  const filterByDepartment = $("#filterByDepartment").selectize({
    options: departmentOptions,
    labelField: "text",
    valueField: "value",
    searchField: ["text"],
  });
  const filterByProgram = $("#filterByProgram").selectize();

  const filterByCampusSelectize = filterByCampus[0]?.selectize;
  const filterByDepartmentSelectize = filterByDepartment[0]?.selectize;
  const filterByProgramSelectize = filterByProgram[0]?.selectize;

  async function loadDepartmentsByCampus(campusId) {
    if (!campusId) {
      if (filterByDepartmentSelectize) {
        filterByDepartmentSelectize.clearOptions();
        filterByDepartmentSelectize.addOption({
          value: "",
          text: "All Departments",
        });
        filterByDepartmentSelectize.setValue("", true);
      }
      document.getElementById("filterByDepartmentContainer").style.display =
        "none";
      document.getElementById("filterByProgramContainer").style.display =
        "none";
      if (filterByProgramSelectize) {
        filterByProgramSelectize.clearOptions();
        filterByProgramSelectize.addOption({ value: "", text: "All Programs" });
        filterByProgramSelectize.setValue("", true);
      }
      return;
    }

    try {
      const response = await fetch(
        `${baseUrl}/api/admin/departments/campus/${campusId}`
      );
      const departments = await response.json();

      if (filterByDepartmentSelectize) {
        filterByDepartmentSelectize.clearOptions();
        filterByDepartmentSelectize.addOption({
          value: "",
          text: "All Departments",
        });
        departments.forEach((dept) => {
          filterByDepartmentSelectize.addOption({
            value: dept.code,
            text: dept.code,
            id: dept.id,
          });
        });
        filterByDepartmentSelectize.setValue("", true);
      }

      document.getElementById("filterByDepartmentContainer").style.display =
        "flex";
      document.getElementById("filterByProgramContainer").style.display =
        "none";
      if (filterByProgramSelectize) {
        filterByProgramSelectize.clearOptions();
        filterByProgramSelectize.addOption({ value: "", text: "All Programs" });
        filterByProgramSelectize.setValue("", true);
      }
    } catch (error) {
      console.error("Error loading departments:", error);
    }
  }

  async function loadProgramsByDepartment(departmentCode) {
    if (!departmentCode) {
      if (filterByProgramSelectize) {
        filterByProgramSelectize.clearOptions();
        filterByProgramSelectize.addOption({ value: "", text: "All Programs" });
        filterByProgramSelectize.setValue("", true);
      }
      document.getElementById("filterByProgramContainer").style.display =
        "none";
      return;
    }

    const selectedOption = filterByDepartmentSelectize.options[departmentCode];
    const departmentId = selectedOption?.id;

    if (!departmentId) {
      console.error("Department ID not found");
      return;
    }

    try {
      const response = await fetch(
        `${baseUrl}/api/admin/programs/department/${departmentId}`
      );
      const res = await response.json();
      const programs = res.data;
      if (filterByProgramSelectize) {
        filterByProgramSelectize.clearOptions();
        filterByProgramSelectize.addOption({ value: "", text: "All Programs" });
        programs.forEach((program) => {
          filterByProgramSelectize.addOption({
            value: program.code,
            text: program.code,
          });
        });
        filterByProgramSelectize.setValue("", true);
      }

      document.getElementById("filterByProgramContainer").style.display =
        "flex";
    } catch (error) {
      console.error("Error loading programs:", error);
    }
  }

  if (filterByCampusSelectize) {
    filterByCampusSelectize.on("change", function (value) {
      loadDepartmentsByCampus(value);
    });
  }

  if (filterByDepartmentSelectize) {
    filterByDepartmentSelectize.on("change", function (value) {
      loadProgramsByDepartment(value);
    });
  }
});
