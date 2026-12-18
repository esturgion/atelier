import { Outlet } from 'react-router';
import DashboardSidebar from '../sidebars/DashboardSidebar';
import ResponsiveSidebar from '../sidebars/ResponsiveSidebar';

function DashboardLayout() {
  return (
    <div className="app-content">
      <ResponsiveSidebar>
        <DashboardSidebar />
      </ResponsiveSidebar>

      <main className="main-content">
        <Outlet />
      </main>
    </div>
  );
}

export default DashboardLayout;
