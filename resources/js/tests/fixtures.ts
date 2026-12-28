import type { PageContent, Project, ProjectSummary } from '@/types/portfolio';

export const makeContent = (
    overrides: Partial<PageContent> = {},
): PageContent => ({
    name: 'Paulina Kot',
    heroHeadline: 'Building <em>end-to-end</em> tests.',
    heroSubhead: 'Software engineer.',
    aboutHeading: 'About <em>me</em>',
    aboutText: '<p>About text.</p>',
    stackGroups: [{ label: 'Testing', items: ['Playwright', 'Pest'] }],
    projectsHeading: 'My <em>projects</em>',
    contactHeading: "Let's <em>connect.</em>",
    contactText: '<p>Contact text.</p>',
    email: 'hello@example.com',
    githubUrl: 'https://github.com/example',
    linkedinUrl: 'https://linkedin.com/in/example',
    ...overrides,
});

export const makeImages = (count: number) =>
    Array.from({ length: count }, (_, index) => ({
        url: `/storage/${index + 1}.jpg`,
        caption: `Image ${index + 1}`,
        preview: 'data:image/webp;base64,AA==',
    }));

export const makeProjectSummary = (
    overrides: Partial<ProjectSummary> = {},
): ProjectSummary => ({
    id: 1,
    slug: 'example-app',
    title: 'Example App',
    summary: '<p>Summary.</p>',
    tags: ['Laravel', 'Playwright'],
    cover: makeImages(1)[0],
    ...overrides,
});

export const makeProject = (overrides: Partial<Project> = {}): Project => ({
    id: 1,
    slug: 'example-app',
    title: 'Example App',
    summary: '<p>Summary.</p>',
    description: '<p>The longer story.</p>',
    images: makeImages(3),
    e2eNote: '<p>Covers checkout.</p>',
    tags: ['Laravel', 'Playwright'],
    appRepoUrl: 'https://github.com/example/app',
    e2eRepoUrl: 'https://github.com/example/app-e2e',
    liveDemoUrl: 'https://app.example.com',
    ...overrides,
});
