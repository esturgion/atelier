import { useState, useEffect } from 'react';
import { getProjects } from '../services/projectService';
import type { Project } from '../utils/type/Project';
import ProjectCard from '../components/project/ProjectCard';
import { useConfirmModal } from '../utils/hook/useConfirmModal';
import ConfirmModal from '../components/generic/ConfirmModal/ConfirmModal';
import { archiveProject } from '../services/projectService';
import { useToast } from '../utils/hook/useToast';
import AppToast from '../components/generic/AppToast';
import ProjectCreateModal from '../components/project/projectCreateModal/ProjectCreateModal';

function DashboardPage() {
  const [projects, setProjects] = useState<Project[]>([]);
  const [loading, setLoading] = useState<boolean>(true);
  const [error, setError] = useState<string | null>(null);
  const {
    show,
    selectedItem: selectedProject,
    action,
    openModal,
    closeModal,
    resetModal,
  } = useConfirmModal<Project>();
  const { toast, showToast, hideToast } = useToast();
  const [showCreateModal, setShowCreateModal] = useState<boolean>(false);

  async function handleConfirm() {
    if (!selectedProject || !action) {
      return;
    }

    if (action === 'archive') {
      try {
        await archiveProject(selectedProject.id);

        setProjects((currentProjects) =>
          currentProjects.filter((project) => project.id !== selectedProject.id),
        );

        closeModal();

        showToast('Le projet a été archivé avec succès.', 'success');
      } catch (error) {
        console.error("Erreur lors de l'archivage :", error);

        showToast("Une erreur est survenue lors de l'archivage du projet.", 'danger');
      }
    }
  }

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
      <button
        className="btn btn-primary mb-3"
        onClick={() => setShowCreateModal(true)}
        aria-label="Créer un projet"
      >
        Créer
      </button>

      {projects.length === 0 ? (
        <p>Aucun projet à afficher.</p>
      ) : (
        <div className="row g-3">
          {projects.map((project) => (
            <div className="col-12 col-sm-6 col-lg-3" key={project.id}>
              <ProjectCard
                project={project}
                onArchive={(project) => openModal(project, 'archive')}
                onDelete={(project) => openModal(project, 'delete')}
              />
            </div>
          ))}
        </div>
      )}

      <ProjectCreateModal
        show={showCreateModal}
        onClose={() => setShowCreateModal(false)}
        onProjectCreated={(newProject) => {
          setProjects((currentProjects) => [newProject, ...currentProjects]);

          setShowCreateModal(false);
          showToast('Le projet a été créé avec succès.', 'success');
        }}
      />

      <ConfirmModal
        show={show}
        title={action === 'archive' ? 'Archiver le projet' : 'Supprimer le projet'}
        message={
          selectedProject
            ? `Souhaites-tu vraiment ${
                action === 'archive' ? 'archiver' : 'supprimer'
              } le projet "${selectedProject.title}" ?`
            : ''
        }
        confirmLabel={action === 'archive' ? 'Archiver' : 'Supprimer'}
        confirmVariant={action === 'archive' ? 'success' : 'danger'}
        onConfirm={handleConfirm}
        onCancel={closeModal}
        onExited={resetModal}
      />

      <AppToast show={toast.show} message={toast.message} type={toast.type} onClose={hideToast} />
    </div>
  );
}

export default DashboardPage;
