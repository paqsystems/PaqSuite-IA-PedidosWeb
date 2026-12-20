import Button from 'devextreme-react/button';
import { useTranslation } from 'react-i18next';

export type ProcessFilterSearchButtonProps = {
  onClick: () => void;
  'data-testid': string;
  hintKey?: string;
  disabled?: boolean;
};

/** Botón Buscar §4.4.3 — solo icono lupa; caption en `hint`. */
export function ProcessFilterSearchButton({
  onClick,
  'data-testid': testId,
  hintKey = 'consultas.buscar',
  disabled = false,
}: ProcessFilterSearchButtonProps) {
  const { t } = useTranslation();

  return (
    <div className="ps-filter-search">
      <Button
        type="default"
        icon="search"
        stylingMode="contained"
        hint={t(hintKey)}
        disabled={disabled}
        onClick={onClick}
        elementAttr={{ class: 'ps-filter-search-btn', 'data-testid': testId }}
      />
    </div>
  );
}