// =============================================================================
// PaqSuite móvil · Tema del Framework para Flutter
// Versión 1 · 18/12/2026
//
// App nativa con Flutter (NO Capacitor, NO WebView).
// Mismos valores que paqsuite-tokens.css (web): 8 paletas × 3 tamaños de texto
// = 24 apariencias. No cambies los colores a mano: si cambia la marca, se
// regenera este archivo junto con el CSS.
//
// Uso:
//   MaterialApp(theme: PsTheme.build(PsPalette.paqsystems, PsTextSize.estandar), ...)
//   final ps = PsTokens.of(context);   // colores y medidas del Framework
// =============================================================================

import 'package:flutter/material.dart';

/// Las 8 paletas (mismo orden y nombres que la web).
enum PsPalette { paqsystems, carmin, verde, celeste, violeta, oscuro, luna, contraste }

/// Los 3 tamaños de texto (equivalen a las densidades de la web).
enum PsTextSize { compacto, estandar, amplio }

extension PsPaletteLabel on PsPalette {
  String get label => const {
        PsPalette.paqsystems: 'PaqSystems',
        PsPalette.carmin: 'Carmín',
        PsPalette.verde: 'Verde',
        PsPalette.celeste: 'Celeste',
        PsPalette.violeta: 'Violeta',
        PsPalette.oscuro: 'Oscuro',
        PsPalette.luna: 'Luna',
        PsPalette.contraste: 'Alto contraste',
      }[this]!;
  bool get isDark => const {PsPalette.violeta, PsPalette.oscuro, PsPalette.luna, PsPalette.contraste}.contains(this);
}

extension PsTextSizeLabel on PsTextSize {
  String get label => const {
        PsTextSize.compacto: 'Compacto',
        PsTextSize.estandar: 'Estándar',
        PsTextSize.amplio: 'Amplio',
      }[this]!;
}

class _PsColors {
  const _PsColors({
    required this.appBarBg,
    required this.appBarFg,
    required this.pageBg,
    required this.surface,
    required this.border,
    required this.inputBorder,
    required this.gridHead,
    required this.text,
    required this.muted,
    required this.primary,
    required this.primaryHover,
    required this.onPrimary,
    required this.primarySoft,
    required this.accent,
    required this.ok,
    required this.okSoft,
    required this.warn,
    required this.warnSoft,
    required this.err,
    required this.errSoft,
    required this.info,
    required this.infoSoft,
    required this.neu,
    required this.neuSoft,
  });
  final Color appBarBg;
  final Color appBarFg;
  final Color pageBg;
  final Color surface;
  final Color border;
  final Color inputBorder;
  final Color gridHead;
  final Color text;
  final Color muted;
  final Color primary;
  final Color primaryHover;
  final Color onPrimary;
  final Color primarySoft;
  final Color accent;
  final Color ok;
  final Color okSoft;
  final Color warn;
  final Color warnSoft;
  final Color err;
  final Color errSoft;
  final Color info;
  final Color infoSoft;
  final Color neu;
  final Color neuSoft;
}

class _PsSize {
  const _PsSize(this.font, this.title, this.pad, this.gap);
  final double font; // texto base
  final double title; // título de la barra superior
  final double pad; // margen interno de pantallas y tarjetas
  final double gap; // separación entre bloques
}

/// Colores y medidas del Framework disponibles en cualquier widget.
@immutable
class PsTokens extends ThemeExtension<PsTokens> {
  const PsTokens({
    required this.appBarBg,
    required this.appBarFg,
    required this.pageBg,
    required this.surface,
    required this.border,
    required this.inputBorder,
    required this.gridHead,
    required this.text,
    required this.muted,
    required this.primary,
    required this.primaryHover,
    required this.onPrimary,
    required this.primarySoft,
    required this.accent,
    required this.ok,
    required this.okSoft,
    required this.warn,
    required this.warnSoft,
    required this.err,
    required this.errSoft,
    required this.info,
    required this.infoSoft,
    required this.neu,
    required this.neuSoft,
    required this.font,
    required this.title,
    required this.pad,
    required this.gap,
  });

  final Color appBarBg;
  final Color appBarFg;
  final Color pageBg;
  final Color surface;
  final Color border;
  final Color inputBorder;
  final Color gridHead;
  final Color text;
  final Color muted;
  final Color primary;
  final Color primaryHover;
  final Color onPrimary;
  final Color primarySoft;
  final Color accent;
  final Color ok;
  final Color okSoft;
  final Color warn;
  final Color warnSoft;
  final Color err;
  final Color errSoft;
  final Color info;
  final Color infoSoft;
  final Color neu;
  final Color neuSoft;
  final double font;
  final double title;
  final double pad;
  final double gap;

  // Medidas fijas (iguales en los 3 tamaños).
  static const double rChip = 6;
  static const double rControl = 10;
  static const double rCard = 14;
  static const double rIcon = 12;
  static const double rFab = 16;
  static const double rSheet = 24;
  static const double controlHeight = 48; // mínimo táctil
  static const double kardexBar = 5; // franja de estado de la tarjeta kárdex

  static PsTokens of(BuildContext context) =>
      Theme.of(context).extension<PsTokens>()!;

  @override
  PsTokens copyWith({
    Color? appBarBg,
    Color? appBarFg,
    Color? pageBg,
    Color? surface,
    Color? border,
    Color? inputBorder,
    Color? gridHead,
    Color? text,
    Color? muted,
    Color? primary,
    Color? primaryHover,
    Color? onPrimary,
    Color? primarySoft,
    Color? accent,
    Color? ok,
    Color? okSoft,
    Color? warn,
    Color? warnSoft,
    Color? err,
    Color? errSoft,
    Color? info,
    Color? infoSoft,
    Color? neu,
    Color? neuSoft,
    double? font,
    double? title,
    double? pad,
    double? gap,
  }) {
    return PsTokens(
      appBarBg: appBarBg ?? this.appBarBg,
      appBarFg: appBarFg ?? this.appBarFg,
      pageBg: pageBg ?? this.pageBg,
      surface: surface ?? this.surface,
      border: border ?? this.border,
      inputBorder: inputBorder ?? this.inputBorder,
      gridHead: gridHead ?? this.gridHead,
      text: text ?? this.text,
      muted: muted ?? this.muted,
      primary: primary ?? this.primary,
      primaryHover: primaryHover ?? this.primaryHover,
      onPrimary: onPrimary ?? this.onPrimary,
      primarySoft: primarySoft ?? this.primarySoft,
      accent: accent ?? this.accent,
      ok: ok ?? this.ok,
      okSoft: okSoft ?? this.okSoft,
      warn: warn ?? this.warn,
      warnSoft: warnSoft ?? this.warnSoft,
      err: err ?? this.err,
      errSoft: errSoft ?? this.errSoft,
      info: info ?? this.info,
      infoSoft: infoSoft ?? this.infoSoft,
      neu: neu ?? this.neu,
      neuSoft: neuSoft ?? this.neuSoft,
      font: font ?? this.font,
      title: title ?? this.title,
      pad: pad ?? this.pad,
      gap: gap ?? this.gap,
    );
  }

  @override
  PsTokens lerp(ThemeExtension<PsTokens>? other, double t) {
    if (other is! PsTokens) return this;
    return PsTokens(
      appBarBg: Color.lerp(appBarBg, other.appBarBg, t)!,
      appBarFg: Color.lerp(appBarFg, other.appBarFg, t)!,
      pageBg: Color.lerp(pageBg, other.pageBg, t)!,
      surface: Color.lerp(surface, other.surface, t)!,
      border: Color.lerp(border, other.border, t)!,
      inputBorder: Color.lerp(inputBorder, other.inputBorder, t)!,
      gridHead: Color.lerp(gridHead, other.gridHead, t)!,
      text: Color.lerp(text, other.text, t)!,
      muted: Color.lerp(muted, other.muted, t)!,
      primary: Color.lerp(primary, other.primary, t)!,
      primaryHover: Color.lerp(primaryHover, other.primaryHover, t)!,
      onPrimary: Color.lerp(onPrimary, other.onPrimary, t)!,
      primarySoft: Color.lerp(primarySoft, other.primarySoft, t)!,
      accent: Color.lerp(accent, other.accent, t)!,
      ok: Color.lerp(ok, other.ok, t)!,
      okSoft: Color.lerp(okSoft, other.okSoft, t)!,
      warn: Color.lerp(warn, other.warn, t)!,
      warnSoft: Color.lerp(warnSoft, other.warnSoft, t)!,
      err: Color.lerp(err, other.err, t)!,
      errSoft: Color.lerp(errSoft, other.errSoft, t)!,
      info: Color.lerp(info, other.info, t)!,
      infoSoft: Color.lerp(infoSoft, other.infoSoft, t)!,
      neu: Color.lerp(neu, other.neu, t)!,
      neuSoft: Color.lerp(neuSoft, other.neuSoft, t)!,
      font: t < 0.5 ? font : other.font,
      title: t < 0.5 ? title : other.title,
      pad: t < 0.5 ? pad : other.pad,
      gap: t < 0.5 ? gap : other.gap,
    );
  }
}

class PsTheme {
  PsTheme._();

  /// Familias declaradas en pubspec.yaml (ver la instrucción para Cursor).
  static const String fontBody = 'IBMPlexSans';
  static const String fontDisplay = 'SpaceGrotesk';

  static const Map<PsPalette, _PsColors> _palettes = {
    PsPalette.paqsystems: _PsColors(
      appBarBg: Color(0xFF0A2B45),
      appBarFg: Color(0xFFFFFFFF),
      pageBg: Color(0xFFEAF4FA),
      surface: Color(0xFFFFFFFF),
      border: Color(0xFFCFE1ED),
      inputBorder: Color(0xFFCFE1ED),
      gridHead: Color(0xFFF3F9FD),
      text: Color(0xFF0C2340),
      muted: Color(0xFF40566F),
      primary: Color(0xFF025F88),
      primaryHover: Color(0xFF033F5B),
      onPrimary: Color(0xFFFFFFFF),
      primarySoft: Color(0xFFDCEEF6),
      accent: Color(0xFF1B9FC9),
      ok: Color(0xFF1E6B3A),
      okSoft: Color(0xFFE3F2E9),
      warn: Color(0xFF7A5A06),
      warnSoft: Color(0xFFFFF3D6),
      err: Color(0xFF9A3B1B),
      errSoft: Color(0xFFF8E4DE),
      info: Color(0xFF033F5B),
      infoSoft: Color(0xFFDCEEF6),
      neu: Color(0xFF40566F),
      neuSoft: Color(0xFFEEF1F4),
    ),
    PsPalette.carmin: _PsColors(
      appBarBg: Color(0xFFA3213F),
      appBarFg: Color(0xFFFFFFFF),
      pageBg: Color(0xFFFAF4F5),
      surface: Color(0xFFFFFFFF),
      border: Color(0xFFEEDFE3),
      inputBorder: Color(0xFFE0C9CF),
      gridHead: Color(0xFFFBF6F7),
      text: Color(0xFF2A1A1F),
      muted: Color(0xFF6E5A60),
      primary: Color(0xFFC0294A),
      primaryHover: Color(0xFF8F1E37),
      onPrimary: Color(0xFFFFFFFF),
      primarySoft: Color(0xFFFCEBEF),
      accent: Color(0xFFE0577A),
      ok: Color(0xFF1E6B3A),
      okSoft: Color(0xFFE3F2E9),
      warn: Color(0xFF7A5A06),
      warnSoft: Color(0xFFFFF3D6),
      err: Color(0xFF9A3B1B),
      errSoft: Color(0xFFF8E4DE),
      info: Color(0xFF033F5B),
      infoSoft: Color(0xFFDCEEF6),
      neu: Color(0xFF40566F),
      neuSoft: Color(0xFFEEF1F4),
    ),
    PsPalette.verde: _PsColors(
      appBarBg: Color(0xFF1C7A66),
      appBarFg: Color(0xFFFFFFFF),
      pageBg: Color(0xFFF1F7F5),
      surface: Color(0xFFFFFFFF),
      border: Color(0xFFDCEBE6),
      inputBorder: Color(0xFFC5DCD5),
      gridHead: Color(0xFFF5FAF8),
      text: Color(0xFF16302A),
      muted: Color(0xFF53706A),
      primary: Color(0xFF178A70),
      primaryHover: Color(0xFF0F6B56),
      onPrimary: Color(0xFFFFFFFF),
      primarySoft: Color(0xFFE4F4EF),
      accent: Color(0xFF2BB394),
      ok: Color(0xFF1E6B3A),
      okSoft: Color(0xFFE3F2E9),
      warn: Color(0xFF7A5A06),
      warnSoft: Color(0xFFFFF3D6),
      err: Color(0xFF9A3B1B),
      errSoft: Color(0xFFF8E4DE),
      info: Color(0xFF033F5B),
      infoSoft: Color(0xFFDCEEF6),
      neu: Color(0xFF40566F),
      neuSoft: Color(0xFFEEF1F4),
    ),
    PsPalette.celeste: _PsColors(
      appBarBg: Color(0xFF2A7AB8),
      appBarFg: Color(0xFFFFFFFF),
      pageBg: Color(0xFFF2F7FB),
      surface: Color(0xFFFFFFFF),
      border: Color(0xFFDCE8F2),
      inputBorder: Color(0xFFC6D7E6),
      gridHead: Color(0xFFF5F9FC),
      text: Color(0xFF182B3B),
      muted: Color(0xFF566C80),
      primary: Color(0xFF1F78C1),
      primaryHover: Color(0xFF175C95),
      onPrimary: Color(0xFFFFFFFF),
      primarySoft: Color(0xFFE6F1FA),
      accent: Color(0xFF4BA3DE),
      ok: Color(0xFF1E6B3A),
      okSoft: Color(0xFFE3F2E9),
      warn: Color(0xFF7A5A06),
      warnSoft: Color(0xFFFFF3D6),
      err: Color(0xFF9A3B1B),
      errSoft: Color(0xFFF8E4DE),
      info: Color(0xFF033F5B),
      infoSoft: Color(0xFFDCEEF6),
      neu: Color(0xFF40566F),
      neuSoft: Color(0xFFEEF1F4),
    ),
    PsPalette.violeta: _PsColors(
      appBarBg: Color(0xFF24203A),
      appBarFg: Color(0xFFFFFFFF),
      pageBg: Color(0xFF17161F),
      surface: Color(0xFF211F2C),
      border: Color(0xFF34314A),
      inputBorder: Color(0xFF45415F),
      gridHead: Color(0xFF28263A),
      text: Color(0xFFECEAF5),
      muted: Color(0xFFA7A2C2),
      primary: Color(0xFF8C5CF5),
      primaryHover: Color(0xFF7646E0),
      onPrimary: Color(0xFFFFFFFF),
      primarySoft: Color(0xFF2E2850),
      accent: Color(0xFFB394FF),
      ok: Color(0xFF7FE0A8),
      okSoft: Color(0xFF173B2A),
      warn: Color(0xFFF0C46A),
      warnSoft: Color(0xFF4A3A14),
      err: Color(0xFFFF9A94),
      errSoft: Color(0xFF4A1E1E),
      info: Color(0xFF8FC2FF),
      infoSoft: Color(0xFF1E3352),
      neu: Color(0xFFC2C8D2),
      neuSoft: Color(0xFF2C313A),
    ),
    PsPalette.oscuro: _PsColors(
      appBarBg: Color(0xFF1E2229),
      appBarFg: Color(0xFFFFFFFF),
      pageBg: Color(0xFF181B20),
      surface: Color(0xFF22262D),
      border: Color(0xFF343A44),
      inputBorder: Color(0xFF444B57),
      gridHead: Color(0xFF2A2F37),
      text: Color(0xFFE8EBF0),
      muted: Color(0xFFA1A9B6),
      primary: Color(0xFF3D8BFF),
      primaryHover: Color(0xFF2F78E8),
      onPrimary: Color(0xFF0B1220),
      primarySoft: Color(0xFF1F2F48),
      accent: Color(0xFF7FB2FF),
      ok: Color(0xFF7FE0A8),
      okSoft: Color(0xFF173B2A),
      warn: Color(0xFFF0C46A),
      warnSoft: Color(0xFF4A3A14),
      err: Color(0xFFFF9A94),
      errSoft: Color(0xFF4A1E1E),
      info: Color(0xFF8FC2FF),
      infoSoft: Color(0xFF1E3352),
      neu: Color(0xFFC2C8D2),
      neuSoft: Color(0xFF2C313A),
    ),
    PsPalette.luna: _PsColors(
      appBarBg: Color(0xFF1F2840),
      appBarFg: Color(0xFFFFFFFF),
      pageBg: Color(0xFF1A2133),
      surface: Color(0xFF232C42),
      border: Color(0xFF36415C),
      inputBorder: Color(0xFF47526F),
      gridHead: Color(0xFF2A3450),
      text: Color(0xFFE6EBF5),
      muted: Color(0xFFA3AEC6),
      primary: Color(0xFF3CB4E5),
      primaryHover: Color(0xFF2A9BCB),
      onPrimary: Color(0xFF0B1624),
      primarySoft: Color(0xFF1D3A55),
      accent: Color(0xFF7FD0EA),
      ok: Color(0xFF7FE0A8),
      okSoft: Color(0xFF173B2A),
      warn: Color(0xFFF0C46A),
      warnSoft: Color(0xFF4A3A14),
      err: Color(0xFFFF9A94),
      errSoft: Color(0xFF4A1E1E),
      info: Color(0xFF8FC2FF),
      infoSoft: Color(0xFF1E3352),
      neu: Color(0xFFC2C8D2),
      neuSoft: Color(0xFF2C313A),
    ),
    PsPalette.contraste: _PsColors(
      appBarBg: Color(0xFF000000),
      appBarFg: Color(0xFFFFFFFF),
      pageBg: Color(0xFF000000),
      surface: Color(0xFF000000),
      border: Color(0xFFFFFFFF),
      inputBorder: Color(0xFFFFFFFF),
      gridHead: Color(0xFF1A1A1A),
      text: Color(0xFFFFFFFF),
      muted: Color(0xFFFFFFFF),
      primary: Color(0xFFFFD400),
      primaryHover: Color(0xFFFFE34D),
      onPrimary: Color(0xFF000000),
      primarySoft: Color(0xFF333300),
      accent: Color(0xFFFFD400),
      ok: Color(0xFF7CFF9B),
      okSoft: Color(0xFF000000),
      warn: Color(0xFFFFD400),
      warnSoft: Color(0xFF000000),
      err: Color(0xFFFF6B6B),
      errSoft: Color(0xFF000000),
      info: Color(0xFF7CC8FF),
      infoSoft: Color(0xFF000000),
      neu: Color(0xFFFFFFFF),
      neuSoft: Color(0xFF000000),
    ),
  };

  static const Map<PsTextSize, _PsSize> _sizes = {
    PsTextSize.compacto: _PsSize(13, 18, 12, 10),
    PsTextSize.estandar: _PsSize(15, 20, 16, 12),
    PsTextSize.amplio: _PsSize(17, 22, 18, 14),
  };

  static PsTokens tokens(PsPalette palette, PsTextSize size) {
    final c = _palettes[palette]!;
    final s = _sizes[size]!;
    return PsTokens(
      appBarBg: c.appBarBg,
      appBarFg: c.appBarFg,
      pageBg: c.pageBg,
      surface: c.surface,
      border: c.border,
      inputBorder: c.inputBorder,
      gridHead: c.gridHead,
      text: c.text,
      muted: c.muted,
      primary: c.primary,
      primaryHover: c.primaryHover,
      onPrimary: c.onPrimary,
      primarySoft: c.primarySoft,
      accent: c.accent,
      ok: c.ok,
      okSoft: c.okSoft,
      warn: c.warn,
      warnSoft: c.warnSoft,
      err: c.err,
      errSoft: c.errSoft,
      info: c.info,
      infoSoft: c.infoSoft,
      neu: c.neu,
      neuSoft: c.neuSoft,
      font: s.font,
      title: s.title,
      pad: s.pad,
      gap: s.gap,
    );
  }

  static ThemeData build(PsPalette palette, PsTextSize size) {
    final t = tokens(palette, size);
    final dark = palette.isDark;
    final scheme = ColorScheme.fromSeed(
      seedColor: t.primary,
      brightness: dark ? Brightness.dark : Brightness.light,
    ).copyWith(
      primary: t.primary,
      onPrimary: t.onPrimary,
      primaryContainer: t.primarySoft,
      onPrimaryContainer: t.primary,
      secondary: t.accent,
      surface: t.surface,
      onSurface: t.text,
      onSurfaceVariant: t.muted,
      outline: t.inputBorder,
      outlineVariant: t.border,
      error: t.err,
      onError: dark ? Colors.black : Colors.white,
    );

    TextStyle body(double size, [FontWeight w = FontWeight.w400]) =>
        TextStyle(fontFamily: fontBody, fontSize: size, fontWeight: w, color: t.text, height: 1.4);
    TextStyle display(double size) =>
        TextStyle(fontFamily: fontDisplay, fontSize: size, fontWeight: FontWeight.w600, color: t.text, height: 1.2);

    final ctrlShape = RoundedRectangleBorder(
      borderRadius: BorderRadius.circular(PsTokens.rControl),
    );
    OutlineInputBorder inputBorder(Color color, [double width = 1.5]) => OutlineInputBorder(
          borderRadius: BorderRadius.circular(PsTokens.rControl),
          borderSide: BorderSide(color: color, width: width),
        );

    return ThemeData(
      useMaterial3: true,
      brightness: dark ? Brightness.dark : Brightness.light,
      colorScheme: scheme,
      scaffoldBackgroundColor: t.pageBg,
      fontFamily: fontBody,
      dividerColor: t.border,
      textTheme: TextTheme(
        headlineSmall: display(t.title + 4),
        titleLarge: display(t.title),
        titleMedium: display(t.font + 2),
        bodyLarge: body(t.font + 1),
        bodyMedium: body(t.font),
        bodySmall: body(t.font - 2).copyWith(color: t.muted),
        labelLarge: body(t.font, FontWeight.w600),
        labelMedium: body(t.font - 2, FontWeight.w600),
      ),
      appBarTheme: AppBarTheme(
        backgroundColor: t.appBarBg,
        foregroundColor: t.appBarFg,
        elevation: 0,
        scrolledUnderElevation: 0,
        centerTitle: false,
        titleTextStyle: display(t.title).copyWith(color: t.appBarFg),
      ),
      filledButtonTheme: FilledButtonThemeData(
        style: FilledButton.styleFrom(
          backgroundColor: t.primary,
          foregroundColor: t.onPrimary,
          minimumSize: const Size(64, PsTokens.controlHeight),
          shape: ctrlShape,
          textStyle: body(t.font, FontWeight.w600),
        ),
      ),
      outlinedButtonTheme: OutlinedButtonThemeData(
        style: OutlinedButton.styleFrom(
          foregroundColor: t.text,
          backgroundColor: t.surface,
          minimumSize: const Size(64, PsTokens.controlHeight),
          side: BorderSide(color: t.border, width: 1.5),
          shape: ctrlShape,
          textStyle: body(t.font, FontWeight.w600),
        ),
      ),
      textButtonTheme: TextButtonThemeData(
        style: TextButton.styleFrom(
          foregroundColor: t.primary,
          textStyle: body(t.font, FontWeight.w600),
        ),
      ),
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: t.surface,
        contentPadding: const EdgeInsets.symmetric(horizontal: 14, vertical: 14),
        labelStyle: body(t.font, FontWeight.w600).copyWith(color: t.muted),
        hintStyle: body(t.font).copyWith(color: t.muted),
        border: inputBorder(t.inputBorder),
        enabledBorder: inputBorder(t.inputBorder),
        focusedBorder: inputBorder(t.primary, 2),
        errorBorder: inputBorder(t.err),
        focusedErrorBorder: inputBorder(t.err, 2),
      ),
      navigationBarTheme: NavigationBarThemeData(
        backgroundColor: t.surface,
        indicatorColor: t.primarySoft,
        elevation: 0,
        height: 72,
      ),
      floatingActionButtonTheme: FloatingActionButtonThemeData(
        backgroundColor: t.primary,
        foregroundColor: t.onPrimary,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(PsTokens.rFab),
        ),
      ),
      snackBarTheme: SnackBarThemeData(
        behavior: SnackBarBehavior.floating,
        backgroundColor: const Color(0xFF0C2340),
        actionTextColor: const Color(0xFF7FD0EA),
        contentTextStyle: body(t.font).copyWith(color: Colors.white),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      ),
      bottomSheetTheme: BottomSheetThemeData(
        backgroundColor: t.surface,
        showDragHandle: true,
        shape: const RoundedRectangleBorder(
          borderRadius: BorderRadius.vertical(top: Radius.circular(PsTokens.rSheet)),
        ),
      ),
      extensions: <ThemeExtension<dynamic>>[t],
    );
  }
}
