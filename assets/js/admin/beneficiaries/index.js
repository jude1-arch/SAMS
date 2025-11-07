import { beneficiaryViewGrid } from "./datatable.js";
import { bindBeneficiaryEvents } from "./events.js";
import { beneficiaryTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  beneficiaryViewGrid.render(beneficiaryTable);
  bindBeneficiaryEvents();
  $("#filterByApplicationType").selectize();
  $("#filterByScholarship").selectize();
  $("#filterByCampus").selectize();
  $("#filterByDepartment").selectize();
  $("#filterByProgram").selectize();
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
