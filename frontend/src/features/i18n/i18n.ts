import i18n from 'i18next';
import { initReactI18next } from 'react-i18next';
import {
  registerGridI18nResources,
  registerTareasProgramadasI18nResources,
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
import { defaultLocale } from './model/supportedLocales';
import { resolveInitialLocale } from './model/resolveInitialLocale';
import { syncDevExtremeLocale } from './syncDevExtremeLocale';

const initialLocale = resolveInitialLocale();

void i18n.use(initReactI18next).init({
  resources: {
    es: { translation: { ...es, ...genLlmChatEs } },
    en: { translation: { ...en, ...parametrosPedidosWebEn, ...genLlmChatEn } },
    pt: { translation: { ...pt, ...parametrosPedidosWebPt, ...genLlmChatPt } },
    fr: { translation: { ...fr, ...parametrosPedidosWebFr, ...genLlmChatFr } },
    it: { translation: { ...it, ...parametrosPedidosWebIt, ...genLlmChatIt } },
  },
  lng: initialLocale,
  fallbackLng: defaultLocale,
  interpolation: {
    escapeValue: false,
  },
});

registerGridI18nResources(i18n, 'translation');
registerTareasProgramadasI18nResources(i18n, 'translation');

syncDevExtremeLocale(initialLocale);

export default i18n;
