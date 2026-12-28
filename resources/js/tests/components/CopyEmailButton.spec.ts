import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { flushPromises, mount } from '@vue/test-utils';
import CopyEmailButton from '@/components/CopyEmailButton.vue';

const writeText = vi.spyOn(navigator.clipboard, 'writeText');

const clickCopy = async () => {
    const wrapper = mount(CopyEmailButton, {
        props: { email: 'hello@example.com' },
    });
    await wrapper.get('button').trigger('click');
    await flushPromises();

    return wrapper;
};

describe('CopyEmailButton', () => {
    beforeEach(() => vi.useFakeTimers());
    afterEach(() => vi.useRealTimers());

    it('copies the address and confirms it for two seconds', async () => {
        writeText.mockResolvedValue();
        const wrapper = await clickCopy();
        const status = wrapper.get('[role="status"]');

        expect(writeText).toHaveBeenCalledWith('hello@example.com');
        expect(status.text()).toBe('Email address copied');

        await vi.advanceTimersByTimeAsync(2000);

        expect(status.text()).toBe('');
    });

    it('points to the email link when copying fails', async () => {
        writeText.mockRejectedValue(new Error('denied'));
        const status = (await clickCopy()).get('[role="status"]');

        expect(status.text()).toBe(
            "Couldn't copy. Use the email link instead.",
        );
        expect(status.classes()).not.toContain('sr-only');
    });
});
