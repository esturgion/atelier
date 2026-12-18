import { BrowserRouter, Routes, Route } from 'react-router';

import MainLayout from './components/layout/MainLayout';

import DashboardPage from './pages/DashboardPage';
import ArchivePage from './pages/ArchivePage';
import ProjectPage from './pages/ProjectPage';
import CollectionPage from './pages/CollectionPage';
import DashboardLayout from './components/layout/DashboardLayout';

function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route element={<MainLayout />}>
          <Route element={<DashboardLayout />}>
            <Route path="/" element={<DashboardPage />} />
            <Route path="/collection" element={<CollectionPage />} />
            <Route path="/archive" element={<ArchivePage />} />
          </Route>

          <Route path="/projects/:projectId" element={<ProjectPage />} />
        </Route>
      </Routes>
    </BrowserRouter>
  );
}

export default App;
