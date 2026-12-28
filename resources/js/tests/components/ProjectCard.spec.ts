import { describe, expect, it } from 'vitest';
import { mount } from '@vue/test-utils';
import ProjectCard from '@/components/ProjectCard.vue';
import { makeProject } from '../fixtures';

describe('ProjectCard', () => {
    it('links to the app, its E2E suite and the demo in safe new tabs', () => {
        const links = mount(ProjectCard, {
            props: { project: makeProject() },
        }).findAll('a');

        expect(links.map((link) => link.attributes('href'))).toEqual([
            'https://github.com/example/app',
            'https://github.com/example/app-e2e',
            'https://app.example.com',
        ]);
        for (const link of links) {
            expect(link.attributes('target')).toBe('_blank');
            expect(link.attributes('rel')).toBe('noopener noreferrer');
        }
        expect(links[0].text()).toBe(
            'App Repo for Example App (opens in a new tab)',
        );
    });

    it('hides the parts that have no content', () => {
        const wrapper = mount(ProjectCard, {
            props: {
                project: makeProject({
                    liveDemoUrl: null,
                    e2eNote: null,
                }),
            },
        });

        expect(wrapper.text()).not.toContain('Live Demo');
        expect(wrapper.text()).not.toContain('Playwright E2E');
    });
});
