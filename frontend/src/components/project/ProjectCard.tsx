import type { Project } from '../../utils/type/Project';
import styles from './ProjectCard.module.scss';

interface ProjectCardProps {
  project: Project;
  onArchive: (project: Project) => void;
  onDelete: (project: Project) => void;
}

function ProjectCard({ project, onArchive, onDelete }: ProjectCardProps) {
  return (
    <div className={`card h-100 ${styles.projectCard}`}>
      {/* Header */}
      <div className="card-header bg-white border-0">
        <h5 className={`card-title mb-0 text-center mt-2 ${styles.cardTitle}`}>{project.title}</h5>
      </div>

      {/* Body */}
      <div className="card-body">
        <p className={`card-text ${styles.projectDescription}`} title={project.description}>
          {project.description}
        </p>
      </div>

      {/* Footer */}
      <div
        className={`card-footer bg-white border-0 d-flex justify-content-between ${styles.cardFooter}`}
      >
        <button
          type="button"
          className="btn archive-btn"
          title="Archiver le projet"
          onClick={() => onArchive(project)}
        >
          <i className="bi bi-archive-fill"></i>
        </button>

        <button
          type="button"
          className="btn delete-btn"
          title="Supprimer le projet"
          onClick={() => onDelete(project)}
        >
          <i className="bi bi-trash3-fill"></i>
        </button>
      </div>
    </div>
  );
}

export default ProjectCard;
