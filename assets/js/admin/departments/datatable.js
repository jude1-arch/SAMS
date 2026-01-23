import {
  Grid,
  html,
  PluginPosition,
} from "../../../vendor/gridjs/gridjs.umd.js";
import { addDepartmentButton } from "./plugins.js";

export const departmentGrid = new Grid({
  columns: [
    {
      name: "Code",
      width: "200px",
    },
    "Description",
    {
      name: "id",
      hidden: true,
    },
    {
      name: "Actions",
      width: "180px",
      sort: false,
      formatter: (_, row) => {
        const id = row.cells[2].data;
        return html(`
            <div class="inline-flex items-center gap-2 flex-wrap w-full">
                <button onclick="onClickEditDepartment(${id})" class="hover:bg-blue-100 text-blue-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                    <i class="fi fi-tr-file-edit leading-none pt-0.5 text-lg"></i> Edit
                </button>
                <button onclick="onClickDeleteDepartment(${id})" class="hover:bg-primary/10 text-primary duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                    <i class="fi fi-rr-trash leading-none pt-0.5 text-lg"></i> Delete
                </button>
            </div>
        `);
      },
    },
  ],
  server: {
    url: baseUrl + "/api/admin/departments",
    then: (data) =>
      data.data.map((department) => [
        department.code,
        department.description,
        department.id,
      ]),
    total: (data) => data.total,
  },
  sort: {
    multiColumn: false,
    server: {
      url: (prev, columns) => {
        const base = prev || baseUrl + "/api/admin/departments";
        const url = new URL(base, window.location.origin);
        if (columns.length) {
          const col = columns[0];
          const dir = col.direction === 1 ? "asc" : "desc";
          const colName = ["code", "description", "campus"][col.index];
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
        const base = prev || baseUrl + "/api/admin/departments";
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
        const base = prev || baseUrl + "/api/admin/departments";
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
      placeholder: "Search by code or description...",
    },
  },
});

departmentGrid.plugin.add({
  id: "add-department-btn",
  component: addDepartmentButton,
  position: PluginPosition.Header,
});

export const departmentViewGrid = new Grid({
  columns: [
    {
      name: "Code",
      width: "200px",
    },
    "Description",
    "Campus",
    {
      name: "id",
      hidden: true,
    },
  ],
  server: {
    url: baseUrl + "/api/admin/departments",
    then: (data) =>
      data.data.map((department) => [
        department.code,
        department.description,
        department.campus,
        department.id,
      ]),
    total: (data) => data.total,
  },
  sort: {
    multiColumn: false,
    server: {
      url: (prev, columns) => {
        const base = prev || baseUrl + "/api/admin/departments";
        const url = new URL(base, window.location.origin);
        if (columns.length) {
          const col = columns[0];
          const dir = col.direction === 1 ? "asc" : "desc";
          const colName = ["code", "description", "campus"][col.index];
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
        const base = prev || baseUrl + "/api/admin/departments";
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
        const base = prev || baseUrl + "/api/admin/departments";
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
  height: "calc(100vh - 390px)",
  fixedHeader: true,
  language: {
    search: {
      placeholder: "Search by code or description...",
    },
  },
});
