import { Grid, html } from "../../../vendor/gridjs/gridjs.umd.js";

export const rejectedGrid = new Grid({
  columns: [
    {
      name: "Student ID Number",
      formatter: (_, row) => {
        const id = row.cells[8].data;
        const data = row.cells[0].data;
        return html(`
              <a href="javascript:void(0)" class="text-blue-600" onclick="onClickViewRejected(${id})">${data}</a>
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
      name: "Reason",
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
  ],
  server: {
    url: baseUrl + "/api/admin/rejected",
    then: (data) =>
      data.data.map((rejected) => [
        rejected.student_id_no,
        rejected.fullname,
        rejected.student_year_level,
        rejected.student_department,
        rejected.student_program,
        rejected.status,
        rejected.rejection_remarks,
        rejected.application_type,
        rejected.id,
      ]),
    total: (data) => data.total,
  },
  sort: {
    multiColumn: false,
    server: {
      url: (prev, columns) => {
        const base = prev || baseUrl + "/api/admin/rejected";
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
        const base = prev || baseUrl + "/api/admin/rejected";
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
        const base = prev || baseUrl + "/api/admin/rejected";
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

export const rejectedViewGrid = new Grid({
  columns: [
    {
      name: "Student ID Number",
      formatter: (_, row) => {
        const id = row.cells[9].data;
        const data = row.cells[0].data;
        return html(`
              <a href="javascript:void(0)" class="text-blue-600" onclick="onClickViewRejected(${id})">${data}</a>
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
      name: "Reason",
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
    url: baseUrl + "/api/admin/rejected",
    then: (data) =>
      data.data.map((rejected) => [
        rejected.student_id_no,
        rejected.fullname,
        rejected.student_year_level,
        rejected.campus,
        rejected.student_department,
        rejected.student_program,
        rejected.status,
        rejected.rejection_remarks,
        rejected.application_type,
        rejected.id,
      ]),
    total: (data) => data.total,
  },
  sort: {
    multiColumn: false,
    server: {
      url: (prev, columns) => {
        const base = prev || baseUrl + "/api/admin/rejected";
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
        const base = prev || baseUrl + "/api/admin/rejected";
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
        const base = prev || baseUrl + "/api/admin/rejected";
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
