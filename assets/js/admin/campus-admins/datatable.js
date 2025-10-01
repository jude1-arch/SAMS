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
      { target: [6], visible: false },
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
            6: "id",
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
          user.id,
        ]);
      },
    },
    columns: [
      { title: "Username" },
      { title: "First Name" },
      { title: "Middle Name" },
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
    ],
    autoWidth: false,
    scrollX: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    order: [[1, "asc"]],
    searching: true,
    fixedHeader: true,
    language: {
      searchPlaceholder: "Search by campus admin name or username...",
    },
  });
};
