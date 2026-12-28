import { describe, expect, it } from 'vitest';
import { mount } from '@vue/test-utils';
import ProjectGallery from '@/components/ProjectGallery.vue';
import { makeImages } from '../fixtures';

const mountGallery = (count = 3) =>
    mount(ProjectGallery, {
        props: {
            images: makeImages(count),
            projectId: 1,
            projectTitle: 'Example App',
        },
    });

const press = async (
    wrapper: ReturnType<typeof mountGallery>,
    key: string,
    options: KeyboardEventInit = {},
) => {
    window.dispatchEvent(new KeyboardEvent('keydown', { key, ...options }));
    await wrapper.vm.$nextTick();
};

describe('ProjectGallery', () => {
    it('changes the image with the arrows and by clicking another image', async () => {
        const wrapper = mountGallery();
        expect(wrapper.text()).toContain('1 of 3');

        await wrapper.get('[aria-label="Next image"]').trigger('click');
        expect(wrapper.text()).toContain('Image 2');
        expect(wrapper.text()).toContain('2 of 3');

        await wrapper.get('[aria-label="Previous image"]').trigger('click');
        expect(wrapper.text()).toContain('1 of 3');

        await wrapper.findAll('li')[2].trigger('click');
        expect(wrapper.text()).toContain('3 of 3');
    });

    it('enlarges the active image and moves on from there', async () => {
        const wrapper = mountGallery();
        const dialog = wrapper.get('dialog');
        expect(dialog.attributes('open')).toBeUndefined();

        await wrapper.findAll('li')[0].trigger('click');
        expect(dialog.attributes('open')).toBeDefined();

        await dialog.get('[aria-label="Next enlarged image"]').trigger('click');
        expect(dialog.text()).toContain('Image 2');
        expect(wrapper.text()).toContain('2 of 3');
    });

    it('stops at both ends', async () => {
        const wrapper = mountGallery(2);
        const previous = wrapper.get('[aria-label="Previous image"]');
        const next = wrapper.get('[aria-label="Next image"]');

        await previous.trigger('click');
        expect(wrapper.text()).toContain('1 of 2');
        expect(previous.attributes('aria-disabled')).toBe('true');

        await next.trigger('click');
        await next.trigger('click');
        expect(wrapper.text()).toContain('2 of 2');
        expect(next.attributes('aria-disabled')).toBe('true');
    });

    it('follows the arrow keys but leaves browser shortcuts alone', async () => {
        const wrapper = mountGallery();

        await press(wrapper, 'ArrowRight');
        expect(wrapper.text()).toContain('2 of 3');

        await press(wrapper, 'ArrowLeft', { altKey: true });
        expect(wrapper.text()).toContain('2 of 3');

        await press(wrapper, 'ArrowLeft');
        expect(wrapper.text()).toContain('1 of 3');
    });

    it('hides the controls when there is only one image', () => {
        const wrapper = mountGallery(1);

        expect(wrapper.find('[aria-label="Next image"]').exists()).toBe(false);
        expect(wrapper.find('[aria-label="Previous image"]').exists()).toBe(
            false,
        );
        expect(wrapper.text()).not.toContain('1 of 1');
        expect(wrapper.text()).toContain('Enlarge');
    });
});
