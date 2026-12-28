import type { Project, ProjectCreateData, ProjectsResponse } from '../utils/type/Project';
import { apiFetch } from './api';

export async function getProjects(): Promise<Project[]> {
  const data = await apiFetch<ProjectsResponse>('/project/');

  return data.projects;
}

export async function archiveProject(projectId: number): Promise<void> {
  await apiFetch<void>(`/project/archive/${projectId}`, {
    method: 'PATCH',
  });
}

export async function createProject(projectData: ProjectCreateData): Promise<Project> {
  const data = await apiFetch<{ project: Project; message: string }>('/project/create', {
    method: 'POST',
    body: JSON.stringify(projectData),
  });

  return data.project;
}
