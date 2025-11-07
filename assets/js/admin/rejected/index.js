import { rejectedViewGrid } from "./datatable.js";
import { bindRejectedEvents } from "./events.js";
import { rejectedTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  rejectedViewGrid.render(rejectedTable);
  bindRejectedEvents();
  $("#filterByApplicationType").selectize();
  $("#filterByScholarship").selectize();
  $("#filterByCampus").selectize();
  $("#filterByDepartment").selectize();
  $("#filterByProgram").selectize();
  $(
    "#filterByApplicationType, #filterByScholarship, #filterByCampus, #filterByDepartment, #filterByProgram"
  ).on("change", function () {
    let newUrl = baseUrl + "/api/admin/rejected";
    const url = new URL(newUrl, window.location.origin);
    url.searchParams.set(
      "applicationType",
      $("#filterByApplicationType").val()
    );
    url.searchParams.set("scholarshipId", $("#filterByScholarship").val());
    url.searchParams.set("campus", $("#filterByCampus").val());
    url.searchParams.set("department", $("#filterByDepartment").val());
    url.searchParams.set("program", $("#filterByProgram").val());
    rejectedViewGrid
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
});
