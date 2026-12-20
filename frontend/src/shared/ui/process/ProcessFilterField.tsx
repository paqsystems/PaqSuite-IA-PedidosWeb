import type { ReactNode } from 'react';

export type ProcessFilterFieldProps = {
  label: ReactNode;
  children: ReactNode;
  className?: string;
};

export function ProcessFilterField({ label, children, className }: ProcessFilterFieldProps) {
  return (
    <label className={['ps-filter-field', className].filter(Boolean).join(' ')}>
      <span>{label}</span>
      {children}
    </label>
  );
}