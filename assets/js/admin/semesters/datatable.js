import {
  Grid,
  html,
  PluginPosition,
} from "../../../vendor/gridjs/gridjs.umd.js";
import { addSemesterButton } from "./plugins.js";

export const semesterGrid = new Grid({
  columns: [
    { name: "Semester", sort: false },
    {
      name: "School Year",
      width: "200px",
      sort: false,
    },
    {
      name: "Status",
      sort: false,
      formatter: (_, row) => {
        const status = row.cells[2].data;
        const isActivated = row.cells[4].data;
        if (isActivated === 1 && status === "Inactive") {
          return html(`
            <div class="text-gray-500 italic">Activated previously</div>
        `);
        }
        if (status === "Inactive") {
          return html(`
            <div class="bg-primary text-white rounded-md text-sm py-1 px-2 w-max">Inactive</div>
        `);
        }
        return html(`
            <div class="bg-green-600 text-white rounded-md text-sm py-1 px-2 w-max">Active</div>
        `);
      },
    },
    {
      name: "id",
      hidden: true,
      sort: false,
    },
    {
      name: "Actions",
      width: "180px",
      sort: false,
      formatter: (_, row) => {
        const id = row.cells[3].data;
        const status = row.cells[2].data;
        const isActivated = row.cells[4].data;
        if (isActivated === 1 && status === "Inactive") {
          return html(
            `<div class="text-gray-500 italic">No actions available</div>`
          );
        }
        return html(`
            <div class="inline-flex items-center gap-2 flex-wrap w-full">
                <button onclick="onClickEditSemester(${id})" class="hover:bg-blue-100 text-blue-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                    <i class="fi fi-tr-file-edit leading-none pt-0.5 text-lg"></i> Edit
                </button>
                ${
                  status === "Inactive"
                    ? `                <button onclick="onClickActivateSemester(${id})" class="hover:bg-green-100 text-green-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                    <i class="fi fi-rr-progress-complete leading-none pt-0.5 text-lg"></i> Activate
                </button>`
                    : ``
                }
            </div>
        `);
      },
    },
  ],
  server: {
    url: baseUrl + "/api/admin/semesters",
    then: (data) =>
      data.data.map((semester) => [
        semester.semester,
        semester.schoolYear,
        semester.isActive,
        semester.id,
        semester.isActivated,
      ]),
    total: (data) => data.total,
  },
  sort: {
    multiColumn: false,
    server: {
      url: (prev, columns) => {
        const base = prev || baseUrl + "/api/admin/semesters";
        const url = new URL(base, window.location.origin);
        if (columns.length) {
          const col = columns[0];
          const dir = col.direction === 1 ? "asc" : "desc";
          const colName = ["semester", "schoolYear", "isActive"][col.index];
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
        const base = prev || baseUrl + "/api/admin/semesters";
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
        const base = prev || baseUrl + "/api/admin/semesters";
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
      placeholder: "Search by code or description...",
    },
  },
});

semesterGrid.plugin.add({
  id: "add-semester-btn",
  component: addSemesterButton,
  position: PluginPosition.Header,
});

export const semesterViewGrid = new Grid({
  columns: [
    { name: "Semester", sort: false },
    {
      name: "School Year",
      width: "200px",
      sort: false,
    },
    {
      name: "Status",
      sort: false,
      formatter: (_, row) => {
        const status = row.cells[2].data;
        if (status === "Inactive") {
          return html(`
            <div class="bg-primary text-white rounded-md text-sm py-1 px-2 w-max">Inactive</div>
        `);
        }
        return html(`
            <div class="bg-green-600 text-white rounded-md text-sm py-1 px-2 w-max">Active</div>
        `);
      },
    },
    {
      name: "id",
      hidden: true,
    },
  ],
  server: {
    url: baseUrl + "/api/admin/semesters",
    then: (data) =>
      data.data.map((semester) => [
        semester.semester,
        semester.schoolYear,
        semester.isActive,
        semester.id,
      ]),
    total: (data) => data.total,
  },
  sort: {
    multiColumn: false,
    server: {
      url: (prev, columns) => {
        const base = prev || baseUrl + "/api/admin/semesters";
        const url = new URL(base, window.location.origin);
        if (columns.length) {
          const col = columns[0];
          const dir = col.direction === 1 ? "asc" : "desc";
          const colName = ["semester", "schoolYear", "isActive"][col.index];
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
        const base = prev || baseUrl + "/api/admin/semesters";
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
        const base = prev || baseUrl + "/api/admin/semesters";
        const url = new URL(base, window.location.origin);
        url.searchParams.set("page", page);
        url.searchParams.set("limit", limit);
        return url.toString();
      },
    },
  },
  className: {
    search: "float-right",
  },
  height: "calc(100vh - 370px)",
  fixedHeader: true,
  language: {
    search: {
      placeholder: "Search by semester or school year...",
    },
  },
});
