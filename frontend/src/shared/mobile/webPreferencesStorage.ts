/** Sustituto web de `@capacitor/preferences` (misma forma async que el plugin). */
export async function preferenceGet(key: string): Promise<string | null> {
  if (typeof localStorage === 'undefined') {
    return null;
  }

  return localStorage.getItem(key);
}

export async function preferenceSet(key: string, value: string): Promise<void> {
  if (typeof localStorage === 'undefined') {
    return;
  }

  localStorage.setItem(key, value);
}

export async function preferenceRemove(key: string): Promise<void> {
  if (typeof localStorage === 'undefined') {
    return;
  }

  localStorage.removeItem(key);
}