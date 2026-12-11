import type { ReactNode } from 'react';
import { useTranslation } from 'react-i18next';
import { processClassNames } from '@paqsuite/react-core';
import { HostProcessPageHead, useHostProcessPageHead } from './hostProcessPageHead';
import { resolvePedidosWebProcessPageHeadFallbacks } from './pedidosWebProcessPageHeadConfig';

export type PedidosWebProcessPageHeadProps = {
  menuRouteName: string;
  actions?: ReactNode;
  'data-testid'?: string;
};

export function PedidosWebProcessPageHead({
  menuRouteName,
  actions,
  'data-testid': testId,
}: PedidosWebProcessPageHeadProps) {
  const { t } = useTranslation();
  const fallbacks = resolvePedidosWebProcessPageHeadFallbacks(menuRouteName);
  const pageHead = useHostProcessPageHead(menuRouteName, (key) => t(key), {
    titleKey: fallbacks.titleKey,
    subtitleKey: fallbacks.subtitleKey,
    defaultIconName: fallbacks.defaultIconName,
  });

  return (
    <HostProcessPageHead
      eyebrow={pageHead.eyebrow}
      iconName={pageHead.iconName}
      processType={pageHead.processType}
      title={pageHead.title}
      subtitle={pageHead.subtitle}
      actions={actions}
      data-testid={testId ?? fallbacks.headTestId}
    />
  );
}

export type PedidosWebProcessPageShellProps = {
  menuRouteName: string;
  pageTestId: string;
  headActions?: ReactNode;
  children: ReactNode;
};

/** Envoltura proceso web con lienzo SDK (5.C2) + cabecera §4.3. */
export function PedidosWebProcessPageShell({
  menuRouteName,
  pageTestId,
  headActions,
  children,
}: PedidosWebProcessPageShellProps) {
  return (
    <section className={processClassNames.page} data-testid={pageTestId}>
      <PedidosWebProcessPageHead menuRouteName={menuRouteName} actions={headActions} />
      {children}
    </section>
  );
}