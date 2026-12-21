import { afterEach, describe, expect, it, vi } from 'vitest';
import { closeNativeShellMenuDrawerIfOpen } from './closeNativeShellMenuDrawer';

vi.mock('../platform/isNativeApp', () => ({
  isNativeApp: () => true,
}));

describe('closeNativeShellMenuDrawerIfOpen', () => {
  afterEach(() => {
    document.body.innerHTML = '';
    vi.restoreAllMocks();
  });

  it('simula clic en hamburguesa si el drawer está abierto', () => {
    const shell = document.createElement('div');
    shell.setAttribute('data-testid', 'shellLayout');
    shell.classList.add('pqShell', 'pqShellMenuOpen');

    const toggleWrap = document.createElement('div');
    toggleWrap.setAttribute('data-testid', 'shellMenuToggle');
    const button = document.createElement('button');
    button.type = 'button';
    const clickSpy = vi.spyOn(button, 'click');
    toggleWrap.appendChild(button);
    document.body.append(shell, toggleWrap);

    closeNativeShellMenuDrawerIfOpen();

    expect(clickSpy).toHaveBeenCalledTimes(1);
  });

  it('no hace clic si el drawer está cerrado', () => {
    const shell = document.createElement('div');
    shell.setAttribute('data-testid', 'shellLayout');
    shell.classList.add('pqShell');

    const toggleWrap = document.createElement('div');
    toggleWrap.setAttribute('data-testid', 'shellMenuToggle');
    const button = document.createElement('button');
    const clickSpy = vi.spyOn(button, 'click');
    toggleWrap.appendChild(button);
    document.body.append(shell, toggleWrap);

    closeNativeShellMenuDrawerIfOpen();

    expect(clickSpy).not.toHaveBeenCalled();
  });
});