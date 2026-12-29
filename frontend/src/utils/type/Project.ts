export interface Project {
  id: number;
  title: string;
  description: string;
  createdAt: string;
  updatedAt: string;
}

export interface ProjectsResponse {
  projects: Project[];
  message: string;
}

export interface ProjectCreateData {
  title: string;
  description: string;
}
