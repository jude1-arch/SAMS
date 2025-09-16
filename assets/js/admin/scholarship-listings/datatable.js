import {
  Grid,
  html,
  PluginPosition,
} from "../../../vendor/gridjs/gridjs.umd.js";
import { addScholarshipButton } from "./plugins.js";

export const scholarshipGrid = new Grid({
  columns: [
    { name: "Type" },
    {
      name: "Scholarship Name",
      width: "200px",
      formatter: (_, row) => {
        const id = row.cells[8].data;
        const data = row.cells[1].data;
        return html(`
              <a href="javascript:void(0)" class="text-blue-600" onclick="onClickViewScholarship(${id})">${data}</a>
          `);
      },
    },
    {
      name: "Requirements",
      width: "250px",
      sort: false,
      formatter: (_, row) => {
        const data = row.cells[2].data;
        const requirementsArr = data?.split("|");
        let requirementsHtml = "";
        if (requirementsArr !== undefined) {
          for (const req of requirementsArr) {
            requirementsHtml += `<div class="flex items-center gap-2"><i class="fi fi-tr-clip-file pt-1 text-xl text-gray-500"></i> ${req}</div>`;
          }
        }
        return html(`
            <div class="flex flex-col gap-2">
                ${requirementsHtml}
            </div>
        `);
      },
    },
    {
      name: "Deadline",
      sort: false,
    },
    {
      name: "Amount",
      sort: false,
      formatter: (_, row) => {
        const data = row.cells[4].data;
        return html(`&#8369;${data}`);
      },
    },
    {
      name: "Sponsor",
      sort: false,
    },
    {
      name: "Offer",
      sort: false,
    },
    {
      name: "Status",
      sort: false,
      formatter: (_, row) => {
        const status = row.cells[7].data;
        if (status == 0) {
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
      name: "Action",
      width: "300px",
      sort: false,
      formatter: (_, row) => {
        const id = row.cells[8].data;
        const status = row.cells[7].data;
        return html(`
            <div class="inline-flex items-center gap-2 flex-wrap w-full">
                <button onclick="onClickEditScholarship(${id})" class="hover:bg-blue-100 text-blue-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                    <i class="fi fi-tr-file-edit leading-none pt-0.5 text-lg"></i> Edit
                </button>
                ${
                  status === 0
                    ? `<button onclick="onClickActivateScholarship(${id})" class="hover:bg-green-100 text-green-600 duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                          <i class="fi fi-rr-progress-complete leading-none pt-0.5 text-lg"></i> Activate
                      </button>`
                    : `<button onclick="onClickDeactivateScholarship(${id})" class="hover:bg-primary/10 text-primary duration-300 flex items-center justify-center gap-3 rounded-full w-max px-3 py-2">
                          <i class="fi fi-rr-ban leading-none pt-0.5 text-lg"></i> Deactivate
                      </button>`
                }
            </div>
        `);
      },
    },
  ],
  server: {
    url: baseUrl + "/api/admin/scholarships",
    then: (data) =>
      data.data.map((scholarship) => [
        scholarship.type,
        scholarship.name,
        scholarship.requirements,
        scholarship.deadline,
        scholarship.amount,
        scholarship.sponsor,
        scholarship.offer_type,
        scholarship.is_active,
        scholarship.id,
      ]),
    total: (data) => data.total,
  },
  sort: {
    multiColumn: false,
    server: {
      url: (prev, columns) => {
        const base = prev || baseUrl + "/api/admin/scholarships";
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
        const base = prev || baseUrl + "/api/admin/scholarships";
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
        const base = prev || baseUrl + "/api/admin/scholarships";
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

scholarshipGrid.plugin.add({
  id: "add-scholarship-btn",
  component: addScholarshipButton,
  position: PluginPosition.Header,
});

export const scholarshipViewGrid = new Grid({
  columns: [
    { name: "Type" },
    {
      name: "Scholarship Name",
      width: "200px",
      formatter: (_, row) => {
        const id = row.cells[8].data;
        const data = row.cells[1].data;
        return html(`
              <a href="javascript:void(0)" class="text-blue-600" onclick="onClickViewScholarship(${id})">${data}</a>
          `);
      },
    },
    {
      name: "Requirements",
      width: "350px",
      sort: false,
      formatter: (_, row) => {
        const data = row.cells[2].data;
        const requirementsArr = data?.split("|");
        let requirementsHtml = "";
        if (requirementsArr !== undefined) {
          for (const req of requirementsArr) {
            requirementsHtml += `<div class="flex items-center gap-2"><i class="fi fi-tr-clip-file pt-1 text-xl text-gray-500"></i> ${req}</div>`;
          }
        }
        return html(`
            <div class="flex flex-col gap-2">
                ${requirementsHtml}
            </div>
        `);
      },
    },
    {
      name: "Deadline",
      sort: false,
    },
    {
      name: "Amount",
      sort: false,
      formatter: (_, row) => {
        const data = row.cells[4].data;
        return html(`&#8369;${data}`);
      },
    },
    {
      name: "Offer",
      sort: false,
    },
    {
      name: "Campus",
    },
    {
      name: "Status",
      sort: false,
      formatter: (_, row) => {
        const status = row.cells[7].data;
        if (status == 0) {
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
  ],
  server: {
    url: baseUrl + "/api/admin/scholarships",
    then: (data) =>
      data.data.map((scholarship) => [
        scholarship.type,
        scholarship.name,
        scholarship.requirements,
        scholarship.deadline,
        scholarship.amount,
        scholarship.offer_type,
        scholarship.campus,
        scholarship.is_active,
        scholarship.id,
      ]),
    total: (data) => data.total,
  },
  sort: {
    multiColumn: false,
    server: {
      url: (prev, columns) => {
        const base = prev || baseUrl + "/api/admin/scholarships";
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
        const base = prev || baseUrl + "/api/admin/scholarships";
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
        const base = prev || baseUrl + "/api/admin/scholarships";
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
