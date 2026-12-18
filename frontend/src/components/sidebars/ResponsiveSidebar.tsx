/* eslint react-hooks/set-state-in-effect: off */
import { useEffect, useState, type ReactNode } from 'react';
import styles from './ResponsiveSidebar.module.scss';
import { useLocation } from 'react-router';

interface ResponsiveSidebarProps {
  children: ReactNode;
}

function ResponsiveSidebar({ children }: ResponsiveSidebarProps) {
  const [isOpen, setIsOpen] = useState(false);
  const location = useLocation();

  useEffect(() => {
    setIsOpen(false);
  }, [location.pathname]);

  return (
    <div className={`${styles.container} ${isOpen ? styles.open : ''}`}>
      <div className={styles.sidebar}>{children}</div>

      <button
        className={styles.toggle}
        onClick={() => setIsOpen(!isOpen)}
        aria-label={isOpen ? 'Fermer le menu' : 'Ouvrir le menu'}
        aria-expanded={isOpen}
      >
        <i className={`bi ${isOpen ? 'bi-chevron-left' : 'bi-chevron-right'}`} />
      </button>
    </div>
  );
}

export default ResponsiveSidebar;
