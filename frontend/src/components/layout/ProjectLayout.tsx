import { Outlet } from 'react-router';
import DashboardSidebar from '../sidebars/DashboardSidebar';

function ProjectLayout() {
  return (
    <div className="dashboard-layout">
      <DashboardSidebar />

      <main className="main-content">
        <Outlet />
      </main>
    </div>
  );
}

export default ProjectLayout;
