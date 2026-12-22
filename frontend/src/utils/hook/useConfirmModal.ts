import { useState } from 'react';

export type ConfirmAction = 'archive' | 'delete' | null;

export function useConfirmModal<T>() {
  const [show, setShow] = useState(false);
  const [selectedItem, setSelectedItem] = useState<T | null>(null);
  const [action, setAction] = useState<ConfirmAction>(null);

  function openModal(item: T, actionType: Exclude<ConfirmAction, null>) {
    setSelectedItem(item);
    setAction(actionType);
    setShow(true);
  }

  function closeModal() {
    setShow(false);
  }

  function resetModal() {
    setSelectedItem(null);
    setAction(null);
  }

  return {
    show,
    selectedItem,
    action,
    openModal,
    closeModal,
    resetModal,
  };
}
