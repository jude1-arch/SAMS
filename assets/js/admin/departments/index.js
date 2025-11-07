import { departmentViewGrid } from "./datatable.js";
import { departmentTable } from "./variables.js";

document.addEventListener("DOMContentLoaded", () => {
  departmentViewGrid.render(departmentTable);
  window.onChangeFilterByCampus = (el) => {
    const campusId = el.value;

    const url = new URL(
      baseUrl + "/api/admin/departments",
      window.location.origin
    );

    if (campusId && campusId !== "") {
      url.searchParams.set("campusId", campusId);
    }
    departmentViewGrid
      .updateConfig({
        server: {
          url: url.toString(),
          then: (data) =>
            data.data.map((department) => [
              department.code,
              department.description,
              department.campus,
              department.id,
            ]),
          total: (data) => data.total,
        },
      })
      .forceRender();
  };
});
