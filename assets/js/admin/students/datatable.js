export const initStudentsDatatable = () => {
  return $("#tbl-students").DataTable({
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
      { target: [10], columnControl: [] },
    ],
    processing: true,
    serverSide: true,
    ajax: {
      url: baseUrl + "/api/admin/students",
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
      {
        title: "Account Activated?",
        orderable: false,
        render: function (data) {
          return data == "Yes"
            ? `<div class="text-green-600 text-sm py-1 px-2 w-max">Yes</div>`
            : `<div class="text-primary text-sm py-1 px-2 w-max">No</div>`;
        },
      },
      {
        title: "Status",
        orderable: false,
        render: function (data) {
          return data == 0
            ? `<div class="bg-primary text-white rounded-md text-sm py-1 px-2 w-max">Inactive</div>`
            : `<div class="bg-green-600 text-white rounded-md text-sm py-1 px-2 w-max">Active</div>`;
        },
      },
      {
        title: "Actions",
        orderable: false,
        width: "220px",
        render: function (data, type, row) {
          const id = row[row.length - 1];
          const status = row[9];
          const hasAccount = row[8];
          const username = row[0];
          return `
            <div class="flex flex-row gap-2">
              <button title="Edit" onclick="onClickEditStudent(${id})" class="hover:bg-blue-100 text-blue-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                <i class="fi fi-tr-file-edit leading-none pt-0.5 text-lg"></i>
              </button>
              ${
                status == 1
                  ? `<button title="Deactivate" onclick="onClickDeactivateStudent(${id},'${username}')" class="hover:bg-yellow-100 text-yellow-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                <i class="fi fi-rr-ban leading-none pt-0.5 text-lg"></i>
              </button>`
                  : `
              <button title="Activate" onclick="onClickActivateStudent(${id},'${username}')" class="hover:bg-green-100 text-green-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                <i class="fi fi-rr-check leading-none pt-0.5 text-lg"></i>
              </button>`
              }
              <button title="Delete" onclick="onClickDeleteStudent(${id}, '${username}')" class="hover:bg-red-100 text-red-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                <i class="fi fi-rr-trash-xmark pt-0.5 text-lg"></i>
              </button>
            

            </div>
          `;
  // ${
  //               hasAccount == "Yes"
  //                 ? `
  //             <button title="Reset Password" onclick="onClickResetPassword(${id}, '${username}')" class="hover:bg-indigo-100 text-indigo-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
  //               <i class="fi fi-tr-password-lock pt-0.5 text-lg"></i>
  //             </button>
  //               `
  //                 : ""
  //             }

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
  return $("#tbl-students").DataTable({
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
      // { target: [7], visible: false },
    ],
    processing: true,
    serverSide: true,
    ajax: {
      url: baseUrl + "/api/admin/students",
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
      {
        title: "Account Activated?",
        orderable: false,
        render: function (data) {
          return data == "Yes"
            ? `<div class="text-green-600 text-sm py-1 px-2 w-max">Yes</div>`
            : `<div class="text-primary text-sm py-1 px-2 w-max">No</div>`;
        },
      },
      {
        title: "Status",
        orderable: false,
        render: function (data) {
          return data == 0
            ? `<div class="bg-primary text-white rounded-md text-sm py-1 px-2 w-max">Inactive</div>`
            : `<div class="bg-green-600 text-white rounded-md text-sm py-1 px-2 w-max">Active</div>`;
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
      end: 0,
    },
    language: {
      searchPlaceholder:
        "Search by ID Number, First Name, Middle Name or Last Name",
    },
  });
};
