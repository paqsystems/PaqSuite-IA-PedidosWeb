import { afterEach, describe, expect, it, vi } from 'vitest';
import { resolveTasksBackupBackend } from './resolveTasksBackupBackend';

describe('resolveTasksBackupBackend', () => {
  afterEach(() => {
    vi.unstubAllEnvs();
  });

  it('usa rds por defecto cuando VITE_PAQSUITE_TASKS_BACKUP_BACKEND no está definido', () => {
    vi.stubEnv('VITE_PAQSUITE_TASKS_BACKUP_BACKEND', '');
    expect(resolveTasksBackupBackend()).toBe('rds');
  });

  it('acepta windows en minúsculas', () => {
    vi.stubEnv('VITE_PAQSUITE_TASKS_BACKUP_BACKEND', 'windows');
    expect(resolveTasksBackupBackend()).toBe('windows');
  });

  it('normaliza mayúsculas a windows', () => {
    vi.stubEnv('VITE_PAQSUITE_TASKS_BACKUP_BACKEND', 'WINDOWS');
    expect(resolveTasksBackupBackend()).toBe('windows');
  });

  it('cualquier otro valor cae en rds', () => {
    vi.stubEnv('VITE_PAQSUITE_TASKS_BACKUP_BACKEND', 'legacy');
    expect(resolveTasksBackupBackend()).toBe('rds');
  });
});