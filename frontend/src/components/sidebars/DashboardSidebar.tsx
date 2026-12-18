import { NavLink } from 'react-router';
import styles from './DashboardSidebar.module.scss';

function DashboardSidebar() {
  return (
    <aside className={styles.app_sidebar}>
      <nav className={styles.sidebar_nav}>
        <NavLink to="/" end>
          Projets
        </NavLink>
        <NavLink to="/collection">Collections</NavLink>
        <NavLink to="/archive">Archives</NavLink>
      </nav>
    </aside>
  );
}

export default DashboardSidebar;
