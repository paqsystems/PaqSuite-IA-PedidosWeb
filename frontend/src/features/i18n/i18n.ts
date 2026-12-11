import i18n from 'i18next';
import { initReactI18next } from 'react-i18next';
import {
  registerEmpresasAdminI18nResources,
  registerGridI18nResources,
  registerPermisosAdminI18nResources,
  registerSecurityRolesI18nResources,
  registerTareasProgramadasI18nResources,
  registerUsuariosAdminI18nResources,
} from '@paqsuite/react-core';
import es from '../../locales/es.json';
import en from '../../locales/en.json';
import pt from '../../locales/pt.json';
import fr from '../../locales/fr.json';
import it from '../../locales/it.json';
import parametrosPedidosWebEn from '../../locales/parametros/pedidosWeb.en.json';
import parametrosPedidosWebIt from '../../locales/parametros/pedidosWeb.it.json';
import parametrosPedidosWebFr from '../../locales/parametros/pedidosWeb.fr.json';
import parametrosPedidosWebPt from '../../locales/parametros/pedidosWeb.pt.json';
import genLlmChatEs from '../../locales/genSdk/genLlmChat.es.json';
import genLlmChatEn from '../../locales/genSdk/genLlmChat.en.json';
import genLlmChatPt from '../../locales/genSdk/genLlmChat.pt.json';
import genLlmChatFr from '../../locales/genSdk/genLlmChat.fr.json';
import genLlmChatIt from '../../locales/genSdk/genLlmChat.it.json';
import genSmartCaptureEs from '../../locales/genSdk/genSmartCapture.es.json';
import genSmartCaptureEn from '../../locales/genSdk/genSmartCapture.en.json';
import genSmartCapturePt from '../../locales/genSdk/genSmartCapture.pt.json';
import genSmartCaptureFr from '../../locales/genSdk/genSmartCapture.fr.json';
import genSmartCaptureIt from '../../locales/genSdk/genSmartCapture.it.json';
import { defaultLocale } from './model/supportedLocales';
import { resolveInitialLocale } from './model/resolveInitialLocale';
import { syncDevExtremeLocale } from './syncDevExtremeLocale';

const initialLocale = resolveInitialLocale();

void i18n.use(initReactI18next).init({
  resources: {
    es: { translation: { ...es, ...genLlmChatEs, ...genSmartCaptureEs } },
    en: {
      translation: {
        ...en,
        ...parametrosPedidosWebEn,
        ...genLlmChatEn,
        ...genSmartCaptureEn,
      },
    },
    pt: {
      translation: {
        ...pt,
        ...parametrosPedidosWebPt,
        ...genLlmChatPt,
        ...genSmartCapturePt,
      },
    },
    fr: {
      translation: {
        ...fr,
        ...parametrosPedidosWebFr,
        ...genLlmChatFr,
        ...genSmartCaptureFr,
      },
    },
    it: {
      translation: {
        ...it,
        ...parametrosPedidosWebIt,
        ...genLlmChatIt,
        ...genSmartCaptureIt,
      },
    },
  },
  lng: initialLocale,
  fallbackLng: defaultLocale,
  interpolation: {
    escapeValue: false,
  },
});

registerGridI18nResources(i18n, 'translation');
registerTareasProgramadasI18nResources(i18n, 'translation');
registerEmpresasAdminI18nResources(i18n, 'translation');
registerSecurityRolesI18nResources(i18n, 'translation');
registerUsuariosAdminI18nResources(i18n, 'translation');
registerPermisosAdminI18nResources(i18n, 'translation');

syncDevExtremeLocale(initialLocale);

export default i18n;
