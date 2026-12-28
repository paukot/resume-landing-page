import { describe, expect, it } from 'vitest';
import { mount } from '@vue/test-utils';
import LoadingImage from '@/components/LoadingImage.vue';
import { makeImages } from '../fixtures';

const mountImage = (overrides = {}) =>
    mount(LoadingImage, {
        props: {
            image: { ...makeImages(1)[0], ...overrides },
            alt: 'Home page',
            fit: 'contain',
        },
    });

describe('LoadingImage', () => {
    it('shows the preview until the image has loaded', async () => {
        const [preview, image] = mountImage().findAll('img');
        expect(preview.classes()).not.toContain('opacity-0');
        expect(image.classes()).toContain('opacity-0');

        await image.trigger('load');
        expect(preview.classes()).toContain('opacity-0');
        expect(image.classes()).not.toContain('opacity-0');
    });

    it('works without a preview', () => {
        const images = mountImage({ preview: null }).findAll('img');

        expect(images).toHaveLength(1);
        expect(images[0].attributes('alt')).toBe('Home page');
    });
});
