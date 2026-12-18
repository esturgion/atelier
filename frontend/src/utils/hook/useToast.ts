import { useState } from 'react';

export type ToastType = 'success' | 'danger';

interface ToastState {
  show: boolean;
  message: string;
  type: ToastType;
}

export function useToast() {
  const [toast, setToast] = useState<ToastState>({
    show: false,
    message: '',
    type: 'success',
  });

  function showToast(message: string, type: ToastType) {
    setToast({
      show: true,
      message,
      type,
    });
  }

  function hideToast() {
    setToast((current) => ({
      ...current,
      show: false,
    }));
  }

  return {
    toast,
    showToast,
    hideToast,
  };
}
