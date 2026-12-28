import type { PageContent, Project } from '@/types/portfolio';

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

export const makeProject = (overrides: Partial<Project> = {}): Project => ({
    id: 1,
    title: 'Example App',
    summary: '<p>Summary.</p>',
    e2eNote: '<p>Covers checkout.</p>',
    tags: ['Laravel', 'Playwright'],
    appRepoUrl: 'https://github.com/example/app',
    e2eRepoUrl: 'https://github.com/example/app-e2e',
    liveDemoUrl: 'https://app.example.com',
    ...overrides,
});
