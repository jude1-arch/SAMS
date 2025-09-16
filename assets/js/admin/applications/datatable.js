import { Grid, html } from "../../../vendor/gridjs/gridjs.umd.js";

export const applicationGrid = new Grid({
  columns: [
    {
      name: "Student ID Number",
      formatter: (_, row) => {
        const id = row.cells[7].data;
        const data = row.cells[0].data;
        return html(`
              <a href="javascript:void(0)" class="text-blue-600" onclick="onClickViewApplication(${id})">${data}</a>
          `);
      },
    },
    {
      name: "Fullname",
      width: "200px",
    },
    {
      name: "Year Level",
      width: "150px",
      sort: false,
    },
    {
      name: "Department",
      sort: false,
      width: "200px",
    },
    {
      name: "Program",
      sort: false,
      width: "200px",
    },
    {
      name: "Status",
      sort: false,
    },
    {
      name: "Application Type",
      sort: false,
      width: "200px",
    },
    {
      name: "id",
      hidden: true,
      sort: false,
    },
    {
      name: "Action",
      width: "300px",
      sort: false,
      formatter: (_, row) => {
        const id = row.cells[7].data;
        return html(`
            <div class="inline-flex items-center gap-2 flex-wrap w-full">
                <button onclick="onClickActivate(${id})" class="hover:bg-green-100 text-green-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                    <i class="fi fi-rr-check-circle leading-none pt-0.5 text-lg"></i> Approve
                </button>
                <button onclick="onClickReject(${id})" class="hover:bg-primary/10 text-primary duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                    <i class="fi fi-rr-ban leading-none pt-0.5 text-lg"></i> Reject
                </button>
            </div>
        `);
      },
    },
  ],
  server: {
    url: baseUrl + "/api/admin/applications",
    then: (data) =>
      data.data.map((application) => [
        application.student_id_no,
        application.fullname,
        application.student_year_level,
        application.student_department,
        application.student_program,
        application.status,
        application.application_type,
        application.id,
      ]),
    total: (data) => data.total,
  },
  sort: {
    multiColumn: false,
    server: {
      url: (prev, columns) => {
        const base = prev || baseUrl + "/api/admin/applications";
        const url = new URL(base, window.location.origin);
        if (columns.length) {
          const col = columns[0];
          const dir = col.direction === 1 ? "asc" : "desc";
          const colName = ["type", "name"][col.index];
          url.searchParams.set("sortColumn", colName);
          url.searchParams.set("sortOrder", dir);
        }
        return url.toString();
      },
    },
  },
  search: {
    server: {
      url: (prev, keyword) => {
        const base = prev || baseUrl + "/api/admin/applications";
        const url = new URL(base, window.location.origin);
        url.searchParams.set("search", keyword || "");
        return url.toString();
      },
    },
  },
  pagination: {
    limit: 10,
    server: {
      url: (prev, page, limit) => {
        const base = prev || baseUrl + "/api/admin/applications";
        const url = new URL(base, window.location.origin);
        url.searchParams.set("page", page);
        url.searchParams.set("limit", limit);
        return url.toString();
      },
    },
  },
  className: {
    search: "float-right",
    tr: "hover:bg-gray-300 duration-300",
  },
  height: "calc(100vh - 370px)",
  fixedHeader: true,
  language: {
    search: {
      placeholder: "Search by scholarship name or description...",
    },
  },
});

export const applicationViewGrid = new Grid({
  columns: [
    {
      name: "Student ID Number",
      formatter: (_, row) => {
        const id = row.cells[8].data;
        const data = row.cells[0].data;
        return html(`
              <a href="javascript:void(0)" class="text-blue-600" onclick="onClickViewApplication(${id})">${data}</a>
          `);
      },
    },
    {
      name: "Fullname",
      width: "200px",
    },
    {
      name: "Year Level",
      width: "250px",
      sort: false,
    },
    {
      name: "Campus",
      sort: false,
    },
    {
      name: "Department",
      sort: false,
    },
    {
      name: "Program",
      sort: false,
    },
    {
      name: "Status",
      sort: false,
    },
    {
      name: "Application Type",
      sort: false,
    },
    {
      name: "id",
      hidden: true,
      sort: false,
    },
  ],
  server: {
    url: baseUrl + "/api/admin/applications",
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
      ]),
    total: (data) => data.total,
  },
  sort: {
    multiColumn: false,
    server: {
      url: (prev, columns) => {
        const base = prev || baseUrl + "/api/admin/applications";
        const url = new URL(base, window.location.origin);
        if (columns.length) {
          const col = columns[0];
          const dir = col.direction === 1 ? "asc" : "desc";
          const colName = ["type", "name", "campus"][col.index];
          url.searchParams.set("sortColumn", colName);
          url.searchParams.set("sortOrder", dir);
        }
        return url.toString();
      },
    },
  },
  search: {
    server: {
      url: (prev, keyword) => {
        const base = prev || baseUrl + "/api/admin/applications";
        const url = new URL(base, window.location.origin);
        url.searchParams.set("search", keyword || "");
        return url.toString();
      },
    },
  },
  pagination: {
    limit: 10,
    server: {
      url: (prev, page, limit) => {
        const base = prev || baseUrl + "/api/admin/applications";
        const url = new URL(base, window.location.origin);
        url.searchParams.set("page", page);
        url.searchParams.set("limit", limit);
        return url.toString();
      },
    },
  },
  className: {
    search: "float-right",
    tr: "hover:bg-gray-300 duration-300",
  },
  height: "calc(100vh - 370px)",
  fixedHeader: true,
  language: {
    search: {
      placeholder: "Search by scholarship name or description...",
    },
  },
});
