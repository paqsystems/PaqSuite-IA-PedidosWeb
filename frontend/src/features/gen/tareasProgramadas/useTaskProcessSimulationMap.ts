import { useEffect, useState } from 'react';
import { listTaskProcesses, type TaskProcessDto } from '@paqsuite/react-core';

type PlatformHeaders = {
  cliente: string;
  tenancy: 'single' | 'multi';
};

export function useTaskProcessSimulationMap(
  platform: PlatformHeaders,
  accessToken: string | undefined,
): Record<number, boolean> {
  const [supportsSimulationByProcessId, setSupportsSimulationByProcessId] = useState<
    Record<number, boolean>
  >({});

  useEffect(() => {
    let cancelled = false;

    void listTaskProcesses({
      platform,
      headers: accessToken ? { Authorization: `Bearer ${accessToken}` } : undefined,
    }).then((result) => {
      if (cancelled || result.kind !== 'ok') {
        return;
      }

      const items = (result.envelope.resultado?.items ?? []) as TaskProcessDto[];
      const map: Record<number, boolean> = {};
      for (const process of items) {
        map[process.id] = process.supportsSimulation;
      }
      setSupportsSimulationByProcessId(map);
    });

    return () => {
      cancelled = true;
    };
  }, [platform, accessToken]);

  return supportsSimulationByProcessId;
}