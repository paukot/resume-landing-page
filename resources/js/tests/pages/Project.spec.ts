import { describe, expect, it } from 'vitest';
import { mount } from '@vue/test-utils';
import ProjectGallery from '@/components/ProjectGallery.vue';
import Project from '@/pages/Project.vue';
import { makeProject } from '../fixtures';

const mountPage = (overrides = {}) =>
    mount(Project, {
        props: {
            title: 'Example App | Paulina Kot',
            name: 'Paulina Kot',
            project: makeProject(overrides),
        },
    });

describe('Project', () => {
    it('links to the app, its E2E suite and the demo in safe new tabs', () => {
        const links = mountPage().findAll('a[target="_blank"]');

        expect(links.map((link) => link.attributes('href'))).toEqual([
            'https://github.com/example/app',
            'https://github.com/example/app-e2e',
            'https://app.example.com',
        ]);
        for (const link of links) {
            expect(link.attributes('rel')).toBe('noopener noreferrer');
        }
    });

    it('hides the parts that have no content', () => {
        const wrapper = mountPage({
            description: null,
            e2eNote: null,
            liveDemoUrl: null,
            images: [],
            tags: [],
        });

        expect(wrapper.text()).not.toContain('Live demo');
        expect(wrapper.text()).not.toContain('Playwright E2E');
        expect(wrapper.text()).not.toContain('Stack');
        expect(wrapper.find('[aria-label="About the project"]').exists()).toBe(
            false,
        );
        expect(wrapper.findComponent(ProjectGallery).exists()).toBe(false);
    });
});
