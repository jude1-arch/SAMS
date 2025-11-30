import { beneficiaryGrid } from "./datatable.js";
import { bindBeneficiaryEvents } from "./events.js";
import { beneficiaryTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  beneficiaryGrid.render(beneficiaryTable);
  bindBeneficiaryEvents();
  
  const filterByApplicationType = $("#filterByApplicationType").selectize();
  const filterByScholarship = $("#filterByScholarship").selectize();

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

  const filterByDepartmentSelectize = filterByDepartment[0]?.selectize;
  const filterByProgramSelectize = filterByProgram[0]?.selectize;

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

  if (filterByDepartmentSelectize) {
    filterByDepartmentSelectize.on("change", function (value) {
      loadProgramsByDepartment(value);
    });
  }
});
