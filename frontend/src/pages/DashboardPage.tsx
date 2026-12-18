import { useState, useEffect } from 'react';
import { getProjects } from '../services/projectService';
import type { Project } from '../utils/type/Project';
import ProjectCard from '../components/project/ProjectCard';

function DashboardPage() {
  const [projects, setProjects] = useState<Project[]>([]);
  const [loading, setLoading] = useState<boolean>(true);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    async function fetchProjects() {
      try {
        const data = await getProjects();
        setProjects(data);
      } catch (error: unknown) {
        if (error instanceof Error) {
          setError(error.message);
        } else {
          setError('Une erreur inconnue est survenue.');
        }
      } finally {
        setLoading(false);
      }
    }

    fetchProjects();
  }, []);

  if (loading) {
    return <p>Chargement des projets...</p>;
  }

  if (error) {
    return <p className="text-danger">Erreur : {error}</p>;
  }

  return (
    <div className="container-fluid">
      <h2 className="mb-4 text-center text-md-start">Projets</h2>

      {projects.length === 0 ? (
        <p>Aucun projet à afficher.</p>
      ) : (
        <div className="row g-3">
          {projects.map((project) => (
            <div className="col-12 col-sm-6 col-lg-3" key={project.id}>
              <ProjectCard project={project} />
            </div>
          ))}
        </div>
      )}
    </div>
  );
}

export default DashboardPage;
