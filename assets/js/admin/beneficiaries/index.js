import { beneficiaryViewGrid } from "./datatable.js";
import { bindBeneficiaryEvents } from "./events.js";
import { beneficiaryTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  beneficiaryViewGrid.render(beneficiaryTable);
  bindBeneficiaryEvents();
  
<<<<<<< HEAD
   const filterByApplicationType = $("#filterByApplicationType").selectize();
=======
  const filterByApplicationType = $("#filterByApplicationType").selectize();
>>>>>>> 59a3d2134048898fbbdbd23e95e8790795303433
  const filterByScholarship = $("#filterByScholarship").selectize();
  const filterByCampus = $("#filterByCampus").selectize();
  const filterByDepartment = $("#filterByDepartment").selectize();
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
      const res = await response.json();
      const departments = res.data;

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

  $(
    "#filterByApplicationType, #filterByScholarship, #filterByCampus, #filterByDepartment, #filterByProgram"
  ).on("change", function () {
    let newUrl = baseUrl + "/api/admin/beneficiaries";
    const url = new URL(newUrl, window.location.origin);
    url.searchParams.set(
      "applicationType",
      $("#filterByApplicationType").val()
    );
    url.searchParams.set("scholarshipId", $("#filterByScholarship").val());
    url.searchParams.set("campus", $("#filterByCampus").val());
    url.searchParams.set("department", $("#filterByDepartment").val());
    url.searchParams.set("program", $("#filterByProgram").val());
    beneficiaryViewGrid
      .updateConfig({
        server: {
          url: url.toString(),
          then: (data) =>
            data.data.map((beneficiary) => [
              beneficiary.student_id_no,
              beneficiary.fullname,
              beneficiary.student_year_level,
              beneficiary.campus,
              beneficiary.student_department,
              beneficiary.student_program,
              beneficiary.status,
              beneficiary.application_type,
              beneficiary.id,
              beneficiary.submitted_at,
            ]),
          total: (data) => data.total,
        },
      })
      .forceRender();
  });
});