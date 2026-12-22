import { Toast, ToastContainer } from 'react-bootstrap';
import type { ToastType } from '../../utils/hook/useToast';

interface AppToastProps {
  show: boolean;
  message: string;
  type: ToastType;
  onClose: () => void;
}

function AppToast({ show, message, type, onClose }: AppToastProps) {
  return (
    <ToastContainer position="top-center" className="p-3" style={{ zIndex: 1055 }}>
      <Toast show={show} onClose={onClose} delay={4000} autohide bg={type}>
        <Toast.Body className="text-white">{message}</Toast.Body>
      </Toast>
    </ToastContainer>
  );
}

export default AppToast;
