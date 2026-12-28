export interface StackGroup {
    label: string;
    items: string[];
}

/** Fields ending in `Heading`, `Headline` or `Text` hold HTML sanitized by the server. */
export interface PageContent {
    name: string;
    heroHeadline: string;
    heroSubhead: string | null;
    aboutHeading: string;
    aboutText: string | null;
    stackGroups: StackGroup[];
    projectsHeading: string;
    contactHeading: string;
    contactText: string | null;
    email: string;
    githubUrl: string | null;
    linkedinUrl: string | null;
}

export interface ProjectImage {
    url: string;
    caption: string;
    /** A tiny copy as a data URI, shown blurred until the image has loaded. */
    preview: string | null;
}

/** What a project card shows. `summary` holds HTML sanitized by the server. */
export interface ProjectSummary {
    id: number;
    slug: string;
    title: string;
    summary: string | null;
    tags: string[];
    cover: ProjectImage | null;
}

/** `summary`, `description` and `e2eNote` hold HTML sanitized by the server. */
export interface Project extends Omit<ProjectSummary, 'cover'> {
    description: string | null;
    e2eNote: string | null;
    images: ProjectImage[];
    appRepoUrl: string | null;
    e2eRepoUrl: string | null;
    liveDemoUrl: string | null;
}
