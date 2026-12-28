import { describe, expect, it } from 'vitest';
import { mount } from '@vue/test-utils';
import ProjectCard from '@/components/ProjectCard.vue';
import ProjectCover from '@/components/ProjectCover.vue';
import { activeProjectId } from '@/lib/projectTransition';
import { makeProjectSummary } from '../fixtures';

describe('ProjectCard', () => {
    it('shows its image and links to the project page', () => {
        const wrapper = mount(ProjectCard, {
            props: { project: makeProjectSummary() },
        });

        const links = wrapper.findAll('a');
        expect(links).toHaveLength(1);
        expect(links[0].text()).toBe('Example App');
        expect(links[0].attributes('href')).toBe('/projects/example-app');
        expect(wrapper.find('img[src="/storage/1.jpg"]').exists()).toBe(true);
    });

    it('draws a cover when the project has no image', () => {
        const wrapper = mount(ProjectCard, {
            props: { project: makeProjectSummary({ cover: null }) },
        });

        expect(wrapper.find('img').exists()).toBe(false);
        expect(wrapper.find('canvas').exists()).toBe(true);
    });

    it('morphs its image only when the project page has one too', () => {
        activeProjectId.value = 1;
        const html = (overrides = {}) =>
            mount(ProjectCard, {
                props: { project: makeProjectSummary(overrides) },
            })
                .getComponent(ProjectCover)
                .attributes('style') ?? '';

        expect(html()).toContain('project-image');
        expect(html({ cover: null })).not.toContain('project-image');
    });
});
