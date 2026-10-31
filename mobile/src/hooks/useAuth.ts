import { useAuth as useAuthContext } from "../context/AuthContext";

// Keep screen components independent of the context implementation details.
export const useAuth = () => {
  const context = useAuthContext();
  return context;
};
