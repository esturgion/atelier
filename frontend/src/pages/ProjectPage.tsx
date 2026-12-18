import { useParams } from 'react-router';

function ProjectPage() {
  const { projectId } = useParams();

  return (
    <div>
      <h2>Mon projet</h2>
      <p>Identifiant du projet : {projectId}</p>
    </div>
  );
}

export default ProjectPage;
