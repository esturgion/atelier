import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { describe, it, expect, vi, beforeEach } from 'vitest';
import { createProject } from '../../../services/projectService';
import ProjectCreateModal from './ProjectCreateModal';
import type { Project } from '../../../utils/type/Project';

vi.mock('../../../services/projectService', () => ({
  createProject: vi.fn(),
}));

const mockProject: Project = {
  id: 1,
  title: 'Mon projet',
  description: 'Une description',
  createdAt: '2026-12-29T10:00:00',
  updatedAt: '2026-12-29T10:00:00',
};

beforeEach(() => {
  vi.clearAllMocks();
});
describe('ProjectCreateModal', () => {
  it('affiche correctement la modale', () => {
    render(<ProjectCreateModal show={true} onClose={vi.fn()} onProjectCreated={vi.fn()} />);

    expect(screen.getByText('Créer un projet')).toBeInTheDocument();

    expect(screen.getByPlaceholderText('Nom du projet')).toBeInTheDocument();

    expect(screen.getByPlaceholderText('Décris ton projet...')).toBeInTheDocument();

    expect(screen.getByRole('button', { name: 'Créer le projet' })).toBeInTheDocument();
  });

  it("une modale fermée ne s'affiche pas", () => {
    render(<ProjectCreateModal show={false} onClose={vi.fn()} onProjectCreated={vi.fn()} />);

    expect(screen.queryByText('Créer un projet')).not.toBeInTheDocument();
  });

  it('le bouton annuler ferme la modale', async () => {
    const user = userEvent.setup();
    const onClose = vi.fn();

    render(<ProjectCreateModal show={true} onClose={onClose} onProjectCreated={vi.fn()} />);

    await user.click(screen.getByRole('button', { name: 'Annuler' }));

    expect(onClose).toHaveBeenCalled();
  });

  it('le bouton annuler réinitialise les données', async () => {
    const user = userEvent.setup();

    render(<ProjectCreateModal show={true} onClose={vi.fn()} onProjectCreated={vi.fn()} />);

    await user.type(screen.getByPlaceholderText('Nom du projet'), 'Mon projet');

    await user.type(screen.getByPlaceholderText('Décris ton projet...'), 'Description du projet');

    await user.click(screen.getByRole('button', { name: 'Annuler' }));

    expect(screen.getByPlaceholderText('Nom du projet')).toHaveValue('');

    expect(screen.getByPlaceholderText('Décris ton projet...')).toHaveValue('');
  });

  it("l'erreur du titre manquant est soulevée", async () => {
    const user = userEvent.setup();

    render(<ProjectCreateModal show={true} onClose={vi.fn()} onProjectCreated={vi.fn()} />);

    await user.click(screen.getByRole('button', { name: 'Créer le projet' }));

    expect(screen.getByText('Le nom du projet est obligatoire.')).toBeInTheDocument();

    expect(createProject).not.toHaveBeenCalled();
  });

  it('refuse un titre contenant uniquement des espaces', async () => {
    const user = userEvent.setup();

    render(<ProjectCreateModal show={true} onClose={vi.fn()} onProjectCreated={vi.fn()} />);

    await user.type(screen.getByPlaceholderText('Nom du projet'), '     ');

    await user.click(screen.getByRole('button', { name: 'Créer le projet' }));

    expect(screen.getByText('Le nom du projet est obligatoire.')).toBeInTheDocument();

    expect(createProject).not.toHaveBeenCalled();
  });

  it('supprime les espaces inutiles avant la création', async () => {
    const user = userEvent.setup();

    vi.mocked(createProject).mockResolvedValue({
      id: 1,
      title: 'Mon projet',
      description: 'Ma description',
      createdAt: '2026-12-29',
      updatedAt: '2026-12-29',
    });

    render(<ProjectCreateModal show={true} onClose={vi.fn()} onProjectCreated={vi.fn()} />);

    await user.type(screen.getByPlaceholderText('Nom du projet'), '  Mon projet  ');

    await user.type(screen.getByPlaceholderText('Décris ton projet...'), '  Ma description  ');

    await user.click(screen.getByRole('button', { name: 'Créer le projet' }));

    expect(createProject).toHaveBeenCalledWith({
      title: 'Mon projet',
      description: 'Ma description',
    });
  });

  it('supprime l’erreur du titre lorsque celui-ci est modifié', async () => {
    const user = userEvent.setup();

    render(<ProjectCreateModal show={true} onClose={vi.fn()} onProjectCreated={vi.fn()} />);

    await user.click(screen.getByRole('button', { name: 'Créer le projet' }));

    expect(screen.getByText('Le nom du projet est obligatoire.')).toBeInTheDocument();

    await user.type(screen.getByPlaceholderText('Nom du projet'), 'Mon projet');

    expect(screen.queryByText('Le nom du projet est obligatoire.')).not.toBeInTheDocument();
  });

  it('crée un projet et transmet les données au service API', async () => {
    const user = userEvent.setup();

    vi.mocked(createProject).mockResolvedValue(mockProject);

    render(<ProjectCreateModal show={true} onClose={vi.fn()} onProjectCreated={vi.fn()} />);

    await user.type(screen.getByPlaceholderText('Nom du projet'), 'Mon projet');

    await user.type(screen.getByPlaceholderText('Décris ton projet...'), 'Une description');

    await user.click(screen.getByRole('button', { name: 'Créer le projet' }));

    expect(createProject).toHaveBeenCalledTimes(1);

    expect(createProject).toHaveBeenCalledWith({
      title: 'Mon projet',
      description: 'Une description',
    });
  });

  it('transmet le projet créé au composant parent', async () => {
    const user = userEvent.setup();
    const onProjectCreated = vi.fn();

    vi.mocked(createProject).mockResolvedValue(mockProject);

    render(
      <ProjectCreateModal show={true} onClose={vi.fn()} onProjectCreated={onProjectCreated} />,
    );

    await user.type(screen.getByPlaceholderText('Nom du projet'), 'Mon projet');

    await user.click(screen.getByRole('button', { name: 'Créer le projet' }));

    expect(onProjectCreated).toHaveBeenCalledTimes(1);
    expect(onProjectCreated).toHaveBeenCalledWith(mockProject);
  });

  it('ferme la modale après une création réussie', async () => {
    const user = userEvent.setup();
    const onClose = vi.fn();

    vi.mocked(createProject).mockResolvedValue(mockProject);

    render(<ProjectCreateModal show={true} onClose={onClose} onProjectCreated={vi.fn()} />);

    await user.type(screen.getByPlaceholderText('Nom du projet'), 'Mon projet');

    await user.click(screen.getByRole('button', { name: 'Créer le projet' }));

    expect(onClose).toHaveBeenCalledTimes(1);
  });

  it('affiche le message lorsqu’une erreur API survient', async () => {
    const user = userEvent.setup();

    vi.mocked(createProject).mockRejectedValue(new Error('Une erreur serveur est survenue.'));

    render(<ProjectCreateModal show={true} onClose={vi.fn()} onProjectCreated={vi.fn()} />);

    await user.type(screen.getByPlaceholderText('Nom du projet'), 'Mon projet');

    await user.click(screen.getByRole('button', { name: 'Créer le projet' }));

    expect(await screen.findByRole('alert')).toHaveTextContent('Une erreur serveur est survenue.');
  });

  it('affiche un message générique lorsqu’une erreur inconnue survient', async () => {
    const user = userEvent.setup();

    vi.mocked(createProject).mockRejectedValue('Erreur inconnue');

    render(<ProjectCreateModal show={true} onClose={vi.fn()} onProjectCreated={vi.fn()} />);

    await user.type(screen.getByPlaceholderText('Nom du projet'), 'Mon projet');

    await user.click(screen.getByRole('button', { name: 'Créer le projet' }));

    expect(await screen.findByRole('alert')).toHaveTextContent(
      'Une erreur est survenue lors de la création du projet.',
    );
  });

  it('désactive le bouton pendant la création', async () => {
    const user = userEvent.setup();

    let resolveRequest!: (project: Project) => void;

    vi.mocked(createProject).mockImplementation(
      () =>
        new Promise((resolve) => {
          resolveRequest = resolve;
        }),
    );

    render(<ProjectCreateModal show={true} onClose={vi.fn()} onProjectCreated={vi.fn()} />);

    await user.type(screen.getByPlaceholderText('Nom du projet'), 'Mon projet');

    await user.click(screen.getByRole('button', { name: 'Créer le projet' }));

    expect(screen.getByRole('button', { name: 'Création en cours...' })).toBeDisabled();

    resolveRequest(mockProject);
  });

  it('ne ferme pas la modale pendant le chargement', async () => {
    const user = userEvent.setup();
    const onClose = vi.fn();

    let resolveRequest!: (project: Project) => void;

    vi.mocked(createProject).mockImplementation(
      () =>
        new Promise((resolve) => {
          resolveRequest = resolve;
        }),
    );

    render(<ProjectCreateModal show={true} onClose={onClose} onProjectCreated={vi.fn()} />);

    await user.type(screen.getByPlaceholderText('Nom du projet'), 'Mon projet');

    await user.click(screen.getByRole('button', { name: 'Créer le projet' }));

    await user.click(screen.getByRole('button', { name: 'Annuler' }));

    expect(onClose).not.toHaveBeenCalled();

    resolveRequest(mockProject);
  });
});
