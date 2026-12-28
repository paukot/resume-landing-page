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

/** `summary` and `e2eNote` hold HTML sanitized by the server. */
export interface Project {
    id: number;
    title: string;
    summary: string | null;
    e2eNote: string | null;
    tags: string[];
    appRepoUrl: string | null;
    e2eRepoUrl: string | null;
    liveDemoUrl: string | null;
}
