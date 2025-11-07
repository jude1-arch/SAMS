import { applicationViewGrid } from "./datatable.js";
import { bindApplicationEvents } from "./events.js";
import { applicationTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  applicationViewGrid.render(applicationTable);
  bindApplicationEvents();
  $("#filterByApplicationType").selectize();
  $("#filterByScholarship").selectize();
  $("#filterByCampus").selectize();
  $("#filterByDepartment").selectize();
  $("#filterByProgram").selectize();
  $(
    "#filterByApplicationType, #filterByScholarship, #filterByCampus, #filterByDepartment, #filterByProgram"
  ).on("change", function () {
    let newUrl = baseUrl + "/api/admin/applications";
    const url = new URL(newUrl, window.location.origin);
    url.searchParams.set(
      "applicationType",
      $("#filterByApplicationType").val()
    );
    url.searchParams.set("scholarshipId", $("#filterByScholarship").val());
    url.searchParams.set("campus", $("#filterByCampus").val());
    url.searchParams.set("department", $("#filterByDepartment").val());
    url.searchParams.set("program", $("#filterByProgram").val());
    applicationViewGrid
      .updateConfig({
        server: {
          url: url.toString(),
          then: (data) =>
            data.data.map((application) => [
              application.student_id_no,
              application.fullname,
              application.student_year_level,
              application.campus,
              application.student_department,
              application.student_program,
              application.status,
              application.application_type,
              application.id,
              application.scholarship,
              application.submitted_at,
            ]),
          total: (data) => data.total,
        },
      })
      .forceRender();
  });
});
