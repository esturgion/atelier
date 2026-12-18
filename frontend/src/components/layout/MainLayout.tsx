import { Outlet } from 'react-router';

import Header from '../Header';
import Footer from '../Footer';

function MainLayout() {
  return (
    <div className="app-layout">
      <Header />

      <main className="app-content">
        <Outlet />
      </main>

      <Footer />
    </div>
  );
}

export default MainLayout;
