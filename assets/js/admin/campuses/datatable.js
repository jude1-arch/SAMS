import {
  Grid,
  html,
  PluginPosition,
} from "../../../vendor/gridjs/gridjs.umd.js";
import { addCampusButton } from "./plugins.js";

export const campusGrid = new Grid({
  columns: [
    {
      name: "Campus",
      width: "200px",
    },
    "Address",
    {
      name: "id",
      hidden: true,
    },
    {
      name: "Actions",
      width: "150px",
      sort: false,
      formatter: (_, row) => {
        const id = row.cells[2].data;
        return html(`
            <div class="inline-flex items-center gap-2 flex-wrap w-full">
                <button onclick="onClickEditCampus(${id})" class="hover:bg-blue-100 text-blue-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                    <i class="fi fi-tr-file-edit leading-none pt-0.5 text-lg"></i> Edit
                </button>
                <button onclick="onClickDeleteCampus(${id})" class="hover:bg-primary/10 text-primary duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                    <i class="fi fi-rr-trash leading-none pt-0.5 text-lg"></i> Delete
                </button>
            </div>
        `);
      },
    },
  ],
  server: {
    url: baseUrl + "/api/admin/campuses",
    then: (data) =>
      data.data.map((campus) => [campus.name, campus.address, campus.id]),
    total: (data) => data.total,
  },
  sort: {
    multiColumn: false,
    server: {
      url: (prev, columns) => {
        const base = prev || baseUrl + "/api/admin/campuses";
        const url = new URL(base, window.location.origin);
        if (columns.length) {
          const col = columns[0];
          const dir = col.direction === 1 ? "asc" : "desc";
          const colName = ["name", "address"][col.index];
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
        const base = prev || baseUrl + "/api/admin/campuses";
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
        const base = prev || baseUrl + "/api/admin/campuses";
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
      placeholder: "Search by name or address...",
    },
  },
});

campusGrid.plugin.add({
  id: "add-campus-btn",
  component: addCampusButton,
  position: PluginPosition.Header,
});
