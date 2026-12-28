import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { easedJump } from '@/lib/easedJump';

const SECTION_TOP = 1000;

const clickSectionLink = () => {
    const link = document.createElement('a');
    link.href = '#projects';
    link.addEventListener('click', easedJump);
    link.click();
    window.scrollY = SECTION_TOP; // The browser's own jump.
};

describe('easedJump', () => {
    let frames: FrameRequestCallback[];
    const runFrame = (time: number) =>
        frames.splice(0).forEach((frame) => frame(time));

    beforeEach(() => {
        frames = [];
        vi.stubGlobal('scrollY', 0);
        vi.stubGlobal('requestAnimationFrame', (frame: FrameRequestCallback) =>
            frames.push(frame),
        );
        vi.stubGlobal('scrollTo', vi.fn());
    });

    afterEach(() => vi.unstubAllGlobals());

    it('starts fast, slows down and lands on the section', () => {
        clickSectionLink();

        [0, 225, 900].forEach(runFrame);

        const positions = vi
            .mocked(window.scrollTo)
            .mock.calls.map((call) => Number(call[1]));
        expect(positions[0]).toBe(0);
        expect(positions[1]).toBeGreaterThan(SECTION_TOP / 2);
        expect(positions[2]).toBe(SECTION_TOP);
        expect(frames).toHaveLength(0);
    });

    it('lets the visitor take over by scrolling', () => {
        clickSectionLink();
        runFrame(0);

        window.dispatchEvent(new Event('wheel'));
        runFrame(225);

        expect(window.scrollTo).toHaveBeenCalledTimes(1);
    });

    it('leaves the jump instant when reduced motion is preferred', () => {
        vi.stubGlobal('matchMedia', () => ({ matches: true }));

        clickSectionLink();

        expect(frames).toHaveLength(0);
    });
});
