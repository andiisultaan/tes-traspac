import axios from "axios";

export const useApi = () => {
  const config = useRuntimeConfig();
  const token = useCookie("auth_token");

  const api = axios.create({
    baseURL: config.public.apiBase as string,
    headers: {
      "Content-Type": "application/json",
      Accept: "application/json",
    },
  });

  api.interceptors.request.use(cfg => {
    if (token.value) {
      cfg.headers.Authorization = `Bearer ${token.value}`;
    }
    return cfg;
  });

  api.interceptors.response.use(
    res => res,
    err => {
      if (err.response?.status === 401) {
        token.value = null;
        navigateTo("/login");
      }
      return Promise.reject(err);
    },
  );

  return api;
};
