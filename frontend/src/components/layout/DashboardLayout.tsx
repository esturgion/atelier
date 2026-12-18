import { Outlet } from 'react-router';

import DashboardSidebar from '../sidebars/DashboardSidebar';

function DashboardLayout() {
  return (
    <div className="app-content">
      <DashboardSidebar />

      <main className="main-content">
        <Outlet />
      </main>
    </div>
  );
}

export default DashboardLayout;
