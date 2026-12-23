import { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { useLocation, useNavigate, useSearchParams } from 'react-router-dom';
import { useTranslation } from 'react-i18next';
import { custom } from 'devextreme/ui/dialog';
import Button from 'devextreme-react/button';
import SelectBox from 'devextreme-react/select-box';
import { SelectBoxDx } from '../../../shared/ui/controls/SelectBoxDx';
import Toast from 'devextreme-react/toast';
import { isDevExtremeUserChange } from '../../../shared/ui/devextremeUserChange';
import { isNativeApp } from '../../../shared/platform/isNativeApp';
import { useRequiredSessionContext } from '../../auth/AuthProvider';
import { fetchPublicConfig } from '../../config/api/publicConfigApi';
import { ExcelImportToolbar } from '@paqsuite/react-core';
import { PedidosWebProcessPageShell } from '../../../shared/ui/process/PedidosWebProcessPageHead';
import type { ExcelImportCompletePayload } from '@paqsuite/react-core';
import {
  cancelarEdicionPedido,
  copiarComprobante,
  fetchArticulosPreciosCatalogoCarga,
  fetchArticulosStockCatalogoCarga,
  fetchCabeceraInicial,
  fetchClientes,
  fetchComprobante,
  fetchParametrosCarga,
  grabarComprobante,
  iniciarEdicionPedido,
  type ArticuloOption,
  type ClienteOption,
  type ComprobanteRenglon,
  type ParametrosCarga,
} from '../api/comprobanteApi';
import { ComprobanteCabeceraForm } from '../components/ComprobanteCabeceraForm';
import { ComprobanteLeyendasPie } from '../components/ComprobanteLeyendasPie';
import TextArea from 'devextreme-react/text-area';
import { PedidosCargaArticulosStockLoadPanel } from '../components/PedidosCargaArticulosStockLoadPanel';
import { PedidosCargaArticuloSelectPrecarga } from '../components/PedidosCargaArticuloSelectPrecarga';
import { PedidosCargaArticuloSelectRemoto } from '../components/PedidosCargaArticuloSelectRemoto';
import { PedidosCargaConfirmacionDialog } from '../components/PedidosCargaConfirmacionDialog';
import { PedidosCargaErroresGrabacionDialog } from '../components/PedidosCargaErroresGrabacionDialog';
import { PedidosCargaRenglonesGrid } from '../components/PedidosCargaRenglonesGrid';
import { CargaDeudaSaldoPanel } from '../components/CargaDeudaSaldoPanel';
import {
  emptyComprobanteCabecera,
  type CabeceraCatalogos,
  type ComprobanteCabecera,
} from '../types/comprobanteCabecera';
import {
  type ClienteSortField,
  etiquetaCliente,
  ordenarArticulosPorDescripcion,
  ordenarClientes,
} from '../utils/cargaCatalogos';
import {
  shouldBloquearClientePorPrecargaStock,
  shouldMostrarPanelPrecargaStock,
  shouldPrecargarArticulosPreciosPorLista,
  shouldPrecargarArticulosStockEnMount,
} from '../utils/pedidosCargaCatalogoMountPolicy';
import { actualizarPreciosRenglonesPorLista } from '../utils/actualizarPreciosRenglones';
import { mergeArticulosStockPrecios } from '../utils/mergeArticulosStockPrecios';
import { EXCEL_PROCESO_PEDIDO_INDIVIDUAL } from '../constants/excelImportCarga';
import { extractValidRowsFromGenExcelComplete } from '../utils/mapGenExcelImportComplete';
import {
  isPedidosCargaExcelImportDisabled,
  mapExcelRowToCabecera,
  mapExcelRowsToRenglones,
  type ExcelImportRowPayload,
} from '../utils/mapExcelImportToCarga';
import {
  calcularBonificacionNeta,
  calcularTotalesComprobante,
  createEmptyRenglon,
  eliminarRenglonDeLista,
  formatImporteMoneda,
  nextRenglonNumber,
  normalizarPorcIvaAlmacenado,
  renglonesValidosParaGrabar,
  tieneRenglonesCargados,
} from '../utils/renglonesCarga';
import { fromCantidadUsuario, enrichRenglonesEquivalenciaVentas, resolveEquivalenciaVentas } from '../utils/cargaUnidadesVenta';
import {
  computeLeyendasDirtyFlags,
  createLeyendasSnapshot,
  mapLeyendasDirtyToApi,
  type LeyendasSnapshot,
} from '../utils/leyendasDirtySession';
import { resolveGrabacionErrorMessages } from '../utils/resolveGrabacionErrorMessages';
import {
  resolveCargaErrorDialogMessages,
  resolvePedidosCargaErroresDialogCopy,
  type PedidosCargaErroresDialogContext,
} from '../utils/resolvePedidosCargaErroresDialogCopy';
import { CargaAsistenteIaSdkPanel } from '../cargaAsistenteIa/components/CargaAsistenteIaSdkPanel';
import { PedidosCargaImportBand } from '../components/PedidosCargaImportBand';
import {
  buildCargaAsistenteDraftContext,
  mapFunctionalProfileToPerfilUsuario,
} from '../cargaAsistenteIa/utils/buildCargaAsistenteDraftContext';
import type { CargaAsistenteAddRenglonPayload } from '../cargaAsistenteIa/utils/applyCargaAsistenteActions';
import { resolveAsistenteCantidadPair } from '../cargaAsistenteIa/utils/resolveAsistenteCantidadPair';
import { patchAsistenteCabecera } from '../cargaAsistenteIa/utils/patchAsistenteCabecera';
import { PedidosCargaMobilePage } from './PedidosCargaMobilePage';
import {
  buildImportacionMasivaCargaHydration,
  clearImportacionMasivaConsultPayload,
  IMPORTACION_MASIVA_CONSULT_QUERY,
  resolveImportacionMasivaCargaContext,
} from '../importacionMasiva/utils/importacionMasivaCargaReadonly';
import { mergeImportacionMasivaCabeceraWithInicial } from '../importacionMasiva/utils/mergeImportacionMasivaCabeceraWithInicial';
import './PedidosCargaPage.css';

const emptyCatalogos: CabeceraCatalogos = {
  condicionesVenta: [],
  transportes: [],
  listasPrecios: [],
  direccionesEntrega: [],
  perfiles: [],
};

export function PedidosCargaPage() {
  if (isNativeApp()) {
    return <PedidosCargaMobilePage />;
  }

  return <PedidosCargaWebPage />;
}

function PedidosCargaWebPage() {
  const navigate = useNavigate();
  const location = useLocation();
  const [searchParams] = useSearchParams();
  const sessionContext = useRequiredSessionContext();
  const { t } = useTranslation();
  const edicionIniciadaRef = useRef(false);
  const codPedidoEdicionRef = useRef<string | null>(null);
  const ultimaAccionGrabacionRef = useRef<'pedido' | 'presupuesto' | null>(null);
  const isHydratingComprobanteRef = useRef(false);
  const hydratingFromExcelImportRef = useRef(false);
  const erroresDialogClosingRef = useRef(false);
  const articulosStockLoadRef = useRef<Promise<void> | null>(null);
  const articulosPreciosLoadRef = useRef<Promise<void> | null>(null);
  const articulosListaPreciosRef = useRef<number | null>(null);

  const [clientes, setClientes] = useState<ClienteOption[]>([]);
  const [clientesLoading, setClientesLoading] = useState(false);
  const [selectedCliente, setSelectedCliente] = useState<string | null>(null);
  const [cabecera, setCabecera] = useState<ComprobanteCabecera | null>(null);
  const leyendasSnapshotRef = useRef<LeyendasSnapshot | null>(null);
  const [catalogos, setCatalogos] = useState<CabeceraCatalogos>(emptyCatalogos);
  const [parametrosCarga, setParametrosCarga] = useState<ParametrosCarga | null>(null);
  const [articuloSeleccionado, setArticuloSeleccionado] = useState<string | null>(null);
  const [articuloSeleccionadoDataRemoto, setArticuloSeleccionadoDataRemoto] =
    useState<ArticuloOption | null>(null);
  const [articulosStock, setArticulosStock] = useState<ArticuloOption[]>([]);
  const [articulosPrecios, setArticulosPrecios] = useState<ArticuloOption[]>([]);
  const [articulosStockLoading, setArticulosStockLoading] = useState(false);
  const [articulosPreciosLoading, setArticulosPreciosLoading] = useState(false);
  const [articulosPreciosListaCargada, setArticulosPreciosListaCargada] = useState<number | null>(null);
  const [codPedidoActual, setCodPedidoActual] = useState<string | null>(null);
  const [estadoActual, setEstadoActual] = useState<number | null>(null);
  const [codPedidoOrigen, setCodPedidoOrigen] = useState<string | null>(null);
  const [codPresupuestoOrigen, setCodPresupuestoOrigen] = useState<string | null>(null);
  const [codComprobanteOrigenCopia, setCodComprobanteOrigenCopia] = useState<string | null>(null);
  const [renglones, setRenglones] = useState<ComprobanteRenglon[]>([createEmptyRenglon(1)]);
  const renglonesRef = useRef(renglones);
  renglonesRef.current = renglones;
  const listaPreciosAnteriorRef = useRef<number | null>(null);
  const [isLoading, setIsLoading] = useState(false);
  const [cabeceraLoading, setCabeceraLoading] = useState(false);
  const [mailToastVisible, setMailToastVisible] = useState(false);
  const [pendingMailToast, setPendingMailToast] = useState(false);
  const [successToastVisible, setSuccessToastVisible] = useState(false);
  const [successMessage, setSuccessMessage] = useState('');
  const [confirmacionVisible, setConfirmacionVisible] = useState(false);
  const [mailAvisoVisible, setMailAvisoVisible] = useState(false);
  const [saveError, setSaveError] = useState<string | null>(null);
  const [erroresGrabacionVisible, setErroresGrabacionVisible] = useState(false);
  const [erroresGrabacionMessages, setErroresGrabacionMessages] = useState<string[]>([]);
  const [erroresDialogContext, setErroresDialogContext] =
    useState<PedidosCargaErroresDialogContext>('grabacion');
  const [clienteSelectKey, setClienteSelectKey] = useState(0);
  const [clienteSortField, setClienteSortField] = useState<ClienteSortField>('razonSocial');
  const [autoOpenRenglonId, setAutoOpenRenglonId] = useState<number | null>(null);
  const [excelImportEnabled, setExcelImportEnabled] = useState(false);

  const consultStorageKey = searchParams.get(IMPORTACION_MASIVA_CONSULT_QUERY);
  const isImportacionMasivaPopupConsult = consultStorageKey !== null;
  const [importacionMasivaContext] = useState(() =>
    resolveImportacionMasivaCargaContext({
      locationState: location.state,
      consultStorageKey:
        consultStorageKey ??
        new URLSearchParams(window.location.search).get(IMPORTACION_MASIVA_CONSULT_QUERY),
    }),
  );
  const isImportacionMasivaReadonly =
    importacionMasivaContext !== null || isImportacionMasivaPopupConsult;

  const modo = searchParams.get('modo') ?? 'nuevo';
  const comprobanteId = searchParams.get('codComprobante') ?? searchParams.get('id');
  const readOnly = modo === 'ver' || isImportacionMasivaReadonly;
  const isClienteProfile =
    sessionContext.functionalProfile === 'cliente' || sessionContext.codCliente !== null;

  const excelImportDisabled = useMemo(
    () =>
      isPedidosCargaExcelImportDisabled({
        excelImportEnabled,
        readOnly,
        modo,
        comprobanteId: comprobanteId ?? null,
        renglones,
        isClienteProfile,
        selectedCliente,
      }),
    [
      comprobanteId,
      excelImportEnabled,
      isClienteProfile,
      modo,
      readOnly,
      renglones,
      selectedCliente,
    ],
  );

  const clientesOrdenados = useMemo(
    () => ordenarClientes(clientes, clienteSortField),
    [clientes, clienteSortField],
  );

  const articulosOrdenados = useMemo(
    () => ordenarArticulosPorDescripcion(mergeArticulosStockPrecios(articulosStock, articulosPrecios)),
    [articulosPrecios, articulosStock],
  );

  useEffect(() => {
    if (articulosOrdenados.length === 0) {
      return;
    }

    setRenglones((current) => enrichRenglonesEquivalenciaVentas(current, articulosOrdenados));
  }, [articulosOrdenados]);

  const busquedaRemota = parametrosCarga?.articulosCargaBusquedaRemota === true;

  const articuloSeleccionadoDataPrecarga = useMemo(() => {
    if (!articuloSeleccionado) {
      return null;
    }

    return articulosOrdenados.find((item) => item.codArticulo === articuloSeleccionado) ?? null;
  }, [articuloSeleccionado, articulosOrdenados]);

  const articuloSeleccionadoData = busquedaRemota
    ? articuloSeleccionadoDataRemoto
    : articuloSeleccionadoDataPrecarga;

  const articulosStockPrecargaPendiente = articulosStockLoading && articulosStock.length === 0;

  const bloqueoClientePorPrecargaStock = shouldBloquearClientePorPrecargaStock(
    parametrosCarga?.articulosCargaBusquedaRemota,
    articulosStockPrecargaPendiente,
  );

  const panelPrecargaStockVisible = shouldMostrarPanelPrecargaStock(
    parametrosCarga?.articulosCargaBusquedaRemota,
    articulosStockPrecargaPendiente,
  );

  const listaPreciosArticulosValida = useMemo(() => {
    const codLista = Number(cabecera?.listaPrecios);
    return (
      cabecera?.listaPrecios !== null &&
      cabecera?.listaPrecios !== undefined &&
      !Number.isNaN(codLista) &&
      codLista > 0
    );
  }, [cabecera?.listaPrecios]);

  const articulosPreciosListos = useMemo(() => {
    if (!listaPreciosArticulosValida) {
      return false;
    }

    const codLista = Number(cabecera?.listaPrecios);
    return !articulosPreciosLoading && articulosPreciosListaCargada === codLista;
  }, [
    articulosPreciosListaCargada,
    articulosPreciosLoading,
    cabecera?.listaPrecios,
    listaPreciosArticulosValida,
  ]);

  const clienteSortOptions = useMemo(
    () =>
      (['codCliente', 'razonSocial', 'nombreFantasia'] as const).map((field) => ({
        value: field,
        label: t(`pedidos.carga.clienteOrden.${field}`),
      })),
    [t],
  );

  const clienteNombre = useMemo(() => {
    if (!selectedCliente) {
      return '';
    }

    const cliente = clientes.find((item) => item.codCliente === selectedCliente);
    return cliente ? etiquetaCliente(cliente) : selectedCliente;
  }, [clientes, selectedCliente]);

  const handleCabeceraChange = useCallback((next: ComprobanteCabecera) => {
    setCabecera({
      ...next,
      descuento: calcularBonificacionNeta(next.bonif1, next.bonif2, next.bonif3),
    });
  }, []);

  const tipoComprobanteLabel = isImportacionMasivaReadonly
    ? importacionMasivaContext?.borrador.esPedido !== false
      ? t('pedidos.carga.tipoPedido')
      : t('pedidos.carga.tipoPresupuesto')
    : estadoActual === 99 || searchParams.get('tipoOrigen') === 'presupuesto'
      ? t('pedidos.carga.tipoPresupuesto')
      : t('pedidos.carga.tipoPedido');

  const showGrabarPedido = useMemo(() => {
    if (readOnly) {
      return false;
    }

    if (modo === 'convertir') {
      return true;
    }

    return modo === 'nuevo' || modo === 'copia' || modo === 'editar' || estadoActual === 99;
  }, [estadoActual, modo, readOnly]);

  const showGrabarPresupuesto = useMemo(() => {
    if (readOnly || modo === 'convertir') {
      return false;
    }

    return (
      modo === 'nuevo' ||
      modo === 'copia' ||
      modo === 'editar' ||
      estadoActual === 0 ||
      estadoActual === -1 ||
      estadoActual === 99
    );
  }, [estadoActual, modo, readOnly]);

  const captureLeyendasSnapshot = useCallback((cabeceraValue: ComprobanteCabecera) => {
    leyendasSnapshotRef.current = createLeyendasSnapshot(cabeceraValue);
  }, []);

  const openErroresDialog = useCallback(
    (context: PedidosCargaErroresDialogContext, messages: string[]) => {
      erroresDialogClosingRef.current = false;
      setSaveError(null);
      setErroresDialogContext(context);
      setErroresGrabacionMessages(messages);
      setErroresGrabacionVisible(true);
    },
    [],
  );

  const loadCabeceraForCliente = useCallback(async (codCliente: string) => {
    if (hydratingFromExcelImportRef.current) {
      return;
    }

    setCabeceraLoading(true);
    try {
      const result = await fetchCabeceraInicial(codCliente);
      setCabecera(result.cabecera);
      captureLeyendasSnapshot(result.cabecera);
      setCatalogos(result.catalogos);
      setSaveError(null);
    } catch (error) {
      const emptyCabecera = emptyComprobanteCabecera(codCliente);
      setCabecera(emptyCabecera);
      captureLeyendasSnapshot(emptyCabecera);
      setCatalogos(emptyCatalogos);
      openErroresDialog(
        'cabecera',
        resolveCargaErrorDialogMessages(error, t, 'pedidos.carga.errorCargaCabecera'),
      );
    } finally {
      setCabeceraLoading(false);
    }
  }, [captureLeyendasSnapshot, openErroresDialog, t]);

  const loadArticulosStock = useCallback(async (options?: { force?: boolean }) => {
    if (!options?.force && articulosStockLoadRef.current) {
      return articulosStockLoadRef.current;
    }

    let loadPromise!: Promise<void>;
    loadPromise = (async () => {
      setArticulosStockLoading(true);

      try {
        const data = await fetchArticulosStockCatalogoCarga();
        if (articulosStockLoadRef.current === loadPromise) {
          setArticulosStock(data);
        }
      } catch {
        if (articulosStockLoadRef.current === loadPromise) {
          setArticulosStock([]);
        }
      } finally {
        if (articulosStockLoadRef.current === loadPromise) {
          setArticulosStockLoading(false);
          articulosStockLoadRef.current = null;
        }
      }
    })();

    articulosStockLoadRef.current = loadPromise;
    return loadPromise;
  }, []);

  const loadArticulosPrecios = useCallback(async (options?: { force?: boolean; listaPrecios?: number | null }) => {
    const codListaNum =
      options?.listaPrecios !== undefined && options.listaPrecios !== null
        ? Number(options.listaPrecios)
        : null;

    if (codListaNum === null || Number.isNaN(codListaNum) || codListaNum <= 0) {
      return;
    }

    if (
      !options?.force &&
      articulosPreciosLoadRef.current &&
      articulosListaPreciosRef.current === codListaNum
    ) {
      return articulosPreciosLoadRef.current;
    }

    let loadPromise!: Promise<void>;
    loadPromise = (async () => {
      setArticulosPreciosLoading(true);
      setArticulosPreciosListaCargada(null);

      try {
        const data = await fetchArticulosPreciosCatalogoCarga(codListaNum);
        if (articulosPreciosLoadRef.current === loadPromise) {
          setArticulosPrecios(data);
          articulosListaPreciosRef.current = codListaNum;
          setArticulosPreciosListaCargada(codListaNum);
        }
      } catch {
        if (articulosPreciosLoadRef.current === loadPromise) {
          setArticulosPrecios([]);
          articulosListaPreciosRef.current = null;
          setArticulosPreciosListaCargada(null);
        }
      } finally {
        if (articulosPreciosLoadRef.current === loadPromise) {
          setArticulosPreciosLoading(false);
          articulosPreciosLoadRef.current = null;
        }
      }
    })();

    articulosPreciosLoadRef.current = loadPromise;
    return loadPromise;
  }, []);

  useEffect(() => {
    let mounted = true;

    const loadExcelImportFlag = () => {
      void fetchPublicConfig()
        .then((config) => {
          if (mounted) {
            setExcelImportEnabled(config.excelImportEnabled);
          }
        })
        .catch(() => {
          if (mounted) {
            setExcelImportEnabled(false);
          }
        });
    };

    loadExcelImportFlag();

    const onFocus = () => {
      loadExcelImportFlag();
    };
    window.addEventListener('focus', onFocus);

    return () => {
      mounted = false;
      window.removeEventListener('focus', onFocus);
    };
  }, [sessionContext.user.id]);

  useEffect(() => {
    let mounted = true;

    const load = async () => {
      try {
        const parametros = await fetchParametrosCarga();
        if (!mounted) {
          return;
        }

        setParametrosCarga(parametros);
      } catch {
        if (mounted) {
          setParametrosCarga(null);
        }
      }
    };

    void load();

    return () => {
      mounted = false;
    };
  }, []);

  useEffect(() => {
    if (!importacionMasivaContext) {
      return;
    }

    let mounted = true;
    isHydratingComprobanteRef.current = true;
    setCabeceraLoading(true);
    setIsLoading(true);

    const hydration = buildImportacionMasivaCargaHydration(importacionMasivaContext.borrador);

    void (async () => {
      try {
        // Misma fuente de catálogos que copia/consulta: cabecera inicial del cliente.
        const result = await fetchCabeceraInicial(hydration.selectedCliente);
        if (!mounted) {
          return;
        }

        setCodPedidoActual(null);
        setCodPedidoOrigen(null);
        setCodPresupuestoOrigen(null);
        setCodComprobanteOrigenCopia(null);
        setSelectedCliente(hydration.selectedCliente);
        setCatalogos(result.catalogos);
        setCabecera(mergeImportacionMasivaCabeceraWithInicial(hydration.cabecera, result.cabecera));
        setRenglones(hydration.renglones);
        setEstadoActual(hydration.estadoActual);
      } catch {
        if (!mounted) {
          return;
        }

        setCodPedidoActual(null);
        setCodPedidoOrigen(null);
        setCodPresupuestoOrigen(null);
        setCodComprobanteOrigenCopia(null);
        setSelectedCliente(hydration.selectedCliente);
        setCatalogos(emptyCatalogos);
        setCabecera(hydration.cabecera);
        setRenglones(hydration.renglones);
        setEstadoActual(hydration.estadoActual);
      } finally {
        if (mounted) {
          setCabeceraLoading(false);
          setIsLoading(false);
          window.requestAnimationFrame(() => {
            isHydratingComprobanteRef.current = false;
          });
        }
      }
    })();

    return () => {
      mounted = false;
    };
  }, [importacionMasivaContext]);

  useEffect(() => {
    if (isClienteProfile) {
      if (isImportacionMasivaReadonly) {
        return;
      }

      const codCliente = sessionContext.codCliente ?? '';
      setSelectedCliente(codCliente);
      if (codCliente && modo === 'nuevo' && !comprobanteId) {
        void loadCabeceraForCliente(codCliente);
      }
      return;
    }

    let mounted = true;

    const load = async () => {
      setClientesLoading(true);

      try {
        const data = await fetchClientes(sessionContext.user.id);
        if (!mounted) {
          return;
        }

        setClientes(data);
        setSaveError(null);
      } catch {
        if (!mounted) {
          return;
        }

        setClientes([]);
        openErroresDialog(
          'clientes',
          [t('pedidos.carga.errorCargaClientes')],
        );
      } finally {
        if (mounted) {
          setClientesLoading(false);
        }
      }
    };

    void load();

    return () => {
      mounted = false;
    };
  }, [
    comprobanteId,
    isClienteProfile,
    isImportacionMasivaReadonly,
    loadCabeceraForCliente,
    modo,
    openErroresDialog,
    sessionContext.codCliente,
    sessionContext.user.id,
    t,
  ]);

  useEffect(() => {
    if (parametrosCarga === null) {
      return;
    }

    if (!shouldPrecargarArticulosStockEnMount(parametrosCarga.articulosCargaBusquedaRemota)) {
      return;
    }

    void loadArticulosStock();
  }, [loadArticulosStock, parametrosCarga]);

  useEffect(() => {
    if (parametrosCarga === null) {
      return;
    }

    const codListaRaw = cabecera?.listaPrecios ?? null;
    const codLista = codListaRaw !== null ? Number(codListaRaw) : null;

    if (
      codLista === null ||
      Number.isNaN(codLista) ||
      codLista <= 0 ||
      !shouldPrecargarArticulosPreciosPorLista(parametrosCarga.articulosCargaBusquedaRemota, readOnly)
    ) {
      setArticulosPrecios([]);
      setArticulosPreciosListaCargada(null);
      articulosListaPreciosRef.current = null;
      return;
    }

    void loadArticulosPrecios({ listaPrecios: codLista });
  }, [cabecera?.listaPrecios, loadArticulosPrecios, parametrosCarga, readOnly]);

  useEffect(() => {
    if (isImportacionMasivaReadonly) {
      return;
    }

    if (!comprobanteId) {
      setCodComprobanteOrigenCopia(null);
      return;
    }

    if (modo === 'copia') {
      setCodComprobanteOrigenCopia(comprobanteId);
    }

    let mounted = true;

    const load = async () => {
      setIsLoading(true);
      isHydratingComprobanteRef.current = true;
      try {
        if (modo === 'copia') {
          const tipoDestino =
            searchParams.get('tipoOrigen') === 'presupuesto' ? 'presupuesto' : 'pedido';
          const copia = await copiarComprobante(comprobanteId, tipoDestino);
          if (!mounted) {
            return;
          }

          const { catalogos: catalogosInicial } = await fetchCabeceraInicial(copia.cabecera.codCliente);
          if (!mounted) {
            return;
          }

          setCodPedidoActual(null);
          setEstadoActual(tipoDestino === 'presupuesto' ? 99 : 0);
          setCodPedidoOrigen(null);
          setCodPresupuestoOrigen(null);
          setSelectedCliente(copia.cabecera.codCliente ?? sessionContext.codCliente ?? null);
          setCabecera(copia.cabecera);
          captureLeyendasSnapshot(copia.cabecera);
          setCatalogos(catalogosInicial);
          setRenglones(
            copia.renglones.length > 0 ? copia.renglones : [createEmptyRenglon(1)],
          );
          return;
        }

        const comprobante = await fetchComprobante(comprobanteId);
        if (!mounted) {
          return;
        }

        const esCopiaOConversion = modo === 'copia' || modo === 'convertir';
        setCodPedidoActual(esCopiaOConversion ? null : comprobante.codPedido);
        setEstadoActual(comprobante.estado);
        setSelectedCliente(comprobante.codCliente ?? sessionContext.codCliente ?? null);
        setCabecera(comprobante.cabecera);
        captureLeyendasSnapshot(comprobante.cabecera);
        setCatalogos(comprobante.catalogos);
        setRenglones(
          comprobante.renglones.length > 0 ? comprobante.renglones : [createEmptyRenglon(1)],
        );

        if (comprobante.estado === 99) {
          setCodPresupuestoOrigen(esCopiaOConversion ? comprobante.codPedido : comprobante.codPedido);
        } else if (comprobante.estado === 0 || comprobante.estado === -1) {
          setCodPedidoOrigen(esCopiaOConversion ? comprobante.codPedido : comprobante.codPedido);
        }

        if (modo === 'editar' && comprobante.estado === 0) {
          await iniciarEdicionPedido(comprobante.codPedido);
          if (mounted) {
            edicionIniciadaRef.current = true;
            codPedidoEdicionRef.current = comprobante.codPedido;
            setEstadoActual(-1);
          }
        }
      } catch (error) {
        if (mounted) {
          const context: PedidosCargaErroresDialogContext =
            modo === 'copia' ? 'copia' : 'comprobante';
          openErroresDialog(
            context,
            resolveCargaErrorDialogMessages(error, t, 'pedidos.carga.errorCargaComprobante'),
          );
          if (context === 'comprobante') {
            setSelectedCliente(null);
            setCabecera(null);
            setCatalogos(emptyCatalogos);
            setRenglones([createEmptyRenglon(1)]);
          }
        }
      } finally {
        if (mounted) {
          setIsLoading(false);
          window.requestAnimationFrame(() => {
            window.requestAnimationFrame(() => {
              isHydratingComprobanteRef.current = false;
            });
          });
        } else {
          isHydratingComprobanteRef.current = false;
        }
      }
    };

    void load();

    return () => {
      mounted = false;
    };
  }, [
    comprobanteId,
    isImportacionMasivaReadonly,
    modo,
    openErroresDialog,
    searchParams,
    sessionContext.codCliente,
    t,
  ]);

  useEffect(
    () => () => {
      const codPedido = codPedidoEdicionRef.current;
      if (edicionIniciadaRef.current && codPedido) {
        void cancelarEdicionPedido(codPedido).catch(() => undefined);
      }
    },
    [],
  );

  const confirmarCambioCliente = useCallback(
    () =>
      new Promise<boolean>((resolve) => {
        if (!tieneRenglonesCargados(renglones)) {
          resolve(true);
          return;
        }

        const dialog = custom({
          title: t('pedidos.carga.cambioClienteTitulo'),
          messageHtml: t('pedidos.carga.cambioClienteMensaje'),
          dragEnabled: false,
          buttons: [
            {
              text: t('pedidos.carga.cambioClienteCancelar'),
              onClick: () => resolve(false),
            },
            {
              text: t('pedidos.carga.cambioClienteConfirmar'),
              type: 'default',
              onClick: () => resolve(true),
            },
          ],
        });

        dialog.show();
      }),
    [renglones, t],
  );

  const handleClienteChange = useCallback(
    async (codCliente: string | null) => {
      if (isHydratingComprobanteRef.current || hydratingFromExcelImportRef.current) {
        return;
      }

      if (!codCliente) {
        setSelectedCliente(null);
        setCabecera(null);
        setCatalogos(emptyCatalogos);
        setArticuloSeleccionado(null);
        setArticulosPrecios([]);
        setArticulosPreciosListaCargada(null);
        articulosListaPreciosRef.current = null;
        setRenglones([createEmptyRenglon(1)]);
        return;
      }

      setSelectedCliente(codCliente);
      setRenglones([createEmptyRenglon(1)]);
      setArticuloSeleccionado(null);
      setArticulosPrecios([]);
      setArticulosPreciosListaCargada(null);
      articulosListaPreciosRef.current = null;
      await loadCabeceraForCliente(codCliente);
    },
    [loadCabeceraForCliente],
  );

  useEffect(() => {
    const codListaRaw = cabecera?.listaPrecios ?? null;
    const codLista = codListaRaw !== null ? Number(codListaRaw) : null;

    if (codLista === null || Number.isNaN(codLista) || codLista <= 0 || readOnly) {
      listaPreciosAnteriorRef.current = codLista;
      return;
    }

    const listaAnterior = listaPreciosAnteriorRef.current;
    listaPreciosAnteriorRef.current = codLista;

    if (listaAnterior === null || listaAnterior === codLista) {
      return;
    }

    let cancelled = false;

    void (async () => {
      try {
        const renglonesActualizados = await actualizarPreciosRenglonesPorLista(
          renglonesRef.current,
          codLista,
        );

        if (!cancelled) {
          setRenglones(renglonesActualizados);
        }
      } catch {
        // Mantiene precios previos si falla la consulta.
      }
    })();

    return () => {
      cancelled = true;
    };
  }, [cabecera?.listaPrecios, readOnly]);

  const resetParaNuevoComprobante = useCallback(async () => {
    edicionIniciadaRef.current = false;
    codPedidoEdicionRef.current = null;
    ultimaAccionGrabacionRef.current = null;
    listaPreciosAnteriorRef.current = null;

    setCodPedidoActual(null);
    setEstadoActual(null);
    setCodPedidoOrigen(null);
    setCodPresupuestoOrigen(null);
    setCodComprobanteOrigenCopia(null);
    setRenglones([createEmptyRenglon(1)]);
    setArticuloSeleccionado(null);
    setAutoOpenRenglonId(null);
    setSaveError(null);
    setErroresGrabacionVisible(false);
    setErroresGrabacionMessages([]);
    setConfirmacionVisible(false);
    setSuccessToastVisible(false);
    setSuccessMessage('');
    setMailAvisoVisible(false);
    setMailToastVisible(false);
    setPendingMailToast(false);

    if (isClienteProfile) {
      const codCliente = sessionContext.codCliente ?? selectedCliente ?? '';
      if (codCliente) {
        setSelectedCliente(codCliente);
        await loadCabeceraForCliente(codCliente);
      }
      return;
    }

    setSelectedCliente(null);
    setCabecera(null);
    setCatalogos(emptyCatalogos);
    setClienteSelectKey((value) => value + 1);

    if (comprobanteId || modo !== 'nuevo') {
      navigate('/pedidos/carga?modo=nuevo', { replace: true });
    }
  }, [
    comprobanteId,
    isClienteProfile,
    loadCabeceraForCliente,
    modo,
    navigate,
    selectedCliente,
    sessionContext.codCliente,
  ]);

  const handleErroresDialogClose = useCallback(() => {
    if (erroresDialogClosingRef.current) {
      return;
    }

    erroresDialogClosingRef.current = true;
    setErroresGrabacionVisible(false);
    if (resolvePedidosCargaErroresDialogCopy(erroresDialogContext).navigateBackOnClose) {
      navigate(-1);
    }
  }, [erroresDialogContext, navigate]);

  const handleCancelar = useCallback(async () => {
    const codPedido = codPedidoEdicionRef.current;
    if (edicionIniciadaRef.current && codPedido) {
      try {
        await cancelarEdicionPedido(codPedido);
      } catch {
        // Prioriza limpiar pantalla; el backend puede liberar bloqueo por timeout.
      }
    }

    await resetParaNuevoComprobante();
  }, [resetParaNuevoComprobante]);

  const handlePostGrabacion = useCallback(() => {
    const accionGrabacion = ultimaAccionGrabacionRef.current;
    ultimaAccionGrabacionRef.current = null;

    if (!accionGrabacion) {
      return;
    }

    const cargaRecurrente = parametrosCarga?.cargaRecurrente ?? true;

    if (cargaRecurrente) {
      void resetParaNuevoComprobante();
      return;
    }

    const destino =
      accionGrabacion === 'presupuesto' ? '/presupuestos/ingresados' : '/pedidos/ingresados';
    navigate(destino);
  }, [navigate, parametrosCarga?.cargaRecurrente, resetParaNuevoComprobante]);

  const handleAgregarArticulo = useCallback(() => {
    if (readOnly || !articuloSeleccionado || !articuloSeleccionadoData || !cabecera) {
      return;
    }

    const articulo = articuloSeleccionadoData;
    const renglonesActivos = renglonesValidosParaGrabar(renglones);
    const yaExiste = renglonesActivos.some((renglon) => renglon.codArticulo === articulo.codArticulo);
    if (yaExiste) {
      setSaveError(t('pedidos.carga.articuloDuplicado'));
      return;
    }

    setSaveError(null);
    const sinVacios = renglonesValidosParaGrabar(renglones);
    const cargaUnidadesVenta = parametrosCarga?.cargaUnidadesVenta ?? false;
    const pair = fromCantidadUsuario(1, articulo.equivalenciaVentas, cargaUnidadesVenta);
    const nuevoRenglon: ComprobanteRenglon = {
      renglon: nextRenglonNumber(sinVacios),
      codArticulo: articulo.codArticulo,
      descripcionArticulo: articulo.descripcion,
      cantidad: pair.cantidad,
      cantidadVenta: pair.cantidadVenta,
      equivalenciaVentas: resolveEquivalenciaVentas(articulo.equivalenciaVentas),
      precio: articulo.precio ?? 0,
      porcBonif: articulo.bonificacion,
      porcIva: normalizarPorcIvaAlmacenado(articulo.porcIva),
    };

    setRenglones([...sinVacios, nuevoRenglon]);
    setAutoOpenRenglonId(nuevoRenglon.renglon);
    setArticuloSeleccionado(null);
    if (busquedaRemota) {
      setArticuloSeleccionadoDataRemoto(null);
    }
  }, [
    articuloSeleccionado,
    articuloSeleccionadoData,
    busquedaRemota,
    cabecera,
    parametrosCarga?.cargaUnidadesVenta,
    readOnly,
    renglones,
    t,
  ]);

  const buildAsistenteDraftContext = useCallback(
    () =>
      buildCargaAsistenteDraftContext({
        selectedCliente,
        cabecera,
        renglones,
        readOnly,
        modo,
        perfilUsuario: mapFunctionalProfileToPerfilUsuario(sessionContext.functionalProfile),
      }),
    [cabecera, modo, readOnly, renglones, selectedCliente, sessionContext.functionalProfile],
  );

  const handleAsistenteAddRenglon = useCallback((payload: CargaAsistenteAddRenglonPayload) => {
    const cargaUnidadesVenta = parametrosCarga?.cargaUnidadesVenta ?? false;
    const pair = resolveAsistenteCantidadPair(payload, cargaUnidadesVenta);

    setRenglones((current) => {
      const sinVacios = renglonesValidosParaGrabar(current);
      const nuevoRenglon: ComprobanteRenglon = {
        renglon: nextRenglonNumber(sinVacios),
        codArticulo: payload.codArticulo,
        descripcionArticulo: payload.descripcion ?? '',
        cantidad: pair.cantidad,
        cantidadVenta: pair.cantidadVenta,
        equivalenciaVentas: pair.equivalenciaVentas,
        precio: payload.precio ?? 0,
        porcBonif: payload.porcBonif ?? 0,
        porcIva: payload.porcIva ?? 21,
      };

      return [...sinVacios, nuevoRenglon];
    });
  }, [parametrosCarga?.cargaUnidadesVenta]);

  const handleAsistenteUpdateRenglon = useCallback(
    (payload: {
      renglon: number;
      cantidad?: number;
      cantidadVenta?: number;
      equivalenciaVentas?: number;
      precio?: number;
      porcBonif?: number;
    }) => {
      const cargaUnidadesVenta = parametrosCarga?.cargaUnidadesVenta ?? false;

      setRenglones((current) =>
        current.map((row) => {
          if (row.renglon !== payload.renglon) {
            return row;
          }

          const next = {
            ...row,
            precio: payload.precio !== undefined ? payload.precio : row.precio,
            porcBonif: payload.porcBonif !== undefined ? payload.porcBonif : row.porcBonif,
          };

          if (payload.cantidad === undefined && payload.cantidadVenta === undefined) {
            return next;
          }

          const pair = resolveAsistenteCantidadPair(
            {
              cantidad: payload.cantidad ?? row.cantidad,
              cantidadVenta: payload.cantidadVenta,
              equivalenciaVentas:
                payload.equivalenciaVentas ?? row.equivalenciaVentas,
            },
            cargaUnidadesVenta,
          );

          return {
            ...next,
            cantidad: pair.cantidad,
            cantidadVenta: pair.cantidadVenta,
            equivalenciaVentas: pair.equivalenciaVentas,
          };
        }),
      );
    },
    [parametrosCarga?.cargaUnidadesVenta],
  );

  const handleAsistenteRemoveRenglon = useCallback((renglon: number) => {
    setRenglones((current) => eliminarRenglonDeLista(current, renglon));
  }, []);

  const handleAsistenteUpdateCabeceraField = useCallback((field: string, value: unknown) => {
    setCabecera((current) => {
      if (!current) {
        return current;
      }

      return patchAsistenteCabecera(current, { [field]: value });
    });
  }, []);

  const handleAsistentePatchCabeceraFields = useCallback((fields: Record<string, unknown>) => {
    setCabecera((current) => {
      if (!current) {
        return current;
      }

      return patchAsistenteCabecera(current, fields);
    });
  }, []);

  const handleAsistenteApplyImageExtract = useCallback((payload: Record<string, unknown>) => {
    const renglonesValidos = Array.isArray(payload.renglonesValidos)
      ? payload.renglonesValidos
      : [];

    if (renglonesValidos.length === 0) {
      return;
    }

    setRenglones((current) => {
      let next = renglonesValidosParaGrabar(current);

      for (const item of renglonesValidos) {
        if (!item || typeof item !== 'object') {
          continue;
        }

        const row = item as Record<string, unknown>;
        const codArticulo = String(row.codArticulo ?? '').trim();
        if (codArticulo === '') {
          continue;
        }

        next = [
          ...next,
          {
            renglon: nextRenglonNumber(next),
            codArticulo,
            descripcionArticulo: String(row.descripcion ?? ''),
            cantidad: Number(row.cantidad) > 0 ? Number(row.cantidad) : 1,
            cantidadVenta:
              row.cantidadVenta !== undefined
                ? Number(row.cantidadVenta)
                : Number(row.cantidad) > 0
                  ? Number(row.cantidad)
                  : 1,
            equivalenciaVentas:
              row.equivalenciaVentas !== undefined
                ? Number(row.equivalenciaVentas)
                : undefined,
            precio: row.precio !== undefined ? Number(row.precio) : 0,
            porcBonif: row.porcBonif !== undefined ? Number(row.porcBonif) : 0,
            porcIva: 21,
          },
        ];
      }

      return next.length > 0 ? next : [createEmptyRenglon(1)];
    });
  }, []);

  const bonificacionNetaCabecera = useMemo(() => {
    if (!cabecera) {
      return 0;
    }

    return calcularBonificacionNeta(cabecera.bonif1, cabecera.bonif2, cabecera.bonif3);
  }, [cabecera]);

  const totales = useMemo(
    () => calcularTotalesComprobante(renglones, bonificacionNetaCabecera),
    [bonificacionNetaCabecera, renglones],
  );
  const modificaPrecio = parametrosCarga?.modificaPrecio ?? true;
  const modificaBonArt = parametrosCarga?.modificaBonArt ?? true;
  const monedaSimbolo = '$';

  const saveComprobante = async (accionGrabacion: 'pedido' | 'presupuesto') => {
    if (!selectedCliente || !cabecera || readOnly) {
      return;
    }

    const renglonesGrabar = renglonesValidosParaGrabar(renglones);
    if (renglonesGrabar.length === 0) {
      setSaveError(t('pedidos.carga.sinRenglones'));
      return;
    }

    setSaveError(null);
    setIsLoading(true);
    try {
      const esEdicionPedido = estadoActual === 0 || estadoActual === -1;
      const esEdicionPresupuesto = estadoActual === 99;
      const esConversionPresupuestoAPedido =
        accionGrabacion === 'pedido' && (estadoActual === 99 || modo === 'convertir');
      const esConversionPedidoAPresupuesto =
        accionGrabacion === 'presupuesto' && esEdicionPedido;

      const codPedidoParaGrabar = (() => {
        if (esConversionPresupuestoAPedido) {
          return null;
        }

        if (accionGrabacion === 'presupuesto') {
          return esEdicionPresupuesto ? codPedidoActual : null;
        }

        return esEdicionPedido ? codPedidoActual : null;
      })();

      const codPresupuestoParaConversion = esConversionPresupuestoAPedido
        ? (codPresupuestoOrigen ?? comprobanteId ?? codPedidoActual)
        : null;

      const codPedidoParaConversion = esConversionPedidoAPresupuesto
        ? (codPedidoOrigen ?? codPedidoActual)
        : null;

      const response = await grabarComprobante({
        accionGrabacion,
        codPedido: codPedidoParaGrabar,
        codPedidoOrigen: codPedidoParaConversion,
        codPresupuestoOrigen: codPresupuestoParaConversion,
        codComprobanteOrigenCopia: modo === 'copia' ? codComprobanteOrigenCopia : null,
        cabecera: {
          ...cabecera,
          codCliente: selectedCliente,
          descuento: bonificacionNetaCabecera,
        },
        renglones: renglonesGrabar,
        leyendasDirty: mapLeyendasDirtyToApi(
          computeLeyendasDirtyFlags(cabecera, leyendasSnapshotRef.current),
        ),
      });

      const resultado = response.resultado;
      const nroVisible = resultado.nro_visible ?? 0;
      const guidSufijo = resultado.guidSufijo ?? '';

      edicionIniciadaRef.current = false;
      codPedidoEdicionRef.current = null;
      ultimaAccionGrabacionRef.current = accionGrabacion;

      setSuccessMessage(
        t('pedidos.carga.grabacionExitosa', {
          numero: nroVisible,
          guid: guidSufijo,
        }),
      );
      setConfirmacionVisible(true);
      setSuccessToastVisible(true);

      if (resultado.cod_pedido) {
        setCodPedidoActual(resultado.cod_pedido);
      }

      if (typeof resultado.estado === 'number') {
        setEstadoActual(resultado.estado);
      }

      if (resultado.mailEnviado === false) {
        setPendingMailToast(true);
        setMailAvisoVisible(true);
        window.setTimeout(() => {
          setMailToastVisible(true);
        }, 500);
      }
    } catch (error) {
      const messages = resolveGrabacionErrorMessages(error, t);
      if (messages.length > 0) {
        openErroresDialog('grabacion', messages);
      } else {
        setSaveError(t('pedidos.carga.errorGrabacion'));
      }
    } finally {
      setIsLoading(false);
    }
  };

  const cabeceraReady = cabecera !== null && selectedCliente !== null;
  const erroresDialogCopy = resolvePedidosCargaErroresDialogCopy(erroresDialogContext);

  const handleExcelImportComplete = useCallback(
    async (validRows: ExcelImportRowPayload[]) => {
      if (validRows.length === 0) {
        return;
      }

      const firstRow = validRows[0];
      const codCliente = String(firstRow.cod_cliente ?? '').trim();
      if (!codCliente) {
        return;
      }

      hydratingFromExcelImportRef.current = true;
      setSaveError(null);

      try {
        const cabeceraResult = await fetchCabeceraInicial(codCliente);
        const mergedCabecera = mapExcelRowToCabecera(firstRow, cabeceraResult.cabecera);
        mergedCabecera.descuento = calcularBonificacionNeta(
          mergedCabecera.bonif1,
          mergedCabecera.bonif2,
          mergedCabecera.bonif3,
        );
        const importedRenglones = mapExcelRowsToRenglones(validRows);

        setSelectedCliente(codCliente);
        setCatalogos(cabeceraResult.catalogos);
        setCabecera(mergedCabecera);
        captureLeyendasSnapshot(mergedCabecera);
        setRenglones(importedRenglones);
        setArticuloSeleccionado(null);
        setAutoOpenRenglonId(null);
        setSuccessMessage(t('pedidos.carga.excelImport.importSuccess'));
        setSuccessToastVisible(true);
      } catch (error) {
        openErroresDialog(
          'cabecera',
          resolveCargaErrorDialogMessages(error, t, 'pedidos.carga.errorCargaCabecera'),
        );
      } finally {
        window.requestAnimationFrame(() => {
          window.requestAnimationFrame(() => {
            hydratingFromExcelImportRef.current = false;
          });
        });
      }
    },
    [captureLeyendasSnapshot, openErroresDialog, t],
  );

  const showPedidosCargaExcelImport =
    excelImportEnabled && !isImportacionMasivaReadonly && !isNativeApp();

  const cargaAsistentePanel = !isImportacionMasivaReadonly ? (
    <CargaAsistenteIaSdkPanel
      consultasHostId="pedidosCargaAsistenteConsultas"
      buildDraftContext={buildAsistenteDraftContext}
      readOnly={readOnly}
      onSelectCliente={async (codCliente) => {
        await handleClienteChange(codCliente);
      }}
      onClearDraft={() => {
        void handleClienteChange(null);
      }}
      onAddRenglon={handleAsistenteAddRenglon}
      onUpdateRenglon={handleAsistenteUpdateRenglon}
      onRemoveRenglon={handleAsistenteRemoveRenglon}
      onUpdateCabeceraField={handleAsistenteUpdateCabeceraField}
      onPatchCabeceraFields={handleAsistentePatchCabeceraFields}
      onGrabarPedido={() => {
        void saveComprobante('pedido');
      }}
      onGrabarPresupuesto={() => {
        void saveComprobante('presupuesto');
      }}
      onApplyImageExtract={handleAsistenteApplyImageExtract}
    />
  ) : null;

  const cargaHeadActions = showPedidosCargaExcelImport ? null : (
    <div className="pedidosCargaPage__headerEnd">
      <p className="pedidosCargaPage__tipo" data-testid="label-tipo-comprobante">
        {tipoComprobanteLabel}
      </p>
      {cargaAsistentePanel}
    </div>
  );

  return (
    <PedidosWebProcessPageShell
      menuRouteName="/pedidos/carga"
      pageTestId="page-pedidos-carga"
      headActions={cargaHeadActions}
    >
      <div className="pedidosCargaPage">
      {isImportacionMasivaReadonly ? (
        <span hidden data-testid="cargaModoReadonlyMasiva" aria-hidden="true" />
      ) : null}
      <div id="pedidosCargaAsistenteConsultas" />

      {readOnly ? (
        <p data-testid="label-modo-solo-lectura">{t('pedidos.carga.modoSoloLectura')}</p>
      ) : null}

      {isImportacionMasivaPopupConsult && importacionMasivaContext === null ? (
        <p className="pedidosCargaPage__error" role="alert" data-testid="carga-consulta-masiva-error">
          {t('pedidos.importacionMasiva.consultaPayloadPerdido')}
        </p>
      ) : null}

      {showPedidosCargaExcelImport ? (
        <PedidosCargaImportBand
          excelToolbar={
            <ExcelImportToolbar
              processCode={EXCEL_PROCESO_PEDIDO_INDIVIDUAL}
              capabilityEnabled={excelImportEnabled}
              disabled={excelImportDisabled}
              t={(key) => t(key)}
              onComplete={(payload: ExcelImportCompletePayload) => {
                void handleExcelImportComplete(extractValidRowsFromGenExcelComplete(payload));
              }}
            />
          }
          hint={t('pedidos.carga.excelImport.toolbarHint')}
          tipoComprobante={
            <p className="pedidosCargaPage__tipo" data-testid="label-tipo-comprobante">
              {tipoComprobanteLabel}
            </p>
          }
          asistentePanel={cargaAsistentePanel}
        />
      ) : null}

      {isImportacionMasivaReadonly ? (
        <div className="pedidosCargaPage__toolbar">
          <div className="pedidosCargaPage__toolbarLeft">
            <div data-testid="cargaVolverImportacionMasiva">
              <Button
                text={
                  isImportacionMasivaPopupConsult
                    ? t('pedidos.importacionMasiva.cerrarConsulta')
                    : t('pedidos.importacionMasiva.volver')
                }
                stylingMode="outlined"
                onClick={() => {
                  if (isImportacionMasivaPopupConsult) {
                    if (consultStorageKey) {
                      clearImportacionMasivaConsultPayload(consultStorageKey);
                    }
                    window.close();
                    return;
                  }
                  navigate('/pedidos/importacion-masiva');
                }}
              />
            </div>
          </div>
        </div>
      ) : (
        <div className="pedidosCargaPage__toolbar">
          <div className="pedidosCargaPage__toolbarLeft">
            <div data-testid="btn-cancelar-carga">
              <Button
                text={t('pedidos.carga.cancelar')}
                stylingMode="text"
                onClick={() => {
                  void handleCancelar();
                }}
              />
            </div>
          </div>
          <div className="pedidosCargaPage__toolbarCenter">
            {showGrabarPresupuesto ? (
              <div data-testid="btn-grabar-presupuesto">
                <Button
                  text={t('pedidos.carga.grabarPresupuesto')}
                  type="default"
                  stylingMode="outlined"
                  disabled={isLoading || !cabeceraReady}
                  onClick={() => {
                    void saveComprobante('presupuesto');
                  }}
                />
              </div>
            ) : null}
          </div>
          <div className="pedidosCargaPage__toolbarRight">
            {showGrabarPedido ? (
              <div data-testid="btn-grabar-pedido">
                <Button
                  text={t('pedidos.carga.grabarPedido')}
                  type="default"
                  stylingMode="contained"
                  disabled={isLoading || !cabeceraReady}
                  onClick={() => {
                    void saveComprobante('pedido');
                  }}
                />
              </div>
            ) : null}
          </div>
        </div>
      )}

      {saveError ? (
        <p className="pedidosCargaPage__error" role="alert" data-testid="carga-error">
          {saveError}
        </p>
      ) : null}

      <div className="pedidosCargaPage__body">
        <section className="pedidosCargaPage__panel pedidosCargaPage__cabeceraBand" data-testid="form-cabecera-carga">
          <h3 className="pedidosCargaPage__panelTitle">{t('pedidos.carga.cabeceraTitle')}</h3>
          {selectedCliente ? <span data-testid="cliente-cargado" hidden aria-hidden="true" /> : null}

          {isClienteProfile ? (
            <div className="pedidosCargaPage__clienteSelectColumn">
              <p data-testid="cliente-fijo">{clienteNombre || selectedCliente}</p>
              {selectedCliente ? <CargaDeudaSaldoPanel codCliente={selectedCliente} /> : null}
            </div>
          ) : (
            <div className="pedidosCargaPage__clienteRow">
              <SelectBox
                label={t('pedidos.carga.clienteOrdenarPor')}
                dataSource={clienteSortOptions}
                valueExpr="value"
                displayExpr="label"
                value={clienteSortField}
                disabled={bloqueoClientePorPrecargaStock}
                onValueChanged={(event) => {
                  if (!isDevExtremeUserChange(event)) {
                    return;
                  }

                  setClienteSortField((event.value as ClienteSortField) ?? 'razonSocial');
                }}
                inputAttr={{ 'data-testid': 'cliente-orden-select' }}
              />
              <div className="pedidosCargaPage__clienteSelectColumn">
                <SelectBoxDx
                  key={`cliente-select-${clienteSelectKey}`}
                  dataSource={clientesOrdenados}
                  valueExpr="codCliente"
                  displayExpr={(item: ClienteOption | null) =>
                    item ? etiquetaCliente(item) : ''
                  }
                  searchEnabled={true}
                  searchExpr={['codCliente', 'razonSocial', 'nombreFantasia', 'nombre']}
                  value={selectedCliente}
                  readOnly={readOnly}
                  disabled={bloqueoClientePorPrecargaStock}
                  isLoading={clientesLoading}
                  autoSelectSingleMatch={!readOnly && !bloqueoClientePorPrecargaStock}
                  onValueChanged={(event) => {
                    if (isHydratingComprobanteRef.current || !isDevExtremeUserChange(event)) {
                      return;
                    }

                    const nextCliente = (event.value as string | null) ?? null;
                    if (nextCliente === selectedCliente) {
                      return;
                    }

                    void (async () => {
                      const confirmed = await confirmarCambioCliente();
                      if (!confirmed) {
                        setClienteSelectKey((value) => value + 1);
                        return;
                      }

                      await handleClienteChange(nextCliente);
                    })();
                  }}
                  placeholder={t('pedidos.carga.clientePlaceholder')}
                  showClearButton={!readOnly}
                  inputAttr={{ 'data-testid': 'cliente-select' }}
                />
                {selectedCliente ? <CargaDeudaSaldoPanel codCliente={selectedCliente} /> : null}
              </div>
            </div>
          )}

          {!selectedCliente && !isClienteProfile ? (
            <p>{t('pedidos.carga.seleccioneCliente')}</p>
          ) : null}
          {selectedCliente && cabeceraReady && cabecera && !cabeceraLoading ? (
            <ComprobanteCabeceraForm
              cabecera={cabecera}
              catalogos={catalogos}
              parametrosCarga={parametrosCarga}
              readOnly={readOnly}
              clienteNombre={isClienteProfile ? clienteNombre : undefined}
              onChange={handleCabeceraChange}
            />
          ) : null}
          {selectedCliente && cabeceraLoading ? (
            <p>{t('pedidos.carga.cabeceraCargando')}</p>
          ) : null}
        </section>

        <div className="pedidosCargaPage__middle">
          <aside className="pedidosCargaPage__leyendasColumn">
            {cabeceraReady && cabecera ? (
              <ComprobanteLeyendasPie
                cabecera={cabecera}
                readOnly={readOnly}
                onChange={setCabecera}
              />
            ) : null}
          </aside>

          <div className="pedidosCargaPage__gridColumn">
            {!readOnly ? (
              <section className="pedidosCargaPage__panel" data-testid="form-articulo-carga">
                <h3 className="pedidosCargaPage__panelTitle">{t('pedidos.carga.articulosTitle')}</h3>
                <div className="pedidosCargaPage__articuloRow">
                  {busquedaRemota ? (
                    <PedidosCargaArticuloSelectRemoto
                      listaPrecios={cabecera?.listaPrecios ?? null}
                      listaPreciosValida={listaPreciosArticulosValida}
                      articuloSeleccionado={articuloSeleccionado}
                      onArticuloSeleccionadoChange={setArticuloSeleccionado}
                      onArticuloDataChange={setArticuloSeleccionadoDataRemoto}
                      onAgregar={handleAgregarArticulo}
                      agregarDisabled={!articuloSeleccionado || !articuloSeleccionadoData}
                      t={t}
                    />
                  ) : (
                    <PedidosCargaArticuloSelectPrecarga
                      articulosOrdenados={articulosOrdenados}
                      articuloSeleccionado={articuloSeleccionado}
                      onArticuloSeleccionadoChange={setArticuloSeleccionado}
                      listaPreciosValida={listaPreciosArticulosValida}
                      articulosStockLoading={articulosStockLoading}
                      articulosStockEmpty={articulosStock.length === 0}
                      articulosPreciosListos={articulosPreciosListos}
                      articulosPreciosLoading={articulosPreciosLoading}
                      onRefreshStock={() => {
                        void loadArticulosStock({ force: true });
                      }}
                      onAgregar={handleAgregarArticulo}
                      agregarDisabled={!articuloSeleccionado || !articuloSeleccionadoData}
                      t={t}
                    />
                  )}
                </div>
              </section>
            ) : null}

            <section className="pedidosCargaPage__panel">
              <h3 className="pedidosCargaPage__panelTitle">{t('pedidos.carga.renglonesTitle')}</h3>
              <PedidosCargaRenglonesGrid
                renglones={renglones}
                readOnly={readOnly}
                isLoading={isLoading}
                modificaPrecio={modificaPrecio}
                modificaBonArt={modificaBonArt}
                cargaUnidadesVenta={parametrosCarga?.cargaUnidadesVenta ?? false}
                bonificacionNetaCabecera={bonificacionNetaCabecera}
                monedaSimbolo={monedaSimbolo}
                autoOpenRenglonId={autoOpenRenglonId}
                onAutoOpenConsumed={() => setAutoOpenRenglonId(null)}
                onRenglonesChange={setRenglones}
              />
            </section>
          </div>
        </div>

        <div className="pedidosCargaPage__footer">
          {cabeceraReady && cabecera ? (
            <section className="pedidosCargaPage__panel pedidosCargaPage__observacionesPanel">
              <div className="pedidosCargaPage__observacionesField">
                <TextArea
                  label={t('pedidos.carga.cabecera.observaciones')}
                  value={cabecera.observaciones}
                  height="100%"
                  readOnly={readOnly}
                  onValueChanged={(event) => {
                    if (!isDevExtremeUserChange(event)) {
                      return;
                    }

                    setCabecera({
                      ...cabecera,
                      observaciones: String(event.value ?? ''),
                    });
                  }}
                  inputAttr={{ 'data-testid': 'cabecera-observaciones' }}
                />
              </div>
            </section>
          ) : (
            <div className="pedidosCargaPage__observacionesPlaceholder" />
          )}

          <section className="pedidosCargaPage__panel pedidosCargaPage__totalesPanel" data-testid="totales-carga">
            <h3 className="pedidosCargaPage__panelTitle">{t('pedidos.carga.totalesTitle')}</h3>
            {mailAvisoVisible ? (
              <p data-testid="aviso-mail-envio-fallido" role="status">
                {t('pedidos.carga.mailEnvioFallido')}
              </p>
            ) : null}
            <div className="pedidosCargaPage__totales">
              <p>
                <span>{t('pedidos.carga.subtotal')}</span>
                <span data-testid="totales-subtotal">
                  {formatImporteMoneda(monedaSimbolo, totales.subtotal)}
                </span>
              </p>
              <p>
                <span>{t('pedidos.carga.iva')}</span>
                <span data-testid="totales-iva">
                  {formatImporteMoneda(monedaSimbolo, totales.iva)}
                </span>
              </p>
              <p className="pedidosCargaPage__totalesTotal">
                <span>{t('pedidos.carga.total')}</span>
                <span data-testid="totales-total">
                  {formatImporteMoneda(monedaSimbolo, totales.total)}
                </span>
              </p>
            </div>
          </section>
        </div>

      </div>

      <PedidosCargaArticulosStockLoadPanel visible={panelPrecargaStockVisible} />

      <PedidosCargaConfirmacionDialog
        visible={confirmacionVisible}
        message={successMessage}
        onClose={() => {
          setConfirmacionVisible(false);
          handlePostGrabacion();
        }}
      />

      <PedidosCargaErroresGrabacionDialog
        visible={erroresGrabacionVisible}
        messages={erroresGrabacionMessages}
        titleKey={erroresDialogCopy.titleKey}
        introKey={erroresDialogCopy.introKey}
        testId={erroresDialogCopy.testId}
        onClose={handleErroresDialogClose}
      />

      <Toast
        visible={successToastVisible}
        message={successMessage}
        type="success"
        displayTime={5000}
        onHiding={() => {
          setSuccessToastVisible(false);
          if (pendingMailToast) {
            setMailToastVisible(true);
            setPendingMailToast(false);
          }
        }}
        elementAttr={{ 'data-testid': 'toast-grabacion-exitosa' }}
      />
      <Toast
        visible={mailToastVisible}
        message={t('pedidos.carga.mailEnvioFallido')}
        type="warning"
        displayTime={4000}
        onHiding={() => setMailToastVisible(false)}
        elementAttr={{ 'data-testid': 'toast-mail-envio-fallido' }}
      />
      </div>
    </PedidosWebProcessPageShell>
  );
}
