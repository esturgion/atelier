import type { Project } from '../utils/type/Project';
import { apiFetch } from './api';

interface ProjectsResponse {
  projects: Project[];
  message: string;
}

export async function getProjects(): Promise<Project[]> {
  const data = await apiFetch<ProjectsResponse>('/project/');

  return data.projects;
}

export async function archiveProject(projectId: number): Promise<void> {
  await apiFetch<void>(`/project/archive/${projectId}`, {
    method: 'PATCH',
  });
}
