import { Modal, Button } from 'react-bootstrap';
import styles from './ConfirmModal.module.scss';

interface ConfirmModalProps {
  show: boolean;
  title: string;
  message: string;
  confirmLabel?: string;
  confirmVariant?: string;
  onConfirm: () => void;
  onCancel: () => void;
  onExited: () => void;
}

function ConfirmModal({
  show,
  title,
  message,
  confirmLabel = 'Confirmer',
  confirmVariant = 'success',
  onConfirm,
  onCancel,
  onExited,
}: ConfirmModalProps) {
  const headerStyles = {
    success: styles.successHeader,
    danger: styles.dangerHeader,
  };

  const headerClass = headerStyles[confirmVariant as 'success' | 'danger'] ?? '';
  return (
    <Modal show={show} onHide={onCancel} onExited={onExited} centered>
      <Modal.Header className={headerClass}>
        <Modal.Title>{title}</Modal.Title>
      </Modal.Header>

      <Modal.Body>{message}</Modal.Body>

      <Modal.Footer>
        <Button variant="secondary" className=".archive-btn" onClick={onCancel}>
          Annuler
        </Button>

        <Button variant={confirmVariant} onClick={onConfirm}>
          {confirmLabel}
        </Button>
      </Modal.Footer>
    </Modal>
  );
}

export default ConfirmModal;
