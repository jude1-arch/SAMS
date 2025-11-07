import { apiErrorHandler } from "../../utils/api.js";

export const submitStudentForm = async (formData) => {
  let data;
  const res = await fetch(`${baseUrl}/api/admin/students`, {
    method: "POST",
    body: formData,
  });
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
  } catch (e) {
    data = {
      error: headers[`x-msg`],
    };
  }
  if (!res.ok) {
    Swal.close();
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
  return new Promise((res) => {
    setTimeout(() => {
      res({
        data,
      });
    }, 500);
  });
};

export const fetchStudentDetails = async (studentId) => {
  let data;
  const res = await fetch(`${baseUrl}/api/admin/students/${studentId}`, {
    method: "GET",
  });
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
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
  return new Promise((res) => {
    setTimeout(() => {
      res({
        data,
      });
    }, 500);
  });
};

export const fetchProgramsByDepartment = async (departmentId) => {
  let data;
  const res = await fetch(
    `${baseUrl}/api/admin/programs/department/${departmentId}`,
    {
      method: "GET",
    }
  );
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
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
  return new Promise((res) => {
    setTimeout(() => {
      res({
        data,
      });
    }, 500);
  });
};

export const fetchDepartmentsByCampus = async (campusId) => {
  let data;
  const res = await fetch(
    `${baseUrl}/api/admin/departments/campus/${campusId}`,
    {
      method: "GET",
    }
  );
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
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
  return new Promise((res) => {
    setTimeout(() => {
      res({
        data,
      });
    }, 500);
  });
};

export const updateStudentDetails = async (studentId, formData) => {
  let data;
  const res = await fetch(`${baseUrl}/api/admin/students/${studentId}`, {
    method: "PUT",
    body: JSON.stringify(Object.fromEntries(formData)),
  });
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
  } catch (e) {
    data = {
      error: headers[`x-msg`],
    };
  }
  if (!res.ok) {
    Swal.close();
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
  return new Promise((res) => {
    setTimeout(() => {
      res({
        data,
      });
    }, 500);
  });
};

export const deleteStudent = async (studentId) => {
  let data;
  const res = await fetch(`${baseUrl}/api/admin/students/${studentId}`, {
    method: "DELETE",
  });
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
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
  return new Promise((res) => {
    setTimeout(() => {
      res({
        data,
      });
    }, 500);
  });
};

export const createStudent = async (formData) => {
  let data;
  const res = await fetch(`${baseUrl}/api/admin/students`, {
    method: "POST",
    body: formData,
  });
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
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
  return new Promise((res) => {
    setTimeout(() => {
      res({
        data,
      });
    }, 500);
  });
};

export const toggleStudentStatus = async (studentId) => {
  let data;
  const res = await fetch(`${baseUrl}/api/admin/students/${studentId}`, {
    method: "PATCH",
  });
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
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
  return new Promise((res) => {
    setTimeout(() => {
      res({
        data,
      });
    }, 500);
  });
};

export const resetStudentPassword = async (studentId) => {
  let data;
  const res = await fetch(
    `${baseUrl}/api/admin/students/${studentId}/reset-password`,
    {
      method: "PUT",
    }
  );
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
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
  return new Promise((res) => {
    setTimeout(() => {
      res({
        data,
      });
    }, 500);
  });
};
