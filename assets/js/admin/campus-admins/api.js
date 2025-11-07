import { apiErrorHandler } from "../../utils/api.js";

export const addCampusAdmin = async ({ form, formData }) => {
  let data = null;
  let csrfToken = null;
  const res = await fetch(`${form.action}`, {
    method: "POST",
    body: formData,
  });
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
    csrfToken = headers["x-csrf-token"];
  } catch (e) {
    data = {
      error: headers[`x-msg`],
    };
  }
  if (!res.ok) {
    let isAlert = res.status !== 422;
    const err = {
      code: res.status,
      error:
        data?.error ??
        "An internal server error has occured. Please try again later",
      field_errors: data?.field_errors ?? null,
    };
    apiErrorHandler(err, isAlert);
  }
  return {
    data,
    csrfToken,
  };
};

export const getCampusAdminDetail = async (id) => {
  let data = null;
  let csrfToken = null;
  const res = await fetch(`${baseUrl}/api/admin/campus-admins/${id}`, {
    method: "GET",
  });
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
    csrfToken = headers["x-csrf-token"];
  } catch (e) {
    data = {
      error: headers[`x-msg`],
    };
  }
  if (!res.ok) {
    let isAlert = res.status !== 422;
    const err = {
      code: res.status,
      error:
        data?.error ??
        "An internal server error has occured. Please try again later",
      field_errors: data?.field_errors ?? null,
    };
    apiErrorHandler(err, isAlert);
  }
  return {
    data,
    csrfToken,
  };
};

export const updateCampusAdmin = async ({ form, formData }) => {
  let data = null;
  let csrfToken = null;
  const res = await fetch(`${form.action}/${formData.id}`, {
    method: "PUT",
    body: JSON.stringify({
      "e-first-name": formData["e-first-name"],
      "e-middle-name": formData["e-middle-name"],
      "e-last-name": formData["e-last-name"],
      "e-campus": formData["e-campus"],
      "e-username": formData["e-username"],
      _csrf_token: formData["_csrf_token"],
    }),
  });
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
    csrfToken = headers["x-csrf-token"];
  } catch (e) {
    data = {
      error: headers[`x-msg`],
    };
  }
  if (!res.ok) {
    let isAlert = res.status !== 422;
    const err = {
      code: res.status,
      error:
        data?.error ??
        "An internal server error has occured. Please try again later",
      field_errors: data?.field_errors ?? null,
    };
    apiErrorHandler(err, isAlert);
  }
  return {
    data,
    csrfToken,
  };
};

export const activateCampusAdmin = async (id) => {
  let data = null;
  let csrfToken = null;
  const res = await fetch(`${baseUrl}/api/admin/campus-admins/${id}/activate`, {
    method: "PUT",
  });
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
    csrfToken = headers["x-csrf-token"];
  } catch (e) {
    data = {
      error: headers[`x-msg`],
    };
  }
  if (!res.ok) {
    let isAlert = res.status !== 422;
    const err = {
      code: res.status,
      error:
        data?.error ??
        "An internal server error has occured. Please try again later",
      field_errors: data?.field_errors ?? null,
    };
    apiErrorHandler(err, isAlert);
  }
  return {
    data,
    csrfToken,
  };
};

export const deactivateCampusAdmin = async (id) => {
  let data = null;
  let csrfToken = null;
  const res = await fetch(
    `${baseUrl}/api/admin/campus-admins/${id}/deactivate`,
    { method: "PUT" }
  );
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
    csrfToken = headers["x-csrf-token"];
  } catch (e) {
    data = {
      error: headers[`x-msg`],
    };
  }
  if (!res.ok) {
    let isAlert = res.status !== 422;
    const err = {
      code: res.status,
      error:
        data?.error ??
        "An internal server error has occured. Please try again later",
      field_errors: data?.field_errors ?? null,
    };
    apiErrorHandler(err, isAlert);
  }
  return {
    data,
    csrfToken,
  };
};
export const resetCampusAdminPassword = async (id) => {
  let data = null;
  let csrfToken = null;
  const res = await fetch(
    `${baseUrl}/api/admin/campus-admins/${id}/reset-password`,
    {
      method: "PUT",
    }
  );
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
    csrfToken = headers["x-csrf-token"];
  } catch (e) {
    data = {
      error: headers[`x-msg`],
    };
  }
  if (!res.ok) {
    let isAlert = res.status !== 422;
    const err = {
      code: res.status,
      error:
        data?.error ??
        "An internal server error has occured. Please try again later",
      field_errors: data?.field_errors ?? null,
    };
    apiErrorHandler(err, isAlert);
  }
  return {
    data,
    csrfToken,
  };
};
export const deleteCampusAdmin = async (id) => {
  let data = null;
  let csrfToken = null;
  const res = await fetch(`${baseUrl}/api/admin/campus-admins/${id}`, {
    method: "DELETE",
  });
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
    csrfToken = headers["x-csrf-token"];
  } catch (e) {
    data = {
      error: headers[`x-msg`],
    };
  }
  if (!res.ok) {
    let isAlert = res.status !== 422;
    const err = {
      code: res.status,
      error:
        data?.error ??
        "An internal server error has occured. Please try again later",
      field_errors: data?.field_errors ?? null,
    };
    apiErrorHandler(err, isAlert);
  }
  return {
    data,
    csrfToken,
  };
};