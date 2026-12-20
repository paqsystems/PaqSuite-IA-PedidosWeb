import type { ReactNode } from 'react';

export type ProcessFiltersCardProps = {
  children: ReactNode;
  'data-testid'?: string;
};

/** Tarjeta §4.4 — `.ps-card` > `.ps-process-filters` (normas UI profesional). */
export function ProcessFiltersCard({ children, 'data-testid': testId }: ProcessFiltersCardProps) {
  return (
    <section className="ps-card">
      <div className="ps-process-filters" data-testid={testId}>
        {children}
      </div>
    </section>
  );
}