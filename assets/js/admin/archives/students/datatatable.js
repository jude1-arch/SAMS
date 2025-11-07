export const initStudentsDatatable = () => {
  return $("#tbl-archived-students").DataTable({
    columnControl: ["order", ["orderAsc", "orderDesc", "spacer", "search"]],
    ordering: {
      indicators: false,
      handler: false,
    },
    columnDefs: [
      {
        target: 4,
        columnControl: [
          [
            {
              extend: "searchList",
              options: [
                { value: "1st", label: "1st" },
                { value: "2nd", label: "2nd" },
                { value: "3rd", label: "3rd" },
                { value: "4th", label: "4th" },
                { value: "Graduate", label: "Graduate" },
              ],
            },
          ],
        ],
      },
      {
        target: 8,
        columnControl: [
          [
            {
              extend: "searchList",
              options: [
                { label: "Yes", value: 1 },
                { label: "No", value: 0 },
              ],
            },
          ],
        ],
      },
      {
        target: 9,
        columnControl: [
          [
            {
              extend: "searchList",
              options: [
                { label: "Active", value: 1 },
                { label: "Inactive", value: 0 },
              ],
            },
          ],
        ],
      },
      {
        target: [5, 6, 7],
        columnControl: [["searchList"]],
      },
      { target: [8], columnControl: [] },
      { target: [9], columnControl: [], visible: false },
    ],
    processing: true,
    serverSide: true,
    ajax: {
      url: baseUrl + "/api/admin/archives/students",
      type: "GET",
      data: function (d) {
        d.search = d.search.value || "";
        d.page = Math.floor(d.start / d.length) + 1;
        d.limit = d.length;
        if (d.order.length > 0) {
          const colIndex = d.order[0].column;
          const dir = d.order[0].dir;
          const colMap = {
            0: "id_number",
            1: "first_name",
            2: "middle_name",
            3: "last_name",
            4: "year_level",
            5: "campus",
            6: "department",
            7: "program",
            8: null,
            9: "id",
          };
          d.sortColumn = colMap[colIndex] || "id";
          d.sortOrder = dir;
        }
      },
      dataSrc: function (json) {
        return json.data.map((student) => [
          student.id_number,
          student.first_name,
          student.middle_name,
          student.last_name,
          student.year_level,
          student.campus,
          student.department,
          student.program,
          null,
          student.id,
        ]);
      },
    },
    columns: [
      {
        title: "ID Number",
      },
      { title: "First Name" },
      { title: "Middle Name", width: "150px" },
      { title: "Last Name" },
      { title: "Year Level", orderable: false },
      { title: "Campus", orderable: false },
      { title: "Department", orderable: false },
      { title: "Program", orderable: false },
      {
        title: "Actions",
        orderable: false,
        width: "100px",
        render: function (data, type, row) {
          const id = row[row.length - 1];
          return `
              <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-2 rounded" onclick="onClickRestoreStudent(${id})">Restore</button>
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

export const initHeadAdminStudentsDatatable = () => {
  return $("#tbl-archived-students").DataTable({
    columnControl: ["order", ["orderAsc", "orderDesc", "spacer", "search"]],
    ordering: {
      indicators: false,
      handler: false,
    },
    columnDefs: [
      {
        target: 4,
        columnControl: [
          [
            {
              extend: "searchList",
              options: [
                { value: "1st", label: "1st" },
                { value: "2nd", label: "2nd" },
                { value: "3rd", label: "3rd" },
                { value: "4th", label: "4th" },
                { value: "Graduate", label: "Graduate" },
              ],
            },
          ],
        ],
      },
      {
        target: 8,
        columnControl: [
          [
            {
              extend: "searchList",
              options: [
                { label: "Yes", value: 1 },
                { label: "No", value: 0 },
              ],
            },
          ],
        ],
      },
      {
        target: 9,
        columnControl: [
          [
            {
              extend: "searchList",
              options: [
                { label: "Active", value: 1 },
                { label: "Inactive", value: 0 },
              ],
            },
          ],
        ],
      },
      {
        target: [5, 6, 7],
        columnControl: [["searchList"]],
      },
      { target: [8, 9], visible: false },
    ],
    processing: true,
    serverSide: true,
    ajax: {
      url: baseUrl + "/api/admin/archives/students",
      type: "GET",
      data: function (d) {
        d.search = d.search.value || "";
        d.page = Math.floor(d.start / d.length) + 1;
        d.limit = d.length;
        if (d.order.length > 0) {
          const colIndex = d.order[0].column;
          const dir = d.order[0].dir;
          const colMap = {
            0: "id_number",
            1: "first_name",
            2: "middle_name",
            3: "last_name",
            4: "year_level",
            5: "campus",
            6: "department",
            7: "program",
            8: "has_account",
            9: "is_active",
            10: null,
            11: "id",
          };
          d.sortColumn = colMap[colIndex] || "id";
          d.sortOrder = dir;
        }
      },
      dataSrc: function (json) {
        return json.data.map((student) => [
          student.id_number,
          student.first_name,
          student.middle_name,
          student.last_name,
          student.year_level,
          student.campus,
          student.department,
          student.program,
          student.has_account,
          student.is_active,
          null,
          student.id,
        ]);
      },
    },
    columns: [
      {
        title: "ID Number",
      },
      { title: "First Name" },
      { title: "Middle Name", width: "150px" },
      { title: "Last Name" },
      { title: "Year Level", orderable: false },
      { title: "Campus", orderable: false },
      { title: "Department", orderable: false },
      { title: "Program", orderable: false },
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
      end: 0,
    },
    language: {
      searchPlaceholder:
        "Search by ID Number, First Name, Middle Name or Last Name",
    },
  });
};
