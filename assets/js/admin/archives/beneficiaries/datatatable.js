export const initArchivedBeneficiariesDatatable = () => {
  return $("#tbl-archived-beneficiaries").DataTable({
    columnControl: ["order", ["orderAsc", "orderDesc", "spacer", "search"]],
    ordering: {
      indicators: false,
      handler: false,
    },
    columnDefs: [],
    processing: true,
    serverSide: true,
    ajax: {
      url: baseUrl + "/api/admin/archives/beneficiaries",
      type: "GET",
      data: function (d) {
        d.search = d.search.value || "";
        d.page = Math.floor(d.start / d.length) + 1;
        d.limit = d.length;
        if (d.order.length > 0) {
          const colIndex = d.order[0].column;
          const dir = d.order[0].dir;
          const colMap = {
            0: "student_id_no",
            1: "scholarship",
            2: "student_first_name",
            3: "student_middle_name",
            4: "student_last_name",
            5: "student_year_level",
            6: "campus",
            7: "department",
            8: "program",
            9: "application_type",
            10: "id",
          };
          d.sortColumn = colMap[colIndex] || "id";
          d.sortOrder = dir;
        }
      },
      dataSrc: function (json) {
        return json.data.map((application) => [
          application.student_id_no,
          application.scholarship,
          application.student_first_name,
          application.student_middle_name,
          application.student_last_name,
          application.student_year_level,
          application.campus,
          application.student_department,
          application.student_program,
          application.application_type,
          application.id,
        ]);
      },
    },
    columns: [
      { title: "ID Number" },
      { title: "Scholarship" },
      { title: "First Name" },
      { title: "Middle Name" },
      { title: "Last Name" },
      { title: "Year Level" },
      { title: "School" },
      { title: "Department" },
      { title: "Program" },
      { title: "Application Type" },
      {
        title: "Actions",
        orderable: false,
        searchable: false,
        width: "100px",
        render: function (data, type, row) {
          const id = row[10];
          return `
              <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-2 rounded" onclick="onClickRestoreBeneficiary(${id})">Restore</button>
            `;
        },
      },
    ],
    autoWidth: false,
    scrollX: true,
    scrollCollapse: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    order: [[0, "asc"]],
    searching: true,
    fixedColumns: {
      start: 1,
      end: 1,
    },
    language: {
      searchPlaceholder:
        "Search by ID Number, First Name, Middle Name or Last Name",
    },
  });
};

export const initHeadSupArchivedBeneficiariesDatatable = () => {
  return $("#tbl-archived-beneficiaries").DataTable({
    columnControl: ["order", ["orderAsc", "orderDesc", "spacer", "search"]],
    ordering: {
      indicators: false,
      handler: false,
    },
    columnDefs: [],
    processing: true,
    serverSide: true,
    ajax: {
      url: baseUrl + "/api/admin/archives/beneficiaries",
      type: "GET",
      data: function (d) {
        d.search = d.search.value || "";
        d.page = Math.floor(d.start / d.length) + 1;
        d.limit = d.length;
        if (d.order.length > 0) {
          const colIndex = d.order[0].column;
          const dir = d.order[0].dir;
          const colMap = {
            0: "student_id_no",
            1: "scholarship",
            2: "student_first_name",
            3: "student_middle_name",
            4: "student_last_name",
            5: "student_year_level",
            6: "campus",
            7: "department",
            8: "program",
            9: "application_type",
          };
          d.sortColumn = colMap[colIndex] || "id";
          d.sortOrder = dir;
        }
      },
      dataSrc: function (json) {
        return json.data.map((application) => [
          application.student_id_no,
          application.scholarship,
          application.student_first_name,
          application.student_middle_name,
          application.student_last_name,
          application.student_year_level,
          application.campus,
          application.student_department,
          application.student_program,
          application.application_type,
        ]);
      },
    },
    columns: [
      { title: "ID Number" },
      { title: "Scholarship" },
      { title: "First Name" },
      { title: "Middle Name" },
      { title: "Last Name" },
      { title: "Year Level" },
      { title: "School" },
      { title: "Department" },
      { title: "Program" },
      { title: "Application Type" },
    ],
    autoWidth: false,
    scrollX: true,
    scrollCollapse: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    order: [[0, "asc"]],
    searching: true,
    fixedColumns: {
      start: 1,
      end: 1,
    },
    language: {
      searchPlaceholder:
        "Search by ID Number, First Name, Middle Name or Last Name",
    },
  });
};
