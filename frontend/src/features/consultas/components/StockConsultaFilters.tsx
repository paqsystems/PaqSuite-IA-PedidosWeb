import TextBox from 'devextreme-react/text-box';
import { useTranslation } from 'react-i18next';
import { ProcessFilterField } from '../../../shared/ui/process/ProcessFilterField';
import { ProcessFilterSearchButton } from '../../../shared/ui/process/ProcessFilterSearchButton';
import { ProcessFiltersCard } from '../../../shared/ui/process/ProcessFiltersCard';

export type StockConsultaFiltersProps = {
  value: string;
  isLoading: boolean;
  onValueChange: (value: string) => void;
  onSearch: () => void;
};

export function StockConsultaFilters({
  value,
  isLoading,
  onValueChange,
  onSearch,
}: StockConsultaFiltersProps) {
  const { t } = useTranslation();

  return (
    <ProcessFiltersCard data-testid="consulta-stock-filtros">
      <ProcessFilterField label={t('consultas.stock.filtroArticulo')}>
        <TextBox
          stylingMode="outlined"
          value={value}
          showClearButton={true}
          placeholder={t('consultas.stock.filtroArticuloPlaceholder')}
          valueChangeEvent="input"
          onValueChanged={(event) => onValueChange(String(event.value ?? ''))}
          inputAttr={{ 'data-testid': 'consulta-stock-filtro-q' }}
        />
      </ProcessFilterField>
      <ProcessFilterSearchButton
        data-testid="consulta-stock-search"
        disabled={isLoading}
        onClick={onSearch}
      />
    </ProcessFiltersCard>
  );
}