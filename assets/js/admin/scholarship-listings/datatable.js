export const initDataTable = () => {
  const currentSemScholarships = $("#tbl-scholarship-listings").DataTable({
    searching: false,
    columnControl: ["order", ["orderAsc", "orderDesc", "spacer", "search"]],
    ordering: {
      indicators: false,
      handler: false,
    },
    columnDefs: [
      {
        target: 0,
        columnControl: [
          [
            {
              extend: "searchList",
              options: [
                { label: "Academic", value: "Academic" },
                { label: "Non-Academic", value: "Non-Academic" },
              ],
            },
          ],
        ],
      },
      {
        target: 5,
        columnControl: [["search"]],
      },
      {
        target: 3,
        columnControl: [["searchDateTime"]],
      },
      {
        target: 4,
        columnControl: [["searchNumber"]],
      },
      {
        target: 6,
        columnControl: [
          [
            {
              extend: "searchList",
              options: [
                { label: "Public", value: "Public" },
                { label: "Private", value: "Private" },
              ],
            },
          ],
        ],
      },
      {
        target: 7,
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
        target: [-1, 2],
        columnControl: [],
      },
    ],
    processing: true,
    serverSide: true,
    ajax: {
      url: baseUrl + "/api/admin/scholarships",
      type: "GET",
      data: function (d) {
        d.search = d.search.value || "";
        d.page = Math.floor(d.start / d.length) + 1;
        d.limit = d.length;
        if (d.order.length > 0) {
          const colIndex = d.order[0].column;
          const dir = d.order[0].dir;
          const colMap = {
            0: "type",
            1: "name",
            6: "campus",
          };
          d.sortColumn = colMap[colIndex] || "id";
          d.sortOrder = dir;
        }
      },
      dataSrc: function (json) {
        return json.data.map((scholarship) => [
          scholarship.type,
          scholarship.name,
          scholarship.requirements,
          scholarship.deadline,
          scholarship.amount,
          scholarship.sponsor,
          scholarship.offer_type,
          scholarship.is_active,
          scholarship.id,
        ]);
      },
    },
    columns: [
      { title: "Type" },
      {
        title: "Scholarship Name",
        render: function (data, type, row) {
          const id = row[8];
          return `<a href="javascript:void(0)" class="text-blue-600" onclick="onClickViewScholarship(${id})">${data}</a>`;
        },
      },
      {
        title: "Requirements",
        orderable: false,
        render: function (data) {
          if (!data) return "";
          const arr = data.split("|");
          let html = arr.map((req) => `<li>${req}</li>`).join("");
          return `
            <div class="inline-block relative group">
              ${
                arr.length > 1
                  ? `<div class="font-medium text-gray-700">${arr.length} Requirements</div>`
                  : `<div class="font-medium text-gray-700">1 Requirement</div>`
              }
              <div class="absolute z-50 hidden w-64 p-3 mt-2 text-sm text-left text-gray-700 bg-white border rounded-lg shadow-lg group-hover:block">
                <ul class="list-disc pl-4 space-y-1">${html}</ul>
              </div>
            </div>
          `;
        },
      },
      { title: "Deadline", orderable: false },
      {
        title: "Amount",
        orderable: false,
        render: function (data) {
          return `&#8369;${data}`;
        },
      },
      { title: "Sponsor", orderable: false },
      { title: "Funding", orderable: false },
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
        render: function (data, type, row) {
          const id = row[8];
          const status = row[7];
          return `
            <div class="inline-flex items-center gap-2 flex-wrap w-full">
              <button onclick="onClickEditScholarship(${id})" class="hover:bg-blue-100 text-blue-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                <i class="fi fi-tr-file-edit leading-none pt-0.5 text-lg"></i> Edit
              </button>
              ${
                status == 0
                  ? `<button onclick="onClickActivateScholarship(${id})" class="hover:bg-green-100 text-green-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                        <i class="fi fi-rr-progress-complete leading-none pt-0.5 text-lg"></i> Activate
                     </button>`
                  : `<button onclick="onClickDeactivateScholarship(${id})" class="hover:bg-primary/10 text-primary duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                        <i class="fi fi-rr-ban leading-none pt-0.5 text-lg"></i> Deactivate
                     </button>`
              }
            </div>
          `;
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
    fixedColumns: {
      start: 1,
      end: 0,
    },
    language: {
      searchPlaceholder: "Search by scholarship name or description...",
    },
  });
  const previousSemScholarships = $(
    "#tbl-previous-scholarship-listings"
  ).DataTable({
    searching: false,
    columnControl: ["order", ["orderAsc", "orderDesc", "spacer", "search"]],
    ordering: {
      indicators: false,
      handler: false,
    },
    columnDefs: [
      {
        target: 0,
        columnControl: [
          [
            {
              extend: "searchList",
              options: [
                { label: "Academic", value: "Academic" },
                { label: "Non-Academic", value: "Non-Academic" },
              ],
            },
          ],
        ],
      },
      {
        target: 5,
        columnControl: [["search"]],
      },
      {
        target: 3,
        columnControl: [["searchDateTime"]],
      },
      {
        target: 4,
        columnControl: [["searchNumber"]],
      },
      {
        target: 6,
        columnControl: [
          [
            {
              extend: "searchList",
              options: [
                { label: "Public", value: "Public" },
                { label: "Private", value: "Private" },
              ],
            },
          ],
        ],
      },
      {
        target: 7,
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
        target: [-1, 2],
        columnControl: [],
      },
    ],
    processing: true,
    serverSide: true,
    ajax: {
      url: baseUrl + "/api/admin/scholarships/previous",
      type: "GET",
      data: function (d) {
        d.search = d.search.value || "";
        d.page = Math.floor(d.start / d.length) + 1;
        d.limit = d.length;
        if (d.order.length > 0) {
          const colIndex = d.order[0].column;
          const dir = d.order[0].dir;
          const colMap = {
            0: "type",
            1: "name",
            6: "campus",
          };
          d.sortColumn = colMap[colIndex] || "id";
          d.sortOrder = dir;
        }
      },
      dataSrc: function (json) {
        return json.data.map((scholarship) => [
          scholarship.type,
          scholarship.name,
          scholarship.requirements,
          scholarship.deadline,
          scholarship.amount,
          scholarship.sponsor,
          scholarship.offer_type,
          scholarship.is_active,
          scholarship.id,
        ]);
      },
    },
    columns: [
      { title: "Type" },
      {
        title: "Scholarship Name",
        render: function (data, type, row) {
          const id = row[8];
          return `<a href="javascript:void(0)" class="text-blue-600" onclick="onClickViewScholarship(${id})">${data}</a>`;
        },
      },
      {
        title: "Requirements",
        orderable: false,
        render: function (data) {
          if (!data) return "";
          const arr = data.split("|");
          let html = arr.map((req) => `<li>${req}</li>`).join("");
          return `
            <div class="inline-block relative group">
              ${
                arr.length > 1
                  ? `<div class="font-medium text-gray-700">${arr.length} Requirements</div>`
                  : `<div class="font-medium text-gray-700">1 Requirement</div>`
              }
              <div class="absolute z-50 hidden w-64 p-3 mt-2 text-sm text-left text-gray-700 bg-white border rounded-lg shadow-lg group-hover:block">
                <ul class="list-disc pl-4 space-y-1">${html}</ul>
              </div>
            </div>
          `;
        },
      },
      { title: "Deadline", orderable: false },
      {
        title: "Amount",
        orderable: false,
        render: function (data) {
          return `&#8369;${data}`;
        },
      },
      { title: "Sponsor", orderable: false },
      { title: "Funding", orderable: false },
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
        title: "Action",
        orderable: false,
        render: function (data, type, row) {
          const id = row[8];
          const status = row[7];
          return `
            <div class="inline-flex items-center gap-2 flex-wrap w-full">
              <button onclick="onClickEditScholarship(${id})" class="hover:bg-blue-100 text-blue-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                <i class="fi fi-tr-file-edit leading-none pt-0.5 text-lg"></i> Edit
              </button>
              ${
                status == 0
                  ? `<button onclick="onClickActivateScholarship(${id})" class="hover:bg-green-100 text-green-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                        <i class="fi fi-rr-progress-complete leading-none pt-0.5 text-lg"></i> Activate
                     </button>`
                  : `<button onclick="onClickDeactivateScholarship(${id})" class="hover:bg-primary/10 text-primary duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                        <i class="fi fi-rr-ban leading-none pt-0.5 text-lg"></i> Deactivate
                     </button>`
              }
            </div>
          `;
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
    fixedColumns: {
      start: 1,
      end: 0,
    },
    language: {
      searchPlaceholder: "Search by scholarship name or description...",
    },
  });

  document
    .querySelector('button[data-target="current-semester-tab"]')
    .addEventListener("shown-tw-tab", function () {
      currentSemScholarships.columns.adjust().draw(false, null);
    });
  document
    .querySelector('button[data-target="previous-semesters-tab"]')
    .addEventListener("shown-tw-tab", function () {
      previousSemScholarships.columns.adjust().draw(false, null);
    });
};

export const initHeadDataTable = () => {
  const currentSemScholarships = $("#tbl-scholarship-listings").DataTable({
    columnControl: ["order", ["orderAsc", "orderDesc", "spacer", "search"]],
    ordering: {
      indicators: false,
      handler: false,
    },
    columnDefs: [
      {
        target: 0,
        columnControl: [
          [
            {
              extend: "searchList",
              options: [
                { label: "Academic", value: "Academic" },
                { label: "Non-Academic", value: "Non-Academic" },
              ],
            },
          ],
        ],
      },
      {
        target: 5,
        columnControl: [["search"]],
      },
      {
        target: 3,
        columnControl: [["searchDateTime"]],
      },
      {
        target: 4,
        columnControl: [["searchNumber"]],
      },
      {
        target: 6,
        columnControl: [
          [
            {
              extend: "searchList",
              options: [
                { label: "Public", value: "Public" },
                { label: "Private", value: "Private" },
              ],
            },
          ],
        ],
      },
      {
        target: 7,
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
        target: [2],
        columnControl: [],
      },
      {
        target: [8],
        columnControl: [["searchList"]],
      },
    ],
    processing: true,
    serverSide: true,
    ajax: {
      url: baseUrl + "/api/admin/scholarships",
      type: "GET",
      data: function (d) {
        d.search = d.search.value || "";
        d.page = Math.floor(d.start / d.length) + 1;
        d.limit = d.length;
        if (d.order.length > 0) {
          const colIndex = d.order[0].column;
          const dir = d.order[0].dir;
          const colMap = {
            0: "type",
            1: "name",
            6: "campus",
          };
          d.sortColumn = colMap[colIndex] || "id";
          d.sortOrder = dir;
        }
      },
      dataSrc: function (json) {
        return json.data.map((scholarship) => [
          scholarship.type,
          scholarship.name,
          scholarship.requirements,
          scholarship.deadline,
          scholarship.amount,
          scholarship.sponsor,
          scholarship.offer_type,
          scholarship.is_active,
          scholarship.campus,
          scholarship.id,
        ]);
      },
    },
    columns: [
      { title: "Type" },
      {
        title: "Scholarship Name",
        render: function (data, type, row) {
          const id = row[9];
          return `<a href="javascript:void(0)" class="text-blue-600" onclick="onClickViewScholarship(${id})">${data}</a>`;
        },
      },
      {
        title: "Requirements",
        orderable: false,
        render: function (data) {
          if (!data) return "";
          const arr = data.split("|");
          let html = arr.map((req) => `<li>${req}</li>`).join("");
          return `
            <div class="inline-block relative group">
              ${
                arr.length > 1
                  ? `<div class="font-medium text-gray-700">${arr.length} Requirements</div>`
                  : `<div class="font-medium text-gray-700">1 Requirement</div>`
              }
              <div class="absolute z-50 hidden w-64 p-3 mt-2 text-sm text-left text-gray-700 bg-white border rounded-lg shadow-lg group-hover:block">
                <ul class="list-disc pl-4 space-y-1">${html}</ul>
              </div>
            </div>
          `;
        },
      },
      { title: "Deadline", orderable: false },
      {
        title: "Amount",
        orderable: false,
        render: function (data) {
          return `&#8369;${data}`;
        },
      },
      { title: "Sponsor", orderable: false },
      { title: "Offer", orderable: false },
      {
        title: "Status",
        orderable: false,
        render: function (data) {
          return data == 0
            ? `<div class="bg-primary text-white rounded-md text-sm py-1 px-2 w-max">Inactive</div>`
            : `<div class="bg-green-600 text-white rounded-md text-sm py-1 px-2 w-max">Active</div>`;
        },
      },
      { title: "Campus", orderable: false },
    ],
    autoWidth: false,
    scrollX: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    order: [[1, "asc"]],
    searching: true,
    fixedHeader: true,
    language: {
      searchPlaceholder: "Search by scholarship name or description...",
    },
  });
  const previousSemScholarships = $(
    "#tbl-previous-scholarship-listings"
  ).DataTable({
    columnControl: ["order", ["orderAsc", "orderDesc", "spacer", "search"]],
    ordering: {
      indicators: false,
      handler: false,
    },
    columnDefs: [
      {
        target: 0,
        columnControl: [
          [
            {
              extend: "searchList",
              options: [
                { label: "Academic", value: "Academic" },
                { label: "Non-Academic", value: "Non-Academic" },
              ],
            },
          ],
        ],
      },
      {
        target: 5,
        columnControl: [["search"]],
      },
      {
        target: 3,
        columnControl: [["searchDateTime"]],
      },
      {
        target: 4,
        columnControl: [["searchNumber"]],
      },
      {
        target: 6,
        columnControl: [
          [
            {
              extend: "searchList",
              options: [
                { label: "Public", value: "Public" },
                { label: "Private", value: "Private" },
              ],
            },
          ],
        ],
      },
      {
        target: 7,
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
        target: [2],
        columnControl: [],
      },
      {
        target: [8],
        columnControl: [["searchList"]],
      },
    ],
    processing: true,
    serverSide: true,
    ajax: {
      url: baseUrl + "/api/admin/scholarships/previous",
      type: "GET",
      data: function (d) {
        d.search = d.search.value || "";
        d.page = Math.floor(d.start / d.length) + 1;
        d.limit = d.length;
        if (d.order.length > 0) {
          const colIndex = d.order[0].column;
          const dir = d.order[0].dir;
          const colMap = {
            0: "type",
            1: "name",
            6: "campus",
          };
          d.sortColumn = colMap[colIndex] || "id";
          d.sortOrder = dir;
        }
      },
      dataSrc: function (json) {
        return json.data.map((scholarship) => [
          scholarship.type,
          scholarship.name,
          scholarship.requirements,
          scholarship.deadline,
          scholarship.amount,
          scholarship.sponsor,
          scholarship.offer_type,
          scholarship.is_active,
          scholarship.campus,
          scholarship.id,
        ]);
      },
    },
    columns: [
      { title: "Type" },
      {
        title: "Scholarship Name",
        render: function (data, type, row) {
          const id = row[9];
          return `<a href="javascript:void(0)" class="text-blue-600" onclick="onClickViewScholarship(${id})">${data}</a>`;
        },
      },
      {
        title: "Requirements",
        orderable: false,
        render: function (data) {
          if (!data) return "";
          const arr = data.split("|");
          let html = arr.map((req) => `<li>${req}</li>`).join("");
          return `
            <div class="inline-block relative group">
              ${
                arr.length > 1
                  ? `<div class="font-medium text-gray-700">${arr.length} Requirements</div>`
                  : `<div class="font-medium text-gray-700">1 Requirement</div>`
              }
              <div class="absolute z-50 hidden w-64 p-3 mt-2 text-sm text-left text-gray-700 bg-white border rounded-lg shadow-lg group-hover:block">
                <ul class="list-disc pl-4 space-y-1">${html}</ul>
              </div>
            </div>
          `;
        },
      },
      { title: "Deadline", orderable: false },
      {
        title: "Amount",
        orderable: false,
        render: function (data) {
          return `&#8369;${data}`;
        },
      },
      { title: "Sponsor", orderable: false },
      { title: "Offer", orderable: false },
      {
        title: "Status",
        orderable: false,
        render: function (data) {
          return data == 0
            ? `<div class="bg-primary text-white rounded-md text-sm py-1 px-2 w-max">Inactive</div>`
            : `<div class="bg-green-600 text-white rounded-md text-sm py-1 px-2 w-max">Active</div>`;
        },
      },
      { title: "Campus", orderable: false },
    ],
    autoWidth: false,
    scrollX: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    order: [[1, "asc"]],
    searching: true,
    fixedHeader: true,
    language: {
      searchPlaceholder: "Search by scholarship name or description...",
    },
  });

  document
    .querySelector('button[data-target="current-semester-tab"]')
    .addEventListener("shown-tw-tab", function () {
      currentSemScholarships.columns.adjust().draw(false, null);
    });
  document
    .querySelector('button[data-target="previous-semesters-tab"]')
    .addEventListener("shown-tw-tab", function () {
      previousSemScholarships.columns.adjust().draw(false, null);
    });
};
