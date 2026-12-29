import { useState } from 'react';
import { Modal, Button, Form } from 'react-bootstrap';

import type { Project, ProjectCreateData } from '../../../utils/type/Project';
import { createProject } from '../../../services/projectService';

interface ProjectCreateModalProps {
  show: boolean;
  onClose: () => void;
  onProjectCreated: (project: Project) => void;
}

function ProjectCreateModal({ show, onClose, onProjectCreated }: ProjectCreateModalProps) {
  const [title, setTitle] = useState<string>('');
  const [description, setDescription] = useState<string>('');

  const [loading, setLoading] = useState<boolean>(false);
  const [fieldErrors, setFieldErrors] = useState<{
    title?: string;
    description?: string;
  }>({});

  const [generalError, setGeneralError] = useState<string | null>(null);

  function handleClose() {
    if (loading) {
      return;
    }

    setTitle('');
    setDescription('');
    setFieldErrors({});
    setGeneralError(null);
    onClose();
  }

  async function handleSubmit(event: React.FormEvent<HTMLFormElement>) {
    event.preventDefault();

    setFieldErrors({});
    setGeneralError(null);

    const projectData: ProjectCreateData = {
      title: title.trim(),
      description: description.trim(),
    };

    // Validation du formulaire
    const errors: {
      title?: string;
      description?: string;
    } = {};

    if (!projectData.title) {
      errors.title = 'Le nom du projet est obligatoire.';
    }

    if (projectData.title.length > 255) {
      errors.title = 'Le nom du projet ne peut pas dépasser 255 caractères.';
    }

    if (Object.keys(errors).length > 0) {
      setFieldErrors(errors);
      return;
    }

    try {
      setLoading(true);

      const newProject = await createProject(projectData);

      onProjectCreated(newProject);

      handleClose();
    } catch (error: unknown) {
      if (error instanceof Error) {
        setGeneralError(error.message);
      } else {
        setGeneralError('Une erreur est survenue lors de la création du projet.');
      }
    } finally {
      setLoading(false);
    }
  }

  return (
    <Modal
      show={show}
      onHide={handleClose}
      centered
      backdrop={loading ? 'static' : true}
      keyboard={!loading}
    >
      <Modal.Header closeButton closeVariant="white" className="bg-primary">
        <Modal.Title className="text-white">Créer un projet</Modal.Title>
      </Modal.Header>

      <Modal.Body>
        <Form id="create-project-form" onSubmit={handleSubmit} noValidate>
          {generalError && (
            <div className="alert alert-danger" role="alert">
              {generalError}
            </div>
          )}
          <Form.Group className="mb-3">
            <Form.Label>Titre du projet *</Form.Label>

            <Form.Control
              type="text"
              placeholder="Nom du projet"
              value={title}
              onChange={(event) => {
                setTitle(event.target.value);

                setFieldErrors((current) => ({
                  ...current,
                  title: undefined,
                }));
              }}
              maxLength={255}
              isInvalid={!!fieldErrors.title}
              required
            />

            <Form.Control.Feedback type="invalid">{fieldErrors.title}</Form.Control.Feedback>
          </Form.Group>

          <Form.Group className="mb-3">
            <Form.Label>Description</Form.Label>

            <Form.Control
              as="textarea"
              rows={4}
              placeholder="Décris ton projet..."
              value={description}
              onChange={(event) => {
                setDescription(event.target.value);

                setFieldErrors((current) => ({
                  ...current,
                  description: undefined,
                }));
              }}
              isInvalid={!!fieldErrors.description}
            />

            <Form.Control.Feedback type="invalid">{fieldErrors.description}</Form.Control.Feedback>
          </Form.Group>
        </Form>
      </Modal.Body>

      <Modal.Footer>
        <Button variant="secondary" onClick={handleClose}>
          Annuler
        </Button>

        <Button variant="primary" type="submit" form="create-project-form" disabled={loading}>
          {loading ? 'Création en cours...' : 'Créer le projet'}
        </Button>
      </Modal.Footer>
    </Modal>
  );
}

export default ProjectCreateModal;
