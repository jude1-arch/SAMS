export const initCampusAdminsDatatable = () => {
  $("#tbl-campus-admins").DataTable({
    columnControl: ["order", ["orderAsc", "orderDesc", "spacer", "search"]],
    ordering: {
      indicators: false,
      handler: false,
    },
    columnDefs: [
      {
        target: 5,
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
        target: [4],
        columnControl: [["searchList"]],
      },
      { target: [6], columnControl: [] },
      { target: [7], visible: false },
    ],
    processing: true,
    serverSide: true,
    ajax: {
      url: baseUrl + "/api/admin/campus-admins",
      type: "GET",
      data: function (d) {
        d.search = d.search.value || "";
        d.page = Math.floor(d.start / d.length) + 1;
        d.limit = d.length;
        if (d.order.length > 0) {
          const colIndex = d.order[0].column;
          const dir = d.order[0].dir;
          const colMap = {
            0: "username",
            1: "first_name",
            2: "middle_name",
            3: "last_name",
            4: "campus",
            5: "is_active",
            6: "actions",
            7: "id",
          };
          d.sortColumn = colMap[colIndex] || "id";
          d.sortOrder = dir;
        }
      },
      dataSrc: function (json) {
        return json.data.map((user) => [
          user.username,
          user.first_name,
          user.middle_name,
          user.last_name,
          user.campus,
          user.is_active,
          null,
          user.id,
        ]);
      },
    },
    columns: [
      {
        title: "Username",
      },
      { title: "First Name" },
      { title: "Middle Name", width: "150px" },
      { title: "Last Name" },
      { title: "Campus", orderable: false },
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
          const status = row[5];
          const username = row[0];
          return `
            <div class="flex flex-row gap-2">
              <button title="Edit" onclick="onClickEditCampusAdmin(${id})" class="hover:bg-blue-100 text-blue-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                <i class="fi fi-tr-file-edit leading-none pt-0.5 text-lg"></i>
              </button>
              ${
                status == 1
                  ? `<button title="Deactivate" onclick="onClickDeactivateCampusAdmin(${id},'${username}')" class="hover:bg-yellow-100 text-yellow-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                <i class="fi fi-rr-ban leading-none pt-0.5 text-lg"></i>
              </button>`
                  : `
              <button title="Activate" onclick="onClickActivateCampusAdmin(${id},'${username}')" class="hover:bg-green-100 text-green-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                <i class="fi fi-rr-check leading-none pt-0.5 text-lg"></i>
              </button>`
              }
              <button title="Delete" onclick="onClickDeleteCampusAdmin(${id}, '${username}')" class="hover:bg-red-100 text-red-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                <i class="fi fi-rr-trash-xmark pt-0.5 text-lg"></i>
              </button>
              <button title="Reset Password" onclick="onClickResetPassword(${id}, '${username}')" class="hover:bg-indigo-100 text-indigo-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                <i class="fi fi-tr-password-lock pt-0.5 text-lg"></i>
              </button>
            </div>
          `;
        },
      },
    ],
    autoWidth: false,
    scrollX: true,
    scrollCollapse: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    order: [[1, "asc"]],
    searching: true,
    fixedColumns: {
      start: 1,
      end: 1,
    },
    language: {
      searchPlaceholder: "Search by campus admin name or username...",
    },
  });
};
