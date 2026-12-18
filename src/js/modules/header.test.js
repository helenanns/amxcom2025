import { describe, expect, it } from 'vitest';
import { toggleMenu } from './header';

describe('toggleMenu', () => {
	it('returns safely when menu elements are absent', () => {
		globalThis.document = {
			querySelector: () => null,
		};

		expect(() => toggleMenu()).not.toThrow();
		delete globalThis.document;
	});
});
