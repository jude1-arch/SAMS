import { rejectedGrid } from "./datatable.js";
import { bindRejectedEvents } from "./events.js";
import { rejectedTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  rejectedGrid.render(rejectedTable);
  bindRejectedEvents();
<<<<<<< HEAD
  $("#filterByApplicationType").selectize();
  $("#filterByScholarship").selectize();
  $("#filterByDepartment").selectize();
  $("#filterByProgram").selectize();
  $(
    "#filterByApplicationType, #filterByScholarship, #filterByDepartment, #filterByProgram"
  ).on("change", function () {
    let newUrl = baseUrl + "/api/admin/rejected";
    const url = new URL(newUrl, window.location.origin);
    url.searchParams.set(
      "applicationType",
      $("#filterByApplicationType").val()
    );
    url.searchParams.set("scholarshipId", $("#filterByScholarship").val());

    url.searchParams.set("department", $("#filterByDepartment").val());
    url.searchParams.set("program", $("#filterByProgram").val());
    rejectedGrid
      .updateConfig({
        server: {
          url: url.toString(),
          then: (data) =>
            data.data.map((rejected) => [
              rejected.student_id_no,
              rejected.fullname,
              rejected.student_year_level,
              rejected.campus,
              rejected.student_department,
              rejected.student_program,
              rejected.status,
              rejected.rejection_remarks,
              rejected.application_type,
              rejected.scholarship,
              rejected.id,
              rejected.submitted_at,
            ]),
          total: (data) => data.total,
        },
      })
      .forceRender();
  });
=======
  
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
>>>>>>> 59a3d2134048898fbbdbd23e95e8790795303433
});
