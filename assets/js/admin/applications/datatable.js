import { Grid, html } from "../../../vendor/gridjs/gridjs.umd.js";

export const applicationGrid = new Grid({
  columns: [
    {
      name: "Scholarship",
      sort: false,
      width: "190px",
      formatter: (_, row) => {
        const data = row.cells[8].data;
        return html(`
              <span class="whitespace-normal">${data}</span>
          `);
      },
    },
    {
      name: "Student ID Number",
      width: "220px",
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
      width: "250px",
      formatter: (_, row) => {
        const data = row.cells[1].data;
        return html(`
              <span class="whitespace-normal">${data}</span>
          `);
      },
    },
    {
      name: "Year Level",
      width: "150px",
      sort: false,
      formatter: (_, row) => {
        const data = row.cells[2].data;
        return html(`
              <span class="whitespace-normal">${data}</span>
          `);
      },
    },
    {
      name: "Department",
      sort: false,
      width: "190px",
      formatter: (_, row) => {
        const data = row.cells[3].data;
        return html(`
              <span class="whitespace-normal">${data}</span>
          `);
      },
    },
    {
      name: "Program",
      sort: false,
      width: "150px",
      formatter: (_, row) => {
        const data = row.cells[4].data;
        return html(`
              <span class="whitespace-normal">${data}</span>
          `);
      },
    },
    {
      name: "Status",
      sort: false,
      width: "150px",
      formatter: (_, row) => {
        const data = row.cells[5].data;
        return html(`
              <span class="whitespace-normal">${data}</span>
          `);
      },
    },
    {
      name: "Application Type",
      width: "220px",
      sort: false,
      formatter: (_, row) => {
        const data = row.cells[6].data;
        if (data == "New Application") {
          return html(`
              <span class="bg-green-100 border border-green-800 text-green-800 text-sm font-medium mr-2 px-2.5 py-0.5 rounded-full">New Application</span>
              <p class="text-sm text-gray-500 mt-4">Submitted on: ${row.cells[9].data}</p>
          `);
        }
        return html(`
              <span class="bg-yellow-100 border border-yellow-800 text-yellow-800 text-sm font-medium mr-2 px-2.5 py-0.5 rounded-full">Renewal Application</span>
              <p class="text-sm text-gray-500 mt-4">Submitted on: ${row.cells[9].data}</p>
          `);
      },
    },
    {
      name: "id",
      hidden: true,
      sort: false,
    },
    {
      name: "submitted_at",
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
    then: (data) => {
      return data.data.map((application) => [
        application.student_id_no,
        application.fullname,
        application.student_year_level,
        application.student_department,
        application.student_program,
        application.status,
        application.application_type,
        application.id,
        application.scholarship,
        application.submitted_at,
      ]);
    },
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
          const colName = ["student_id_no", "name"][col.index];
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
    noRecordsFound: "No applications found.",
  },
});


export const applicationViewGrid = new Grid({
  columns: [
    {
      name: "Scholarship",
      sort: false,
      width: "190px",
      formatter: (_, row) => {
        const data = row.cells[9].data;
        return html(`
              <span class="whitespace-normal">${data}</span>
          `);
      },
    },
    {
      name: "Student ID Number",
      width: "220px",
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
      width: "250px",
      formatter: (_, row) => {
        const data = row.cells[1].data;
        return html(`
              <span class="whitespace-normal">${data}</span>
          `);
      },
    },
    {
      name: "Year Level",
      width: "150px",
      sort: false,
      formatter: (_, row) => {
        const data = row.cells[2].data;
        return html(`
              <span class="whitespace-normal">${data}</span>
          `);
      },
    },
    {
      name: "Campus",
      width: "150px",
      sort: false,
      formatter: (_, row) => {
        const data = row.cells[3].data;
        return html(`
              <span class="whitespace-normal">${data}</span>
          `);
      },
    },
    {
      name: "Department",
      sort: false,
      width: "190px",
      formatter: (_, row) => {
        const data = row.cells[4].data;
        return html(`
              <span class="whitespace-normal">${data}</span>
          `);
      },
    },
    {
      name: "Program",
      sort: false,
      width: "150px",
      formatter: (_, row) => {
        const data = row.cells[5].data;
        return html(`
              <span class="whitespace-normal">${data}</span>
          `);
      },
    },
    {
      name: "Status",
      sort: false,
      width: "150px",
      formatter: (_, row) => {
        const data = row.cells[6].data;
        return html(`
              <span class="whitespace-normal">${data}</span>
          `);
      },
    },
    {
      name: "Application Type",
      width: "220px",
      sort: false,
      formatter: (_, row) => {
        const data = row.cells[7].data;
        if (data == "New Application") {
          return html(`
              <span class="bg-green-100 border border-green-800 text-green-800 text-sm font-medium mr-2 px-2.5 py-0.5 rounded-full">New Application</span>
              <p class="text-sm text-gray-500 mt-4">Submitted on: ${row.cells[10].data}</p>
          `);
        }
        return html(`
              <span class="bg-yellow-100 border border-yellow-800 text-yellow-800 text-sm font-medium mr-2 px-2.5 py-0.5 rounded-full">Renewal Application</span>
              <p class="text-sm text-gray-500 mt-4">Submitted on: ${row.cells[10].data}</p>
          `);
      },
    },
    {
      name: "id",
      hidden: true,
      sort: false,
    },
    {
      name: "submitted_at",
      hidden: true,
      sort: false,
    },
  ],
  server: {
    url: baseUrl + "/api/admin/applications",
    then: (data) => {
      return data.data.map((application) => [
        application.student_id_no,
        application.fullname,
        application.student_year_level,
        application.campus,
        application.student_department,
        application.student_program,
        application.status,
        application.application_type,
        application.id,
        application.scholarship,
        application.submitted_at,
      ]);
    },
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
          const colName = ["student_id_no", "name"][col.index];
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
    noRecordsFound: "No applications found.",
  },
});
