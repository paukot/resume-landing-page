import { describe, expect, it } from 'vitest';
import { mount } from '@vue/test-utils';
import Welcome from '@/pages/Welcome.vue';
import { makeContent, makeProject } from '../fixtures';

const headings = (projects = [makeProject()]) =>
    mount(Welcome, { props: { content: makeContent(), projects } })
        .findAll('main > section')
        .map((section) => section.get('h1, h2').text());

describe('Welcome', () => {
    it('renders the four sections in order', () => {
        expect(headings()).toEqual([
            'Building end-to-end tests.',
            'About me',
            'My projects',
            "Let's connect.",
        ]);
    });

    it('drops the projects section and every link to it when none are published', () => {
        const wrapper = mount(Welcome, {
            props: { content: makeContent(), projects: [] },
        });

        expect(headings([])).not.toContain('My projects');
        expect(wrapper.find('a[href="#projects"]').exists()).toBe(false);
    });
});
