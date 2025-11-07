import { programViewGrid } from "./datatable.js";
import { programTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  programViewGrid.render(programTable);

  window.onChangeFilterByCampus = (el) => {
    const campusId = el.value;

    const url = new URL(
      baseUrl + "/api/admin/programs",
      window.location.origin
    );

    if (campusId && campusId !== "") {
      url.searchParams.set("campusId", campusId);
    }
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

  window.onChangeFilterByDepartment = (el) => {
    const departmentCode = el.value;

    const url = new URL(
      baseUrl + "/api/admin/programs",
      window.location.origin
    );

    if (departmentCode && departmentCode !== "") {
      url.searchParams.set("departmentCode", departmentCode);
    }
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
