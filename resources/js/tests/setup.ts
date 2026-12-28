import { afterEach, vi } from 'vitest';
import { enableAutoUnmount } from '@vue/test-utils';

enableAutoUnmount(afterEach);

Object.defineProperty(navigator, 'clipboard', {
    configurable: true,
    value: { writeText: vi.fn() },
});

// Browser APIs jsdom lacks.
HTMLDialogElement.prototype.showModal = function () {
    this.open = true;
};

// Without a 2D context the hero animation stays off.
HTMLCanvasElement.prototype.getContext = vi.fn(() => null) as never;

window.matchMedia = vi.fn(() => ({
    matches: false,
    addEventListener: vi.fn(),
    removeEventListener: vi.fn(),
})) as never;

window.IntersectionObserver = class {
    observe = vi.fn();
    disconnect = vi.fn();
} as never;
